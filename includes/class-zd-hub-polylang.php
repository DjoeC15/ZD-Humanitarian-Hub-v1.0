<?php
/**
 * Polylang compatibility: translatable post types and taxonomies,
 * and which meta are copied/synchronised between translations.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Polylang {

	public static function init() {
		add_filter( 'pll_get_post_types', array( __CLASS__, 'post_types' ), 10, 2 );
		add_filter( 'pll_get_taxonomies', array( __CLASS__, 'taxonomies' ), 10, 2 );
		add_filter( 'pll_copy_post_metas', array( __CLASS__, 'copy_metas' ), 10, 3 );
		add_filter( 'pll_copy_term_metas', array( __CLASS__, 'copy_term_metas' ), 10, 3 );
		add_filter( 'pll_translate_post_meta', array( __CLASS__, 'translate_relation' ), 10, 3 );
	}

	/**
	 * Relations point to the translation of the related post when it exists.
	 *
	 * @param mixed  $value Meta value.
	 * @param string $key   Meta key.
	 * @param string $lang  Target language slug.
	 * @return mixed
	 */
	public static function translate_relation( $value, $key, $lang ) {
		if ( ! function_exists( 'pll_get_post' ) ) {
			return $value;
		}
		foreach ( ZD_Hub_Fields::all() as $fields ) {
			if ( ! isset( $fields[ $key ] ) || ! in_array( $fields[ $key ]['type'], array( 'id', 'ids' ), true ) ) {
				continue;
			}
			$map = static function ( $id ) use ( $lang ) {
				$tr = pll_get_post( (int) $id, $lang );
				return $tr ? $tr : (int) $id;
			};
			return is_array( $value ) ? array_map( $map, $value ) : $map( $value );
		}
		return $value;
	}

	public static function post_types( $types, $is_settings ) {
		foreach ( array( ZD_Hub_Fields::PROJECT, ZD_Hub_Fields::REPORT, ZD_Hub_Fields::PARTNER, ZD_Hub_Fields::MEMBER ) as $pt ) {
			if ( $is_settings ) {
				unset( $types[ $pt ] ); // Forced on: not offered as an option.
			} else {
				$types[ $pt ] = $pt;
			}
		}
		return $types;
	}

	public static function taxonomies( $taxonomies, $is_settings ) {
		foreach ( array( 'project_category', 'project_region', 'project_locality', 'report_category', 'zd_domain', 'zd_team_unit' ) as $tax ) {
			if ( $is_settings ) {
				unset( $taxonomies[ $tax ] );
			} else {
				$taxonomies[ $tax ] = $tax;
			}
		}
		return $taxonomies;
	}

	/**
	 * Language-independent values (numbers, dates, relations, files) are copied
	 * when a translation is created and kept in sync; texts stay per language.
	 */
	public static function copy_metas( $keys, $sync, $from ) {
		$type = get_post_type( $from );
		foreach ( ZD_Hub_Fields::for_post_type( $type ) as $key => $field ) {
			if ( ! empty( $field['sync'] ) ) {
				$keys[] = $key;
			}
		}
		return array_values( array_unique( $keys ) );
	}

	public static function copy_term_metas( $keys, $sync, $from ) {
		$keys[] = 'zd_domain_order';
		$keys[] = 'zd_domain_image';
		return array_values( array_unique( $keys ) );
	}
}
