<?php
/**
 * Translation toolchain without external dependencies (PHP CLI only).
 *
 *   php tools/i18n.php pot      Extract strings → languages/zd-humanitarian-hub.pot
 *   php tools/i18n.php update   Merge the .pot into every languages/*.po (keeps translations)
 *   php tools/i18n.php build    Compile every .po → .mo and the JSON files used by scripts
 *   php tools/i18n.php check    List untranslated strings per locale
 *
 * WP-CLI users can use `wp i18n make-pot` / `make-mo` / `make-json` instead.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

const DOMAIN = 'zd-humanitarian-hub';
$root  = dirname( __DIR__ );
$langs = $root . '/languages';

/** Scripts that call wp_set_script_translations(). */
$scripts = array( 'assets/js/blocks-editor.js', 'assets/js/admin.js', 'assets/js/zd-filters.js' );

$cmd = isset( $argv[1] ) ? $argv[1] : 'build';

/* ---------------------------------------------------------------- Extraction */

function zd_files( $root, $ext ) {
	$out = array();
	$it  = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $it as $f ) {
		$rel = str_replace( '\\', '/', substr( $f->getPathname(), strlen( $root ) + 1 ) );
		if ( preg_match( '#^(\.git|vendor|assets/vendor|tools|node_modules)/#', $rel ) ) {
			continue;
		}
		if ( substr( $rel, -strlen( $ext ) ) === $ext ) {
			$out[] = $rel;
		}
	}
	sort( $out );
	return $out;
}

/**
 * @return array<string,array{msgid:string,plural:?string,context:?string,refs:string[],comment:?string,js:bool}>
 */
