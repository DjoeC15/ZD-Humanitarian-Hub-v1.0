<?php
/**
 * Admin meta boxes, generated from the field schema.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Admin {

	const NONCE = 'zd_hub_meta_nonce';

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notices' ) );
		add_filter( 'manage_' . ZD_Hub_Fields::MEMBER . '_posts_columns', array( __CLASS__, 'member_columns' ) );
		add_action( 'manage_' . ZD_Hub_Fields::MEMBER . '_posts_custom_column', array( __CLASS__, 'member_column' ), 10, 2 );
		add_filter( 'manage_' . ZD_Hub_Fields::PROJECT . '_posts_columns', array( __CLASS__, 'project_columns' ) );
		add_action( 'manage_' . ZD_Hub_Fields::PROJECT . '_posts_custom_column', array( __CLASS__, 'project_column' ), 10, 2 );
	}

	public static function add_boxes( $post_type ) {
		$boxes = ZD_Hub_Fields::boxes();
		if ( empty( $boxes[ $post_type ] ) ) {
			return;
		}
		foreach ( $boxes[ $post_type ] as $box => $title ) {
			add_meta_box(
				'zd-hub-' . $box,
				$title,
				array( __CLASS__, 'render_box' ),
				$post_type,
				'gallery' === $box ? 'side' : 'normal',
				'high',
				array( 'box' => $box )
			);
		}
	}

	public static function render_box( $post, $args ) {
		static $nonce_done = false;
		if ( ! $nonce_done ) {
			wp_nonce_field( 'zd_hub_save_meta', self::NONCE );
			$nonce_done = true;
		}
		echo '<div class="zd-hub-fields">';
		foreach ( ZD_Hub_Fields::for_post_type( $post->post_type ) as $key => $field ) {
			if ( $field['box'] !== $args['args']['box'] ) {
				continue;
			}
			self::render_field( $post, $key, $field );
		}
		echo '</div>';
	}

	private static function render_field( $post, $key, $field ) {
		$value = ZD_Hub_Meta::get( $post->ID, $key );
		if ( ( '' === $value || array() === $value ) && isset( $field['default'] ) ) {
			$value = $field['default'];
		}
		$id    = 'zd-hub-field' . $key;
		$name  = 'zd_hub[' . $key . ']';
		$ph    = isset( $field['placeholder'] ) ? ' placeholder="' . esc_attr( $field['placeholder'] ) . '"' : '';
		$help  = isset( $field['help'] ) ? '<p class="description">' . esc_html( $field['help'] ) . '</p>' : '';

		echo '<div class="zd-hub-field zd-hub-field--' . esc_attr( $field['type'] ) . '">';

		if ( 'boolean' === $field['type'] ) {
			printf(
				'<label for="%1$s"><input type="hidden" name="%2$s" value="0"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>%5$s',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( (bool) $value, true, false ),
				esc_html( $field['label'] ),
				wp_kses_post( $help )
			);
			echo '</div>';
			return;
		}

		printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );

		switch ( $field['type'] ) {
			case 'select':
				printf( '<select id="%s" name="%s"><option value="">%s</option>', esc_attr( $id ), esc_attr( $name ), esc_html__( '— Select —', 'zd-humanitarian-hub' ) );
				foreach ( $field['options'] as $opt => $label ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( $opt ), selected( (string) $value, (string) $opt, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'text':
				printf( '<textarea id="%s" name="%s" rows="3"%s>%s</textarea>', esc_attr( $id ), esc_attr( $name ), $ph, esc_textarea( $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- $ph escaped above.
				break;
			case 'lines':
				printf( '<textarea id="%s" name="%s" rows="3">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( implode( "\n", (array) $value ) ) );
				break;
			case 'integer':
			case 'number':
				$attrs = 'number' === $field['type'] ? ' step="any"' : ' step="1"';
				$attrs .= isset( $field['min'] ) ? ' min="' . esc_attr( $field['min'] ) . '"' : '';
				$attrs .= isset( $field['max'] ) ? ' max="' . esc_attr( $field['max'] ) . '"' : '';
				printf( '<input type="number" id="%s" name="%s" value="%s"%s%s>', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), $attrs, $ph ); // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			case 'date':
			case 'url':
			case 'email':
				printf( '<input type="%s" id="%s" name="%s" value="%s"%s>', esc_attr( $field['type'] ), esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), $ph ); // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			case 'id':
			case 'ids':
				self::render_relation( $id, $name, $field, $value );
				break;
			case 'attachment':
				$url = $value ? wp_get_attachment_url( (int) $value ) : '';
				printf(
					'<span class="zd-hub-media" data-multiple="0"><input type="hidden" id="%1$s" name="%2$s" value="%3$s"><span class="zd-hub-media__name">%4$s</span> <button type="button" class="button zd-hub-media__pick">%5$s</button> <button type="button" class="button-link zd-hub-media__clear">%6$s</button></span>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value ),
					esc_html( $url ? wp_basename( $url ) : '' ),
					esc_html__( 'Choose a file', 'zd-humanitarian-hub' ),
					esc_html__( 'Remove', 'zd-humanitarian-hub' )
				);
				break;
			case 'gallery':
				$ids = (array) $value;
				echo '<span class="zd-hub-media" data-multiple="1">';
				printf( '<input type="hidden" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( implode( ',', $ids ) ) );
				echo '<span class="zd-hub-gallery">';
				foreach ( $ids as $att ) {
					echo wp_get_attachment_image( $att, array( 60, 60 ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- core output.
				}
				echo '</span>';
				printf( '<button type="button" class="button zd-hub-media__pick">%s</button> <button type="button" class="button-link zd-hub-media__clear">%s</button>', esc_html__( 'Choose photos', 'zd-humanitarian-hub' ), esc_html__( 'Remove all', 'zd-humanitarian-hub' ) );
				echo '</span>';
				break;
			default:
				printf( '<input type="text" id="%s" name="%s" value="%s"%s>', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), $ph ); // phpcs:ignore WordPress.Security.EscapeOutput
		}

		echo wp_kses_post( $help );
		echo '</div>';
	}

	private static function render_relation( $id, $name, $field, $value ) {
		$multiple = 'ids' === $field['type'];
		$posts    = get_posts(
			array(
				'post_type'      => $field['post_type'],
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'posts_per_page' => 500,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'lang'           => '',
			)
		);
		$selected = array_map( 'intval', (array) $value );

		if ( ! $posts ) {
			echo '<p class="description">' . esc_html__( 'Nothing to select yet.', 'zd-humanitarian-hub' ) . '</p>';
			printf( '<input type="hidden" name="%s" value="">', esc_attr( $name . ( $multiple ? '[]' : '' ) ) );
			return;
		}

		printf(
			'<select id="%s" name="%s"%s>',
			esc_attr( $id ),
			esc_attr( $name . ( $multiple ? '[]' : '' ) ),
			$multiple ? ' multiple size="' . esc_attr( min( 8, count( $posts ) ) ) . '"' : ''
		);
		if ( ! $multiple ) {
			echo '<option value="">' . esc_html__( '— None —', 'zd-humanitarian-hub' ) . '</option>';
		}
		foreach ( $posts as $p ) {
			printf( '<option value="%d"%s>%s</option>', (int) $p->ID, in_array( (int) $p->ID, $selected, true ) ? ' selected' : '', esc_html( get_the_title( $p ) ) );
		}
		echo '</select>';
		if ( $multiple ) {
			printf( '<input type="hidden" name="%s" value="">', esc_attr( $name . '[]' ) );
		}
	}

	public static function save( $post_id, $post ) {
		if ( ! isset( $_POST[ self::NONCE ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE ] ) ), 'zd_hub_save_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$fields = ZD_Hub_Fields::for_post_type( $post->post_type );
		if ( ! $fields ) {
			return;
		}
		$input = isset( $_POST['zd_hub'] ) ? (array) wp_unslash( $_POST['zd_hub'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised per field below.

		foreach ( $fields as $key => $field ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue; // Field not in the submitted form: leave it alone.
			}
			$clean = ZD_Hub_Fields::sanitize( $input[ $key ], $field );
			if ( null === $clean ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $clean );
			}
		}

		if ( ZD_Hub_Fields::PROJECT === $post->post_type ) {
			$has_figures = '' !== ZD_Hub_Meta::get( $post_id, '_humanitarian_project_beneficiaries' ) || '' !== ZD_Hub_Meta::get( $post_id, '_humanitarian_project_budget' );
			if ( $has_figures && '' === ZD_Hub_Meta::get( $post_id, '_humanitarian_project_figures_source' ) ) {
				set_transient( 'zd_hub_notice_' . get_current_user_id(), 'missing_source', 60 );
			}
			$progress = ZD_Hub_Meta::get( $post_id, '_humanitarian_project_impact_percentage' );
			if ( '' !== $progress && '' === ZD_Hub_Meta::get( $post_id, '_humanitarian_project_progress_date' ) ) {
				set_transient( 'zd_hub_notice_' . get_current_user_id(), 'missing_progress_date', 60 );
			}
		}
	}

	public static function notices() {
		$key    = 'zd_hub_notice_' . get_current_user_id();
		$notice = get_transient( $key );
		if ( ! $notice ) {
			return;
		}
		delete_transient( $key );
		$messages = array(
			'missing_source'        => __( 'Beneficiaries or budget are filled in without a source: these figures will not be displayed until the source is given.', 'zd-humanitarian-hub' ),
			'missing_progress_date' => __( 'Progress has no measurement date: it will not be displayed until the date is given.', 'zd-humanitarian-hub' ),
		);
		if ( isset( $messages[ $notice ] ) ) {
			printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', esc_html( $messages[ $notice ] ) );
		}
	}

	public static function enqueue( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, array_keys( ZD_Hub_Fields::boxes() ), true ) || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'zd-hub-admin', ZD_HUB_URL . 'assets/css/admin.css', array(), ZD_HUB_VERSION );
		wp_enqueue_script( 'zd-hub-admin', ZD_HUB_URL . 'assets/js/admin.js', array( 'media-editor', 'wp-i18n' ), ZD_HUB_VERSION, true );
		wp_set_script_translations( 'zd-hub-admin', 'zd-humanitarian-hub', ZD_HUB_PATH . 'languages' );
	}

	public static function member_columns( $cols ) {
		$cols['zd_consent'] = __( 'Publication consent', 'zd-humanitarian-hub' );
		return $cols;
	}

	public static function member_column( $col, $post_id ) {
		if ( 'zd_consent' === $col ) {
			echo ZD_Hub_Meta::get( $post_id, '_zd_team_consent' ) ? esc_html__( 'Yes', 'zd-humanitarian-hub' ) : '<strong>' . esc_html__( 'No (hidden)', 'zd-humanitarian-hub' ) . '</strong>';
		}
	}

	public static function project_columns( $cols ) {
		$cols['zd_status'] = __( 'Status', 'zd-humanitarian-hub' );
		$cols['zd_code']   = __( 'Code', 'zd-humanitarian-hub' );
		return $cols;
	}

	public static function project_column( $col, $post_id ) {
		if ( 'zd_status' === $col ) {
			$statuses = ZD_Hub_Fields::project_statuses();
			$s        = ZD_Hub_Meta::get( $post_id, '_humanitarian_project_status' );
			echo esc_html( isset( $statuses[ $s ] ) ? $statuses[ $s ] : '—' );
		} elseif ( 'zd_code' === $col ) {
			$code = ZD_Hub_Meta::get( $post_id, '_humanitarian_project_code' );
			echo esc_html( $code ? $code : '—' );
		}
	}
}
