<?php
/**
 * Plugin Name: ZD Humanitarian Hub
 * Description: Gestion et affichage des projets humanitaires et rapports d'impact pour ONG. CPT + widgets Elementor 100% customisables.
 * Version: 1.0
 * Author: JID Technology
 * Requires Plugins: elementor
 * Text Domain: zd-humanitarian-hub
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) exit;

define('ZD_HUMANITARIAN_VERSION', '1.0');
define('ZD_HUMANITARIAN_PATH', plugin_dir_path(__FILE__));
define('ZD_HUMANITARIAN_URL', plugin_dir_url(__FILE__));

/**
 * Charge les fichiers du plugin
 */
require_once ZD_HUMANITARIAN_PATH . 'includes/class-zd-humanitarian-cpt.php';
require_once ZD_HUMANITARIAN_PATH . 'includes/class-zd-humanitarian-meta.php';
require_once ZD_HUMANITARIAN_PATH . 'includes/class-zd-humanitarian-default-terms.php';

/**
 * Initialise les classes principales
 */
add_action('plugins_loaded', function() {
    new ZD_Humanitarian_CPT();
    new ZD_Humanitarian_Meta();
    new ZD_Humanitarian_Default_Terms();
});

/**
 * Active le plugin : crée les catégories et régions par défaut
 */
register_activation_hook(__FILE__, function() {
    // Enregistre les CPT et taxonomies pour pouvoir créer les termes
    (new ZD_Humanitarian_CPT())->register_post_types();
    (new ZD_Humanitarian_CPT())->register_taxonomies();
    (new ZD_Humanitarian_Default_Terms())->create_default_terms();

    // Vide les permaliens
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

/**
 * Vérifie qu'Elementor est actif
 */
function zd_humanitarian_check_elementor() {
    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-warning"><p><strong>ZD Humanitarian Hub</strong> nécessite Elementor pour les widgets. Les CPT "Projets" et "Rapports" restent fonctionnels sans Elementor.</p></div>';
        });
        return false;
    }
    return true;
}

/**
 * Enregistre les widgets Elementor
 */
function zd_humanitarian_register_widgets($widgets_manager) {
    require_once ZD_HUMANITARIAN_PATH . 'widgets/class-zd-projects-list-widget.php';
    require_once ZD_HUMANITARIAN_PATH . 'widgets/class-zd-reports-grid-widget.php';
    require_once ZD_HUMANITARIAN_PATH . 'widgets/class-zd-projects-map-widget.php';
    
    $widgets_manager->register(new \ZD_Projects_List_Widget());
    $widgets_manager->register(new \ZD_Reports_Grid_Widget());
    $widgets_manager->register(new \ZD_Projects_Map_Widget());
}

/**
 * Catégorie Elementor partagée avec ZD Audio Player
 */
function zd_humanitarian_register_category($elements_manager) {
    $elements_manager->add_category(
        'zd-podcast',
        [
            'title' => 'Zoom Est — Podcasts',
            'icon'  => 'fa fa-microphone',
        ]
    );
}

add_action('plugins_loaded', function() {
    if (!zd_humanitarian_check_elementor()) return;

    add_action('elementor/widgets/register', 'zd_humanitarian_register_widgets');
    add_action('elementor/elements/categories_registered', 'zd_humanitarian_register_category');
}, 20); // Priorité 20 pour passer après l'init du CPT

/**
 * Charge les assets (CSS/JS)
 */
add_action('wp_enqueue_scripts', function() {
    // Leaflet CSS/JS pour la carte interactive
    wp_enqueue_style('leaflet-css', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css', [], '1.9.4');
    wp_enqueue_script('leaflet-js', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js', [], '1.9.4', true);
    
    // CSS widgets customisables
    wp_enqueue_style('zd-humanitarian-widgets', ZD_HUMANITARIAN_URL . 'assets/css/widgets.css', [], ZD_HUMANITARIAN_VERSION);
    
    // JS pour la carte
    wp_enqueue_script('zd-humanitarian-map', ZD_HUMANITARIAN_URL . 'assets/js/projects-map.js', ['leaflet-js'], ZD_HUMANITARIAN_VERSION, true);
});

/**
 * Charge les assets dans l'éditeur Elementor
 */
add_action('elementor/editor/before_enqueue_scripts', function() {
    wp_enqueue_style('leaflet-css', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css', [], '1.9.4');
    wp_enqueue_script('leaflet-js', 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js', [], '1.9.4', true);
});
