<?php
/**
 * Front-end assets, enqueued only when something on the page needs them.
 *
 * Themes can drop the default stylesheet with:
 *   add_filter( 'zd_hub_load_default_styles', '__return_false' );
 * and style the .zd-* markup themselves, or keep it and set the --zd-* variables.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Assets {

	const LEAFLET_VERSION = '1.9.4';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'detect' ) );
	}

	/**
	 * Enqueue the stylesheet in <head> when the current post uses a hub block
	 * or shortcode, so it does not arrive late in the footer.
	 */
	public static function detect() {
		if ( ! is_singular() ) {
			return;
		}
		$post = get_post();
		if ( ! $post ) {
			return;
		}
		$content = (string) $post->post_content;
		if ( false !== strpos( $content, '<!-- wp:zd/' ) || false !== strpos( $content, '[zd_' ) ) {
			self::use_front();
		}
	}

	public static function register() {
		wp_register_style( 'zd-hub', ZD_HUB_URL . 'assets/css/zd-hub.css', array(), ZD_HUB_VERSION );
		wp_register_script( 'zd-hub-filters', ZD_HUB_URL . 'assets/js/zd-filters.js', array( 'wp-i18n' ), ZD_HUB_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_set_script_translations( 'zd-hub-filters', 'zd-humanitarian-hub', ZD_HUB_PATH . 'languages' );
		wp_register_script( 'zd-hub-map', ZD_HUB_URL . 'assets/js/zd-map.js', array(), ZD_HUB_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'zd-hub-map',
			'zdHubMap',
			array(
				'leafletJs'  => ZD_HUB_URL . 'assets/vendor/leaflet/leaflet.js?ver=' . self::LEAFLET_VERSION,
				'leafletCss' => ZD_HUB_URL . 'assets/vendor/leaflet/leaflet.css?ver=' . self::LEAFLET_VERSION,
				'tiles'      => apply_filters( 'zd_hub_map_tiles', 'https://tile.openstreetmap.org/{z}/{x}/{y}.png' ),
				'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
				'viewLabel'  => __( 'View the project', 'zd-humanitarian-hub' ),
			)
		);
	}

	public static function use_front() {
		if ( apply_filters( 'zd_hub_load_default_styles', true ) ) {
			self::enqueue_style();
		}
	}

	public static function use_filters() {
		wp_enqueue_script( 'zd-hub-filters' );
	}

	public static function use_map() {
		wp_enqueue_script( 'zd-hub-map' );
	}

	/**
	 * Enqueue the stylesheet; when called after wp_head it is printed in the footer,
	 * which WordPress supports for classic themes.
	 */
	private static function enqueue_style() {
		if ( ! wp_style_is( 'zd-hub', 'registered' ) ) {
			self::register();
		}
		wp_enqueue_style( 'zd-hub' );
	}
}
