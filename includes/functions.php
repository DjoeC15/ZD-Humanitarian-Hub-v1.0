<?php
/**
 * Public helper functions (usable from themes).
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Locate a plugin template, letting the theme override it in /zd-hub/.
 *
 * @param string $name Template name without extension, e.g. 'parts/project-card'.
 * @return string Absolute path, or '' when not found.
 */
function zd_hub_locate_template( $name ) {
	$name  = ltrim( $name, '/' );
	$theme = locate_template( array( 'zd-hub/' . $name . '.php' ) );
	$path  = $theme ? $theme : ZD_HUB_PATH . 'templates/' . $name . '.php';
	$path  = apply_filters( 'zd_hub_locate_template', $path, $name );
	return file_exists( $path ) ? $path : '';
}

/**
 * Render a template part with arguments (available as $args inside the file).
 *
 * @param string $name Template name.
 * @param array  $args Arguments.
 */
function zd_hub_template_part( $name, array $args = array() ) {
	$path = zd_hub_locate_template( $name );
	if ( $path ) {
		load_template( $path, false, $args );
	}
}

/**
 * Same as zd_hub_template_part() but returns the HTML.
 *
 * @param string $name Template name.
 * @param array  $args Arguments.
 * @return string
 */
function zd_hub_get_template_html( $name, array $args = array() ) {
	ob_start();
	zd_hub_template_part( $name, $args );
	return (string) ob_get_clean();
}

/**
 * Read a typed field of a hub post.
 *
 * @param string   $key     Meta key.
 * @param int|null $post_id Post id (current post by default).
 * @return mixed
 */
function zd_hub_field( $key, $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	return $post_id ? ZD_Hub_Meta::get( $post_id, $key ) : '';
}

/**
 * Status value and label of a project.
 *
 * @param int|null $post_id Post id.
 * @return array{value:string,label:string}|null
 */
function zd_hub_project_status( $post_id = null ) {
	$value    = (string) zd_hub_field( '_humanitarian_project_status', $post_id );
	$statuses = ZD_Hub_Fields::project_statuses();
	return isset( $statuses[ $value ] ) ? array( 'value' => $value, 'label' => $statuses[ $value ] ) : null;
}

/**
 * Status badge (text + shape, never colour alone).
 *
 * @param int|null $post_id Post id.
 * @return string HTML.
 */
function zd_hub_status_badge( $post_id = null ) {
	$status = zd_hub_project_status( $post_id );
	if ( ! $status ) {
		return '';
	}
	return sprintf(
		'<span class="zd-status zd-status--%1$s"><span class="zd-status__dot" aria-hidden="true"></span>%2$s</span>',
		esc_attr( $status['value'] ),
		esc_html( $status['label'] )
	);
}

/**
 * Format a number for the current locale.
 *
 * @param int|float $n        Number.
 * @param int       $decimals Decimals.
 * @return string
 */
function zd_hub_number( $n, $decimals = 0 ) {
	return number_format_i18n( (float) $n, $decimals );
}

/**
 * Format a date stored as Y-m-d.
 *
 * @param string $ymd    Date.
 * @param string $format Date format (defaults to site setting).
 * @return string
 */
function zd_hub_date( $ymd, $format = '' ) {
	if ( ! $ymd ) {
		return '';
	}
	$ts = strtotime( $ymd . ' 12:00:00' );
	return $ts ? date_i18n( $format ? $format : get_option( 'date_format' ), $ts ) : '';
}

/**
 * Year of a Y-m-d date.
 *
 * @param string $ymd Date.
 * @return string
 */
function zd_hub_year( $ymd ) {
	return $ymd ? substr( $ymd, 0, 4 ) : '';
}

/**
 * Project figures in the "value / label / source" form.
 * Beneficiaries and budget are only returned when a source is set,
 * progress only when it is dated (filter 'zd_hub_require_sources' to relax).
 *
 * @param int|null $post_id Post id.
 * @return array<int,array{key:string,value:string,label:string,source:string}>
 */
