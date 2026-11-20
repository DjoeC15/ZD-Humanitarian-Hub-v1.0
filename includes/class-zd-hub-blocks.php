<?php
/**
 * Dynamic blocks (server-rendered) and equivalent shortcodes.
 *
 * Blocks: zd/projects, zd/project-facts, zd/reports, zd/partners, zd/team, zd/map.
 * Shortcodes: [zd_projects], [zd_project_facts], [zd_reports], [zd_partners], [zd_team], [zd_map]
 * accept the same attributes in lower case (show_filters="0", post_id="12", …).
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Blocks {

	/**
	 * Block slug => renderer method.
	 *
	 * @return array<string,string>
	 */
	public static function map() {
		return array(
			'projects'      => 'projects',
			'project-facts' => 'project_facts',
			'reports'       => 'reports',
			'partners'      => 'partners',
			'team'          => 'team',
			'map'           => 'map',
		);
	}

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 30 );
		add_filter( 'block_categories_all', array( __CLASS__, 'category' ) );
	}

	public static function category( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'zd-hub',
				'title' => __( 'Humanitarian Hub', 'zd-humanitarian-hub' ),
				'icon'  => null,
			)
		);
		return $categories;
	}

	public static function register() {
		wp_register_script(
			'zd-hub-blocks-editor',
			ZD_HUB_URL . 'assets/js/blocks-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n', 'wp-data' ),
			ZD_HUB_VERSION,
			true
		);
		wp_set_script_translations( 'zd-hub-blocks-editor', 'zd-humanitarian-hub', ZD_HUB_PATH . 'languages' );
		wp_add_inline_script(
			'zd-hub-blocks-editor',
			'window.zdHubEditor = ' . wp_json_encode(
				array(
					'statuses' => ZD_Hub_Fields::project_statuses(),
					'types'    => ZD_Hub_Fields::partner_types(),
				)
			) . ';',
			'before'
		);

		foreach ( self::map() as $slug => $method ) {
			register_block_type(
				ZD_HUB_PATH . 'blocks/' . $slug,
				array(
					'render_callback' => static function ( $attributes, $content = '', $block = null ) use ( $method ) {
						if ( 'project_facts' === $method && empty( $attributes['postId'] ) && $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) {
							$attributes['postId'] = (int) $block->context['postId'];
						}
						$html = call_user_func( array( 'ZD_Hub_Render', $method ), (array) $attributes );
						if ( '' === $html ) {
							return '';
						}
						return sprintf( '<div %s>%s</div>', get_block_wrapper_attributes(), $html );
					},
				)
			);
			add_shortcode( 'zd_' . str_replace( '-', '_', $slug ), array( __CLASS__, 'shortcode_' . $method ) );
		}
	}

	/**
	 * Map shortcode attributes (snake_case) to block attributes (camelCase).
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return array
	 */
	private static function atts( $atts ) {
		$out = array();
		foreach ( (array) $atts as $k => $v ) {
			$k = lcfirst( str_replace( ' ', '', ucwords( str_replace( '_', ' ', (string) $k ) ) ) );
			if ( in_array( $v, array( 'true', 'false', '0', '1' ), true ) && in_array( $k, array( 'showFilters' ), true ) ) {
				$v = in_array( $v, array( 'true', '1' ), true );
			}
			$out[ $k ] = $v;
		}
		return $out;
	}

	public static function shortcode_projects( $atts ) {
		return ZD_Hub_Render::projects( self::atts( $atts ) );
	}

	public static function shortcode_project_facts( $atts ) {
		return ZD_Hub_Render::project_facts( self::atts( $atts ) );
	}

	public static function shortcode_reports( $atts ) {
		return ZD_Hub_Render::reports( self::atts( $atts ) );
	}

	public static function shortcode_partners( $atts ) {
		return ZD_Hub_Render::partners( self::atts( $atts ) );
	}

	public static function shortcode_team( $atts ) {
		return ZD_Hub_Render::team( self::atts( $atts ) );
	}

	public static function shortcode_map( $atts ) {
		return ZD_Hub_Render::map( self::atts( $atts ) );
	}
}
