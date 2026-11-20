<?php
/**
 * Optional Elementor integration. Loaded only when Elementor is active;
 * the plugin works fully without it (blocks, shortcodes, templates).
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Elementor {

	public static function init() {
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'widgets' ) );
	}

	public static function category( $elements_manager ) {
		$elements_manager->add_category(
			'zd-hub',
			array(
				'title' => __( 'Humanitarian Hub', 'zd-humanitarian-hub' ),
				'icon'  => 'eicon-map-pin',
			)
		);
	}

	public static function widgets( $widgets_manager ) {
		require_once ZD_HUB_PATH . 'widgets/class-zd-hub-widget-base.php';
		require_once ZD_HUB_PATH . 'widgets/class-zd-hub-widgets.php';
		foreach ( array( 'ZD_Projects_List_Widget', 'ZD_Reports_Grid_Widget', 'ZD_Projects_Map_Widget', 'ZD_Partners_Widget', 'ZD_Team_Widget' ) as $class ) {
			$widgets_manager->register( new $class() );
		}
	}
}