function zd_hub_project_facts( $post_id = null ) {
	$post_id  = $post_id ? (int) $post_id : get_the_ID();
	$p        = '_humanitarian_project_';
	$source   = (string) zd_hub_field( $p . 'figures_source', $post_id );
	$place    = (string) zd_hub_field( $p . 'location_description', $post_id );
	$start    = (string) zd_hub_field( $p . 'start_date', $post_id );
	$end      = (string) zd_hub_field( $p . 'end_date', $post_id );
	$pdate    = (string) zd_hub_field( $p . 'progress_date', $post_id );
	$require  = apply_filters( 'zd_hub_require_sources', true, $post_id );
	$facts    = array();

	$line = static function ( $year ) use ( $place, $source ) {
		return implode( ' · ', array_filter( array( $place, $year, $source ), 'strlen' ) );
	};

	if ( $source || ! $require ) {
		$ben = zd_hub_field( $p . 'beneficiaries', $post_id );
		if ( '' !== $ben ) {
			$facts[] = array(
				'key'    => 'beneficiaries',
				'value'  => zd_hub_number( $ben ),
				'label'  => __( 'beneficiaries', 'zd-humanitarian-hub' ),
				'source' => $line( zd_hub_year( $start ) ),
			);
		}
		$budget = zd_hub_field( $p . 'budget', $post_id );
		if ( '' !== $budget ) {
			$currency = (string) zd_hub_field( $p . 'currency', $post_id );
			$facts[]  = array(
				'key'    => 'budget',
				'value'  => trim( zd_hub_number( $budget ) . ' ' . ( $currency ? $currency : 'USD' ) ),
				'label'  => __( 'budget', 'zd-humanitarian-hub' ),
				'source' => $line( zd_hub_year( $start ) ),
			);
		}
	}

	if ( $start && $end ) {
		$months = (int) round( ( strtotime( $end ) - strtotime( $start ) ) / ( 30.44 * DAY_IN_SECONDS ) );
		if ( $months > 0 ) {
			$facts[] = array(
				'key'    => 'duration',
				/* translators: %s: number of months */
				'value'  => sprintf( _n( '%s month', '%s months', $months, 'zd-humanitarian-hub' ), zd_hub_number( $months ) ),
				'label'  => __( 'duration', 'zd-humanitarian-hub' ),
				'source' => implode( ' – ', array( zd_hub_date( $start, 'm/Y' ), zd_hub_date( $end, 'm/Y' ) ) ),
			);
		}
	}

	$progress = zd_hub_field( $p . 'impact_percentage', $post_id );
	if ( '' !== $progress && ( $pdate || ! $require ) ) {
		$facts[] = array(
			'key'    => 'progress',
			'value'  => zd_hub_number( $progress ) . ' %',
			'label'  => __( 'progress', 'zd-humanitarian-hub' ),
			/* translators: %s: date */
			'source' => $pdate ? sprintf( __( 'as of %s', 'zd-humanitarian-hub' ), zd_hub_date( $pdate ) ) : '',
		);
	}

	return apply_filters( 'zd_hub_project_facts', $facts, $post_id );
}

/**
 * Report file information.
 *
 * @param int|null $post_id Post id.
 * @return array{url:string,format:string,size:string,languages:string}|null
 */
function zd_hub_report_file( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$file_id = (int) zd_hub_field( '_humanitarian_report_file_id', $post_id );
	$url     = '';
	$size    = '';
	if ( $file_id ) {
		$url  = (string) wp_get_attachment_url( $file_id );
		$path = get_attached_file( $file_id );
		if ( $path && file_exists( $path ) ) {
			$size = size_format( filesize( $path ), 1 );
		}
	}
	if ( ! $url ) {
		$url = (string) zd_hub_field( '_humanitarian_report_pdf_url', $post_id );
	}
	if ( ! $url ) {
		return null;
	}
	$ext = strtoupper( (string) pathinfo( wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
	return array(
		'url'       => $url,
		'format'    => $ext ? $ext : __( 'File', 'zd-humanitarian-hub' ),
		'size'      => $size,
		'languages' => (string) zd_hub_field( '_humanitarian_report_languages', $post_id ),
	);
}

/**
 * Terms of a post as "slug slug" for data attributes.
 *
 * @param int    $post_id  Post id.
 * @param string $taxonomy Taxonomy.
 * @return string
 */
function zd_hub_term_slugs( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
}

/**
 * Names of the terms of a post.
 *
 * @param int    $post_id  Post id.
 * @param string $taxonomy Taxonomy.
 * @return string[]
 */
function zd_hub_term_names( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'name' ) : array();
}

/**
 * Whether a team member may be shown publicly.
 *
 * @param int $post_id Post id.
 * @return bool
 */
function zd_hub_member_is_public( $post_id ) {
	return (bool) apply_filters( 'zd_hub_member_is_public', (bool) zd_hub_field( '_zd_team_consent', $post_id ), $post_id );
}

/**
 * Whether a partner logo may be shown.
 *
 * @param int $post_id Post id.
 * @return bool
 */
function zd_hub_partner_logo_allowed( $post_id ) {
	return (bool) apply_filters( 'zd_hub_partner_logo_allowed', (bool) zd_hub_field( '_zd_partner_logo_consent', $post_id ) && has_post_thumbnail( $post_id ), $post_id );
}
