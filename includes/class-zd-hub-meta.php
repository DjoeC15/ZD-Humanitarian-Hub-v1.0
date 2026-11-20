<?php
/**
 * Post meta registration (REST + block editor visible, typed, sanitised).
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Meta {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 20 );
	}

	public static function register() {
		foreach ( ZD_Hub_Fields::all() as $post_type => $fields ) {
			foreach ( $fields as $key => $field ) {
				$args = ZD_Hub_Fields::meta_args( $field );
				$meta = array(
					'type'              => $args['type'],
					'single'            => true,
					'show_in_rest'      => $args['show_in_rest'],
					'description'       => isset( $field['label'] ) ? $field['label'] : '',
						'sanitize_callback' => static function ( $value ) use ( $field ) {
							$clean = ZD_Hub_Fields::sanitize( $value, $field );
							if ( null !== $clean ) {
								return $clean;
							}
							// Empty value: keep the right type so REST does not reject it.
							switch ( $field['type'] ) {
								case 'ids':
								case 'gallery':
								case 'lines':
									return array();
								case 'boolean':
									return false;
								default:
									return '';
							}
						},
						'auth_callback'     => static function ( $allowed, $meta_key, $object_id ) {
							return current_user_can( 'edit_post', $object_id );
						},
				);
				if ( isset( $field['default'] ) ) {
					$meta['default'] = $field['default'];
				}
				register_post_meta( $post_type, $key, $meta );
			}
		}
	}

	/**
	 * Read a field with v1-compatible normalisation (v1 stored everything as text).
	 *
	 * @param int    $post_id Post id.
	 * @param string $key     Meta key.
	 * @return mixed Typed value, or '' / array() when empty.
	 */
	public static function get( $post_id, $key ) {
		$fields = ZD_Hub_Fields::for_post_type( get_post_type( $post_id ) );
		$value  = get_post_meta( $post_id, $key, true );
		if ( ! isset( $fields[ $key ] ) ) {
			return $value;
		}
		$field = $fields[ $key ];
		if ( '' === $value || null === $value || false === $value ) {
			return in_array( $field['type'], array( 'ids', 'gallery', 'lines' ), true ) ? array() : '';
		}
		$clean = ZD_Hub_Fields::sanitize( $value, $field );
		if ( null === $clean ) {
			return in_array( $field['type'], array( 'ids', 'gallery', 'lines' ), true ) ? array() : '';
		}
		return $clean;
	}
}
