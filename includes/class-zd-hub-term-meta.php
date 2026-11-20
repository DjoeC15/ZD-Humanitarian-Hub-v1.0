<?php
/**
 * Intervention domain term meta: order, lead, image, activities.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Term_Meta {

	const TAX = 'zd_domain';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 20 );
		add_action( self::TAX . '_add_form_fields', array( __CLASS__, 'add_form' ) );
		add_action( self::TAX . '_edit_form_fields', array( __CLASS__, 'edit_form' ) );
		add_action( 'created_' . self::TAX, array( __CLASS__, 'save' ) );
		add_action( 'edited_' . self::TAX, array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'manage_edit-' . self::TAX . '_columns', array( __CLASS__, 'columns' ) );
		add_filter( 'manage_' . self::TAX . '_custom_column', array( __CLASS__, 'column' ), 10, 3 );
	}

	/**
	 * @return array<string,array>
	 */
	public static function fields() {
		return array(
			'zd_domain_order'      => array( 'type' => 'integer', 'label' => __( 'Order', 'zd-humanitarian-hub' ) ),
			'zd_domain_lead'       => array( 'type' => 'text', 'label' => __( 'Lead paragraph', 'zd-humanitarian-hub' ) ),
			'zd_domain_image'      => array( 'type' => 'attachment', 'label' => __( 'Image', 'zd-humanitarian-hub' ) ),
			'zd_domain_activities' => array( 'type' => 'lines', 'label' => __( 'What we do (one item per line)', 'zd-humanitarian-hub' ) ),
		);
	}

	public static function register() {
		foreach ( self::fields() as $key => $field ) {
			$args = ZD_Hub_Fields::meta_args( $field );
			register_term_meta(
				self::TAX,
				$key,
				array(
					'type'              => $args['type'],
					'single'            => true,
					'show_in_rest'      => $args['show_in_rest'],
					'sanitize_callback' => static function ( $value ) use ( $field ) {
						$clean = ZD_Hub_Fields::sanitize( $value, $field );
						if ( null !== $clean ) {
							return $clean;
						}
						return 'lines' === $field['type'] ? array() : '';
					},
					'auth_callback'     => static function () {
						return current_user_can( 'manage_categories' );
					},
				)
			);
		}
	}

	/**
	 * Read a term field.
	 *
	 * @param int    $term_id Term id.
	 * @param string $key     Meta key.
	 * @return mixed
	 */
	public static function get( $term_id, $key ) {
		$fields = self::fields();
		$value  = get_term_meta( $term_id, $key, true );
		if ( ! isset( $fields[ $key ] ) ) {
			return $value;
		}
		$clean = ( '' === $value || null === $value ) ? null : ZD_Hub_Fields::sanitize( $value, $fields[ $key ] );
		if ( null === $clean ) {
			return 'lines' === $fields[ $key ]['type'] ? array() : '';
		}
		return $clean;
	}

	public static function add_form() {
		wp_nonce_field( 'zd_hub_term', 'zd_hub_term_nonce' );
		foreach ( self::fields() as $key => $field ) {
			echo '<div class="form-field">';
			self::input( $key, $field, 'lines' === $field['type'] ? array() : '' );
			echo '</div>';
		}
	}

	public static function edit_form( $term ) {
		wp_nonce_field( 'zd_hub_term', 'zd_hub_term_nonce' );
		foreach ( self::fields() as $key => $field ) {
			echo '<tr class="form-field"><th scope="row">';
			printf( '<label for="%s">%s</label>', esc_attr( $key ), esc_html( $field['label'] ) );
			echo '</th><td>';
			self::input( $key, $field, self::get( $term->term_id, $key ), false );
			echo '</td></tr>';
		}
	}

	private static function input( $key, $field, $value, $with_label = true ) {
		if ( $with_label ) {
			printf( '<label for="%s">%s</label>', esc_attr( $key ), esc_html( $field['label'] ) );
		}
		switch ( $field['type'] ) {
			case 'integer':
				printf( '<input type="number" step="1" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $key ), esc_attr( $value ) );
				break;
			case 'text':
				printf( '<textarea id="%1$s" name="%1$s" rows="3">%2$s</textarea>', esc_attr( $key ), esc_textarea( $value ) );
				break;
			case 'lines':
				printf( '<textarea id="%1$s" name="%1$s" rows="6">%2$s</textarea>', esc_attr( $key ), esc_textarea( implode( "\n", (array) $value ) ) );
				break;
			case 'attachment':
				printf(
					'<span class="zd-hub-media zd-hub-term-image" data-multiple="0" data-images="1"><input type="hidden" id="%1$s" name="%1$s" value="%2$s"><span class="zd-hub-gallery">%3$s</span><span class="zd-hub-media__name"></span> <button type="button" class="button zd-hub-media__pick">%4$s</button> <button type="button" class="button-link zd-hub-media__clear">%5$s</button></span>',
					esc_attr( $key ),
					esc_attr( $value ),
					$value ? wp_get_attachment_image( (int) $value, 'thumbnail' ) : '', // phpcs:ignore WordPress.Security.EscapeOutput -- core output.
					esc_html__( 'Choose an image', 'zd-humanitarian-hub' ),
					esc_html__( 'Remove', 'zd-humanitarian-hub' )
				);
				break;
		}
	}

	public static function save( $term_id ) {
		if ( ! isset( $_POST['zd_hub_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zd_hub_term_nonce'] ) ), 'zd_hub_term' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_categories' ) ) {
			return;
		}
		foreach ( self::fields() as $key => $field ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$clean = ZD_Hub_Fields::sanitize( wp_unslash( $_POST[ $key ] ), $field ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised by schema.
			if ( null === $clean ) {
				delete_term_meta( $term_id, $key );
			} else {
				update_term_meta( $term_id, $key, $clean );
			}
		}
	}

	public static function enqueue( $hook ) {
		if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) || ! isset( $_GET['taxonomy'] ) || self::TAX !== $_GET['taxonomy'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'zd-hub-admin', ZD_HUB_URL . 'assets/css/admin.css', array(), ZD_HUB_VERSION );
		wp_enqueue_script( 'zd-hub-admin', ZD_HUB_URL . 'assets/js/admin.js', array( 'media-editor', 'wp-i18n' ), ZD_HUB_VERSION, true );
		wp_set_script_translations( 'zd-hub-admin', 'zd-humanitarian-hub', ZD_HUB_PATH . 'languages' );
	}

	public static function columns( $cols ) {
		$cols['zd_order'] = __( 'Order', 'zd-humanitarian-hub' );
		return $cols;
	}

	public static function column( $out, $col, $term_id ) {
		if ( 'zd_order' === $col ) {
			$o = self::get( $term_id, 'zd_domain_order' );
			return esc_html( '' === $o ? '—' : (string) $o );
		}
		return $out;
	}

	/**
	 * Domains sorted by their order field.
	 *
	 * @param array $args Extra get_terms args.
	 * @return WP_Term[]
	 */
	public static function ordered_domains( array $args = array() ) {
		$terms = get_terms( array_merge( array( 'taxonomy' => self::TAX, 'hide_empty' => false ), $args ) );
		if ( is_wp_error( $terms ) ) {
			return array();
		}
		usort(
			$terms,
			static function ( $a, $b ) {
				$oa = (int) self::get( $a->term_id, 'zd_domain_order' );
				$ob = (int) self::get( $b->term_id, 'zd_domain_order' );
				return $oa === $ob ? strcmp( $a->name, $b->name ) : $oa - $ob;
			}
		);
		return $terms;
	}
}
