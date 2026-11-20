<?php
/**
 * Page templates for projects, reports and domains.
 *
 * Order of precedence:
 * 1. the theme's standard hierarchy file (single-humanitarian_project.php, …);
 * 2. the theme's override in /zd-hub/ (zd-hub/single-project.php, …);
 * 3. the plugin's templates/ file.
 * Block themes keep their own templates (the plugin only provides blocks there).
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Templates {

	public static function init() {
		add_filter( 'template_include', array( __CLASS__, 'template_include' ), 20 );
	}

	public static function template_include( $template ) {
		if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ) {
			return $template;
		}

		$map = array();
		if ( is_singular( ZD_Hub_Fields::PROJECT ) ) {
			$map = array( 'single-' . ZD_Hub_Fields::PROJECT . '.php', 'single-project' );
		} elseif ( is_post_type_archive( ZD_Hub_Fields::PROJECT ) ) {
			$map = array( 'archive-' . ZD_Hub_Fields::PROJECT . '.php', 'archive-project' );
		} elseif ( is_singular( ZD_Hub_Fields::REPORT ) ) {
			$map = array( 'single-' . ZD_Hub_Fields::REPORT . '.php', 'single-report' );
		} elseif ( is_post_type_archive( ZD_Hub_Fields::REPORT ) ) {
			$map = array( 'archive-' . ZD_Hub_Fields::REPORT . '.php', 'archive-report' );
		} elseif ( is_tax( 'zd_domain' ) ) {
			$map = array( 'taxonomy-zd_domain.php', 'taxonomy-domain' );
		}

		if ( ! $map ) {
			return $template;
		}

		// 1. Theme provides the standard hierarchy file: respect it.
		if ( locate_template( array( $map[0] ) ) ) {
			return $template;
		}

		// 2 and 3. Theme override in /zd-hub/, then the plugin file.
		$path = zd_hub_locate_template( $map[1] );
		if ( $path ) {
			ZD_Hub_Assets::use_front();
			return $path;
		}
		return $template;
	}
}
