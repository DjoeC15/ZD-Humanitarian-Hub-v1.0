<?php
/**
 * Classe pour enregistrer les Custom Post Types et Taxonomies
 */

if (!defined('ABSPATH')) exit;

class ZD_Humanitarian_CPT {

    public function __construct() {
        add_action('init', [$this, 'register_post_types']);
        add_action('init', [$this, 'register_taxonomies']);
    }

    /**
     * Enregistre les Custom Post Types
     */
    public function register_post_types() {
        // CPT : Projets humanitaires
        register_post_type('humanitarian_project', [
            'label' => 'Projets humanitaires',
            'labels' => [
                'name' => 'Projets',
                'singular_name' => 'Projet',
                'add_new' => 'Ajouter un projet',
                'add_new_item' => 'Ajouter un nouveau projet',
                'edit_item' => 'Modifier le projet',
                'new_item' => 'Nouveau projet',
                'view_item' => 'Voir le projet',
                'search_items' => 'Rechercher des projets',
                'not_found' => 'Aucun projet trouvé',
                'not_found_in_trash' => 'Aucun projet dans la corbeille',
            ],
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'query_var' => true,
            'rewrite' => ['slug' => 'projets', 'with_front' => false],
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => 20,
            'menu_icon' => 'dashicons-location-alt',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author'],
        ]);

        // CPT : Rapports humanitaires
        register_post_type('humanitarian_report', [
            'label' => 'Rapports d\'impact',
            'labels' => [
                'name' => 'Rapports',
                'singular_name' => 'Rapport',
                'add_new' => 'Ajouter un rapport',
                'add_new_item' => 'Ajouter un nouveau rapport',
                'edit_item' => 'Modifier le rapport',
                'new_item' => 'Nouveau rapport',
                'view_item' => 'Voir le rapport',
                'search_items' => 'Rechercher des rapports',
                'not_found' => 'Aucun rapport trouvé',
                'not_found_in_trash' => 'Aucun rapport dans la corbeille',
            ],
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'query_var' => true,
            'rewrite' => ['slug' => 'rapports', 'with_front' => false],
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => 21,
            'menu_icon' => 'dashicons-text-page',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author'],
        ]);
    }

    /**
     * Enregistre les Taxonomies
     */
    public function register_taxonomies() {
        // Taxonomie : Catégories de projets (Eau, Éducation, Santé, etc.)
        register_taxonomy('project_category', 'humanitarian_project', [
            'label' => 'Catégories de projets',
            'labels' => [
                'name' => 'Catégories',
                'singular_name' => 'Catégorie',
                'search_items' => 'Rechercher des catégories',
                'all_items' => 'Toutes les catégories',
                'edit_item' => 'Modifier la catégorie',
                'update_item' => 'Mettre à jour la catégorie',
                'add_new_item' => 'Ajouter une nouvelle catégorie',
                'new_item_name' => 'Nom de la nouvelle catégorie',
            ],
            'public' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => ['slug' => 'categorie-projet', 'with_front' => false],
        ]);

        // Taxonomie : Régions/Provinces (RDC)
        register_taxonomy('project_region', 'humanitarian_project', [
            'label' => 'Régions/Provinces',
            'labels' => [
                'name' => 'Régions',
                'singular_name' => 'Région',
                'search_items' => 'Rechercher des régions',
                'all_items' => 'Toutes les régions',
                'edit_item' => 'Modifier la région',
                'update_item' => 'Mettre à jour la région',
                'add_new_item' => 'Ajouter une nouvelle région',
                'new_item_name' => 'Nom de la nouvelle région',
            ],
            'public' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => ['slug' => 'region', 'with_front' => false],
        ]);

        // Taxonomie : Localités/Villages (granularité fine)
        register_taxonomy('project_locality', 'humanitarian_project', [
            'label' => 'Localités/Villages',
            'labels' => [
                'name' => 'Localités',
                'singular_name' => 'Localité',
                'search_items' => 'Rechercher des localités',
                'all_items' => 'Toutes les localités',
                'edit_item' => 'Modifier la localité',
                'update_item' => 'Mettre à jour la localité',
                'add_new_item' => 'Ajouter une nouvelle localité',
                'new_item_name' => 'Nom de la nouvelle localité',
            ],
            'public' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => ['slug' => 'localite', 'with_front' => false],
        ]);

        // Taxonomie : Catégories de rapports
        register_taxonomy('report_category', 'humanitarian_report', [
            'label' => 'Catégories de rapports',
            'labels' => [
                'name' => 'Catégories',
                'singular_name' => 'Catégorie',
                'search_items' => 'Rechercher des catégories',
                'all_items' => 'Toutes les catégories',
                'edit_item' => 'Modifier la catégorie',
                'update_item' => 'Mettre à jour la catégorie',
                'add_new_item' => 'Ajouter une nouvelle catégorie',
                'new_item_name' => 'Nom de la nouvelle catégorie',
            ],
            'public' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => ['slug' => 'categorie-rapport', 'with_front' => false],
        ]);
    }
}