function zd_extract( $root ) {
	$entries = array();
	$add     = static function ( $msgid, $plural, $ctx, $ref, $comment, $js ) use ( &$entries ) {
		$key = ( $ctx ? $ctx . "\x04" : '' ) . $msgid;
		if ( ! isset( $entries[ $key ] ) ) {
			$entries[ $key ] = array( 'msgid' => $msgid, 'plural' => $plural, 'context' => $ctx, 'refs' => array(), 'comment' => $comment, 'js' => $js );
		}
		$entries[ $key ]['refs'][] = $ref;
		if ( $comment && ! $entries[ $key ]['comment'] ) {
			$entries[ $key ]['comment'] = $comment;
		}
	};

	$funcs = array(
		'__' => 's', '_e' => 's', 'esc_html__' => 's', 'esc_html_e' => 's', 'esc_attr__' => 's', 'esc_attr_e' => 's',
		'_x' => 'sc', '_ex' => 'sc', 'esc_html_x' => 'sc', 'esc_attr_x' => 'sc', '_n' => 'sp', '_nx' => 'spnc',
	);

	foreach ( zd_files( $root, '.php' ) as $rel ) {
		$tokens  = token_get_all( file_get_contents( $root . '/' . $rel ) );
		$n       = count( $tokens );
		$comment = null;
		for ( $i = 0; $i < $n; $i++ ) {
			$t = $tokens[ $i ];
			if ( is_array( $t ) && T_COMMENT === $t[0] && false !== stripos( $t[1], 'translators:' ) ) {
				$comment = trim( preg_replace( '#^/\*+|\*+/$|^//#', '', $t[1] ) );
				continue;
			}
			if ( ! is_array( $t ) || T_STRING !== $t[0] || ! isset( $funcs[ $t[1] ] ) ) {
				continue;
			}
			$j = $i + 1;
			while ( $j < $n && is_array( $tokens[ $j ] ) && T_WHITESPACE === $tokens[ $j ][0] ) {
				$j++;
			}
			if ( '(' !== $tokens[ $j ] ) {
				continue;
			}
			// Collect top-level arguments as raw token lists.
			$args  = array( array() );
			$depth = 0;
			for ( $k = $j + 1; $k < $n; $k++ ) {
				$tk = $tokens[ $k ];
				if ( '(' === $tk || '[' === $tk ) {
					$depth++;
				} elseif ( ')' === $tk || ']' === $tk ) {
					if ( 0 === $depth ) {
						break;
					}
					$depth--;
				} elseif ( ',' === $tk && 0 === $depth ) {
					$args[] = array();
					continue;
				}
				$args[ count( $args ) - 1 ][] = $tk;
			}
			$lit = static function ( $toks ) {
				$s = null;
				foreach ( $toks as $tk ) {
					if ( is_array( $tk ) && T_WHITESPACE === $tk[0] ) {
						continue;
					}
					if ( is_array( $tk ) && T_CONSTANT_ENCAPSED_STRING === $tk[0] ) {
						$s = ( null === $s ? '' : $s ) . eval( 'return ' . $tk[1] . ';' ); // Literal string only.
						continue;
					}
					if ( '.' === $tk ) {
						continue;
					}
					return null;
				}
				return $s;
			};
			$spec   = $funcs[ $t[1] ];
			$msgid  = $lit( $args[0] );
			$plural = null;
			$ctx    = null;
			$dom    = null;
			if ( 's' === $spec ) {
				$dom = isset( $args[1] ) ? $lit( $args[1] ) : null;
			} elseif ( 'sc' === $spec ) {
				$ctx = isset( $args[1] ) ? $lit( $args[1] ) : null;
				$dom = isset( $args[2] ) ? $lit( $args[2] ) : null;
			} elseif ( 'sp' === $spec ) {
				$plural = isset( $args[1] ) ? $lit( $args[1] ) : null;
				$dom    = isset( $args[3] ) ? $lit( $args[3] ) : null;
			} else {
				$plural = isset( $args[1] ) ? $lit( $args[1] ) : null;
				$ctx    = isset( $args[3] ) ? $lit( $args[3] ) : null;
				$dom    = isset( $args[4] ) ? $lit( $args[4] ) : null;
			}
			if ( null === $msgid || DOMAIN !== $dom ) {
				continue;
			}
			$add( $msgid, $plural, $ctx, $rel . ':' . $t[2], $comment, false );
			$comment = null;
		}
	}

	foreach ( zd_files( $root, '.js' ) as $rel ) {
		$src   = file_get_contents( $root . '/' . $rel );
		$lines = explode( "\n", $src );
		foreach ( $lines as $ln => $line ) {
			if ( preg_match_all( "/\\b__\\(\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*,\\s*'" . DOMAIN . "'\\s*\\)/", $line, $m ) ) {
				foreach ( $m[1] as $s ) {
					$add( stripcslashes( $s ), null, null, $rel . ':' . ( $ln + 1 ), null, true );
				}
			}
			if ( preg_match_all( "/\\b_n\\(\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*,\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*,[^,]+,\\s*'" . DOMAIN . "'\\s*\\)/", $line, $m, PREG_SET_ORDER ) ) {
				foreach ( $m as $x ) {
					$add( stripcslashes( $x[1] ), stripcslashes( $x[2] ), null, $rel . ':' . ( $ln + 1 ), 'translators: %d: number of results', true );
				}
			}
		}
	}

	foreach ( zd_files( $root, 'block.json' ) as $rel ) {
		$j = json_decode( file_get_contents( $root . '/' . $rel ), true );
		foreach ( array( 'title' => 'block title', 'description' => 'block description' ) as $k => $ctx ) {
			if ( ! empty( $j[ $k ] ) ) {
				$add( $j[ $k ], null, $ctx, $rel, null, false );
			}
		}
	}

	// Plugin header.
	$head = file_get_contents( $root . '/zd-humanitarian-hub.php', false, null, 0, 2000 );
	foreach ( array( 'Plugin Name', 'Description' ) as $h ) {
		if ( preg_match( '/^\s*\*\s*' . $h . ':\s*(.+)$/mi', $head, $m ) ) {
			$add( trim( $m[1] ), null, null, 'zd-humanitarian-hub.php', $h . ' of the plugin', false );
		}
	}
	return $entries;
}

/* --------------------------------------------------------------- PO handling */

function zd_po_escape( $s ) {
	return addcslashes( $s, "\\\"\n\t" );
}

function zd_po_string( $s ) {
	$s = zd_po_escape( $s );
	if ( false === strpos( $s, '\\n' ) || strlen( $s ) < 70 ) {
		return '"' . $s . '"';
	}
	$parts = explode( '\\n', $s );
	$out   = '""';
	foreach ( $parts as $i => $p ) {
		$out .= "\n\"" . $p . ( $i < count( $parts ) - 1 ? '\\n' : '' ) . '"';
	}
	return $out;
}

/**
 * @return array{headers:string,entries:array<string,array>}
 */
