<?php
/**
 * Plugin Name:       ZD Humanitarian Hub
 * Plugin URI:        https://github.com/DjoeC15/ZD-Humanitarian-Hub-v1.0
 * Description:       Projects, reports, partners, team and intervention domains for humanitarian NGOs. Dynamic blocks, overridable templates, optional Elementor widgets.
 * Version:           2.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            JID Technology
 * Author URI:        https://jidtech.tech
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zd-humanitarian-hub
 * Domain Path:       /languages
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZD_HUB_VERSION', '2.0.0' );
define( 'ZD_HUB_DB_VERSION', 2 );
define( 'ZD_HUB_FILE', __FILE__ );
define( 'ZD_HUB_PATH', plugin_dir_path( __FILE__ ) );
define( 'ZD_HUB_URL', plugin_dir_url( __FILE__ ) );

// v1 constants kept for third-party code that used them.
define( 'ZD_HUMANITARIAN_VERSION', ZD_HUB_VERSION );
define( 'ZD_HUMANITARIAN_PATH', ZD_HUB_PATH );
define( 'ZD_HUMANITARIAN_URL', ZD_HUB_URL );

require_once ZD_HUB_PATH . 'includes/functions.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-fields.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-content-types.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-meta.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-admin.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-term-meta.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-templates.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-render.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-blocks.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-assets.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-polylang.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-install.php';
require_once ZD_HUB_PATH . 'includes/class-zd-hub-elementor.php';

add_action(
	'plugins_loaded',
	static function () {
		ZD_Hub_Content_Types::init();
		ZD_Hub_Meta::init();
		ZD_Hub_Term_Meta::init();
		ZD_Hub_Templates::init();
		ZD_Hub_Blocks::init();
		ZD_Hub_Assets::init();
		ZD_Hub_Polylang::init();
		ZD_Hub_Install::init();
		ZD_Hub_Elementor::init();
		if ( is_admin() ) {
			ZD_Hub_Admin::init();
		}
	}
);

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'zd-humanitarian-hub', false, dirname( plugin_basename( ZD_HUB_FILE ) ) . '/languages' );
	},
	1
);

register_activation_hook( __FILE__, array( 'ZD_Hub_Install', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'ZD_Hub_Install', 'deactivate' ) );