function zd_po_parse( $file ) {
	$entries = array();
	$headers = '';
	$cur     = array();
	$last    = null;
	$flush   = static function () use ( &$cur, &$entries, &$headers ) {
		if ( ! isset( $cur['msgid'] ) ) {
			$cur = array();
			return;
		}
		if ( '' === $cur['msgid'] && empty( $cur['msgctxt'] ) ) {
			$headers = isset( $cur['msgstr'] ) ? $cur['msgstr'] : '';
		} else {
			$key             = ( isset( $cur['msgctxt'] ) ? $cur['msgctxt'] . "\x04" : '' ) . $cur['msgid'];
			$entries[ $key ] = $cur;
		}
		$cur = array();
	};
	foreach ( file( $file ) as $line ) {
		$line = rtrim( $line, "\r\n" );
		if ( '' === trim( $line ) ) {
			$flush();
			continue;
		}
		if ( 0 === strpos( $line, '#' ) ) {
			if ( 0 === strpos( $line, '#, ' ) ) {
				$cur['flags'] = substr( $line, 3 );
			}
			continue;
		}
		if ( preg_match( '/^(msgctxt|msgid_plural|msgid|msgstr(?:\[(\d+)\])?)\s+"(.*)"$/', $line, $m ) ) {
			$val = stripcslashes( $m[3] );
			if ( 'msgid' === $m[1] && isset( $cur['msgid'] ) ) {
				$flush();
			}
			if ( isset( $m[2] ) && '' !== $m[2] ) {
				$cur['msgstr_plural'][ (int) $m[2] ] = $val;
				$last                                = array( 'msgstr_plural', (int) $m[2] );
			} else {
				$cur[ $m[1] ] = $val;
				$last         = array( $m[1], null );
			}
		} elseif ( preg_match( '/^"(.*)"$/', $line, $m ) && $last ) {
			$val = stripcslashes( $m[1] );
			if ( null === $last[1] ) {
				$cur[ $last[0] ] .= $val;
			} else {
				$cur['msgstr_plural'][ $last[1] ] .= $val;
			}
		}
	}
	$flush();
	return array( 'headers' => $headers, 'entries' => $entries );
}

function zd_po_write( $file, $headers, array $entries, array $existing = array() ) {
	$out = "msgid \"\"\nmsgstr \"\"\n";
	foreach ( explode( "\n", rtrim( $headers, "\n" ) ) as $h ) {
		$out .= '"' . zd_po_escape( $h ) . "\\n\"\n";
	}
	foreach ( $entries as $key => $e ) {
		$out .= "\n";
		if ( ! empty( $e['comment'] ) ) {
			$out .= '#. ' . $e['comment'] . "\n";
		}
		if ( ! empty( $e['refs'] ) ) {
			$out .= '#: ' . implode( ' ', array_slice( array_unique( $e['refs'] ), 0, 6 ) ) . "\n";
		}
		if ( ! empty( $e['js'] ) || false !== strpos( $e['msgid'], '%' ) ) {
			$flags = array();
			if ( false !== strpos( $e['msgid'], '%' ) ) {
				$flags[] = ! empty( $e['js'] ) ? 'javascript-format' : 'php-format';
			}
			if ( $flags ) {
				$out .= '#, ' . implode( ', ', $flags ) . "\n";
			}
		}
		if ( ! empty( $e['context'] ) ) {
			$out .= 'msgctxt ' . zd_po_string( $e['context'] ) . "\n";
		}
		$out .= 'msgid ' . zd_po_string( $e['msgid'] ) . "\n";
		$old = isset( $existing[ $key ] ) ? $existing[ $key ] : array();
		if ( ! empty( $e['plural'] ) ) {
			$out .= 'msgid_plural ' . zd_po_string( $e['plural'] ) . "\n";
			$out .= 'msgstr[0] ' . zd_po_string( isset( $old['msgstr_plural'][0] ) ? $old['msgstr_plural'][0] : '' ) . "\n";
			$out .= 'msgstr[1] ' . zd_po_string( isset( $old['msgstr_plural'][1] ) ? $old['msgstr_plural'][1] : '' ) . "\n";
		} else {
			$out .= 'msgstr ' . zd_po_string( isset( $old['msgstr'] ) ? $old['msgstr'] : '' ) . "\n";
		}
	}
	file_put_contents( $file, $out );
}

function zd_mo_write( $file, $headers, array $entries ) {
	$table = array( '' => $headers );
	foreach ( $entries as $key => $e ) {
		if ( isset( $e['msgid_plural'] ) ) {
			$strs = isset( $e['msgstr_plural'] ) ? $e['msgstr_plural'] : array();
			if ( '' === implode( '', $strs ) ) {
				continue;
			}
			ksort( $strs );
			$table[ $key . "\0" . $e['msgid_plural'] ] = implode( "\0", $strs );
		} elseif ( isset( $e['msgstr'] ) && '' !== $e['msgstr'] ) {
			$table[ $key ] = $e['msgstr'];
		}
	}
	ksort( $table, SORT_STRING );
	$n       = count( $table );
	$o_table = 28;
	$t_table = $o_table + $n * 8;
	$offset  = $t_table + $n * 8;
	$ids     = '';
	$strs    = '';
	$o_idx   = array();
	$t_idx   = array();
	foreach ( $table as $id => $str ) {
		$o_idx[] = array( strlen( $id ), strlen( $ids ) );
		$ids    .= $id . "\0";
		$t_idx[] = array( strlen( $str ), strlen( $strs ) );
		$strs   .= $str . "\0";
	}
	$bin = pack( 'V7', 0x950412de, 0, $n, $o_table, $t_table, 0, $offset + strlen( $ids ) + strlen( $strs ) );
	foreach ( $o_idx as $x ) {
		$bin .= pack( 'VV', $x[0], $offset + $x[1] );
	}
	foreach ( $t_idx as $x ) {
		$bin .= pack( 'VV', $x[0], $offset + strlen( $ids ) + $x[1] );
	}
	$bin .= $ids . $strs;
	file_put_contents( $file, $bin );
	return count( $table ) - 1;
}

/* ------------------------------------------------------------------- Commands */

$pot_file = $langs . '/' . DOMAIN . '.pot';

if ( 'pot' === $cmd || 'update' === $cmd ) {
	$entries = zd_extract( $root );
	$hdr     = "Project-Id-Version: ZD Humanitarian Hub 2.0.0\nReport-Msgid-Bugs-To: https://github.com/DjoeC15/ZD-Humanitarian-Hub-v1.0/issues\nPOT-Creation-Date: " . gmdate( 'Y-m-d H:i+0000' ) . "\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nX-Domain: " . DOMAIN . "\n";
	zd_po_write( $pot_file, $hdr, $entries );
	echo 'POT: ' . count( $entries ) . " strings\n";
	if ( 'update' === $cmd ) {
		foreach ( glob( $langs . '/' . DOMAIN . '-*.po' ) as $po ) {
			$old = zd_po_parse( $po );
			zd_po_write( $po, $old['headers'], $entries, $old['entries'] );
			echo 'Updated ' . basename( $po ) . "\n";
		}
	}
}

if ( 'build' === $cmd ) {
	foreach ( glob( $langs . '/' . DOMAIN . '-*.po' ) as $po ) {
		$locale = substr( basename( $po, '.po' ), strlen( DOMAIN ) + 1 );
		$data   = zd_po_parse( $po );
		$count  = zd_mo_write( substr( $po, 0, -3 ) . '.mo', $data['headers'], $data['entries'] );
		echo basename( $po ) . ": $count translated\n";
		foreach ( glob( $langs . '/' . DOMAIN . '-' . $locale . '-*.json' ) as $old ) {
			unlink( $old );
		}
		$plural_forms = preg_match( '/Plural-Forms:\s*([^\n]+)/', $data['headers'], $m ) ? trim( $m[1] ) : 'nplurals=2; plural=(n != 1);';
		foreach ( $scripts as $script ) {
			$src      = file_get_contents( $root . '/' . $script );
			$messages = array( '' => array( 'domain' => 'messages', 'lang' => $locale, 'plural-forms' => $plural_forms ) );
			foreach ( $data['entries'] as $key => $e ) {
				$needle = "'" . addcslashes( $e['msgid'], "'\\" ) . "'";
				if ( false === strpos( $src, $needle ) ) {
					continue;
				}
				if ( isset( $e['msgid_plural'] ) ) {
					$vals = isset( $e['msgstr_plural'] ) ? array_values( $e['msgstr_plural'] ) : array();
					if ( '' !== implode( '', $vals ) ) {
						$messages[ $key ] = $vals;
					}
				} elseif ( '' !== $e['msgstr'] ) {
					$messages[ $key ] = array( $e['msgstr'] );
				}
			}
			$json = array(
				'translation-revision-date' => gmdate( 'Y-m-d H:i+0000' ),
				'generator'                 => 'zd-hub/tools/i18n.php',
				'source'                    => $script,
				'domain'                    => 'messages',
				'locale_data'               => array( 'messages' => $messages ),
			);
			file_put_contents( $langs . '/' . DOMAIN . '-' . $locale . '-' . md5( $script ) . '.json', json_encode( $json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
		}
	}
}

if ( 'check' === $cmd ) {
	foreach ( glob( $langs . '/' . DOMAIN . '-*.po' ) as $po ) {
		$data    = zd_po_parse( $po );
		$missing = array();
		foreach ( $data['entries'] as $e ) {
			$done = isset( $e['msgid_plural'] ) ? '' !== implode( '', isset( $e['msgstr_plural'] ) ? $e['msgstr_plural'] : array() ) : '' !== $e['msgstr'];
			if ( ! $done ) {
				$missing[] = $e['msgid'];
			}
		}
		echo basename( $po ) . ': ' . count( $missing ) . " missing\n";
		foreach ( $missing as $m ) {
			echo '  - ' . $m . "\n";
		}
	}
}
