<?php
/**
 * Classe pour gérer les métadonnées custom des projets et rapports
 */

if (!defined('ABSPATH')) exit;

class ZD_Humanitarian_Meta {

    public function __construct() {
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
        add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
        add_action('save_post_humanitarian_project', [$this, 'save_project_meta']);
        add_action('save_post_humanitarian_report', [$this, 'save_report_meta']);
    }

    /**
     * Enregistre les scripts/styles admin
     */
    public function enqueue_admin_scripts($hook) {
        global $post_type;
        
        if (in_array($post_type, ['humanitarian_project', 'humanitarian_report'])) {
            wp_enqueue_script('zd-humanitarian-admin', ZD_HUMANITARIAN_URL . 'assets/js/admin.js', ['jquery'], ZD_HUMANITARIAN_VERSION);
            wp_enqueue_style('zd-humanitarian-admin', ZD_HUMANITARIAN_URL . 'assets/css/admin.css', [], ZD_HUMANITARIAN_VERSION);
        }
    }

    /**
     * Ajoute les métaboxes
     */
    public function add_meta_boxes() {
        // Métaboxes pour les projets
        add_meta_box(
            'humanitarian_project_meta',
            'Détails du Projet',
            [$this, 'render_project_meta_box'],
            'humanitarian_project',
            'normal',
            'high'
        );

        add_meta_box(
            'humanitarian_project_location',
            'Localisation & Impact',
            [$this, 'render_project_location_box'],
            'humanitarian_project',
            'normal',
            'high'
        );

        add_meta_box(
            'humanitarian_project_gallery',
            'Galerie de photos',
            [$this, 'render_project_gallery_box'],
            'humanitarian_project',
            'normal',
            'default'
        );

        // Métaboxes pour les rapports
        add_meta_box(
            'humanitarian_report_meta',
            'Détails du Rapport',
            [$this, 'render_report_meta_box'],
            'humanitarian_report',
            'normal',
            'high'
        );
    }

    /**
     * Rendu : Métadonnées projets (statut, bénéficiaires, budget, durée, équipe)
     */
    public function render_project_meta_box($post) {
        wp_nonce_field('zd_humanitarian_nonce', 'zd_humanitarian_nonce');
        
        $status = get_post_meta($post->ID, '_humanitarian_project_status', true);
        $beneficiaries = get_post_meta($post->ID, '_humanitarian_project_beneficiaries', true);
        $budget = get_post_meta($post->ID, '_humanitarian_project_budget', true);
        $currency = get_post_meta($post->ID, '_humanitarian_project_currency', true) ?: 'USD';
        $start_date = get_post_meta($post->ID, '_humanitarian_project_start_date', true);
        $end_date = get_post_meta($post->ID, '_humanitarian_project_end_date', true);
        $team = get_post_meta($post->ID, '_humanitarian_project_team', true);
        $impact_percentage = get_post_meta($post->ID, '_humanitarian_project_impact_percentage', true) ?: 0;
        
        echo '<div class="zd-humanitarian-meta">';
        
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_status">Statut du projet:</label>';
        echo '<select id="humanitarian_project_status" name="humanitarian_project_status">';
        echo '<option value="">-- Sélectionner --</option>';
        echo '<option value="planned" ' . selected($status, 'planned') . '>Planifié</option>';
        echo '<option value="ongoing" ' . selected($status, 'ongoing') . '>En cours</option>';
        echo '<option value="completed" ' . selected($status, 'completed') . '>Terminé</option>';
        echo '</select>';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_beneficiaries">Nombre de bénéficiaires:</label>';
        echo '<input type="number" id="humanitarian_project_beneficiaries" name="humanitarian_project_beneficiaries" value="' . esc_attr($beneficiaries) . '" placeholder="Ex: 3000" />';
        echo '</div>';

        echo '<div class="meta-row-flex">';
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_budget">Budget:</label>';
        echo '<input type="number" id="humanitarian_project_budget" name="humanitarian_project_budget" value="' . esc_attr($budget) . '" placeholder="Ex: 50000" step="0.01" />';
        echo '</div>';
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_currency">Devise:</label>';
        echo '<select id="humanitarian_project_currency" name="humanitarian_project_currency">';
        echo '<option value="USD" ' . selected($currency, 'USD') . '>USD</option>';
        echo '<option value="EUR" ' . selected($currency, 'EUR') . '>EUR</option>';
        echo '<option value="CDF" ' . selected($currency, 'CDF') . '>CDF (franc congolais)</option>';
        echo '<option value="XOF" ' . selected($currency, 'XOF') . '>XOF (franc CFA)</option>';
        echo '</select>';
        echo '</div>';
        echo '</div>';

        echo '<div class="meta-row-flex">';
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_start_date">Date de début:</label>';
        echo '<input type="date" id="humanitarian_project_start_date" name="humanitarian_project_start_date" value="' . esc_attr($start_date) . '" />';
        echo '</div>';
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_end_date">Date de fin (estimée):</label>';
        echo '<input type="date" id="humanitarian_project_end_date" name="humanitarian_project_end_date" value="' . esc_attr($end_date) . '" />';
        echo '</div>';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_impact_percentage">Progression (%):</label>';
        echo '<input type="number" id="humanitarian_project_impact_percentage" name="humanitarian_project_impact_percentage" value="' . esc_attr($impact_percentage) . '" min="0" max="100" />';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_team">Équipe responsable:</label>';
        echo '<textarea id="humanitarian_project_team" name="humanitarian_project_team" rows="3" placeholder="Noms, titres, contacts de l\'équipe projet">' . esc_textarea($team) . '</textarea>';
        echo '</div>';

        echo '</div>';
    }

    /**
     * Rendu : Localisation & GPS
     */
    public function render_project_location_box($post) {
        $latitude = get_post_meta($post->ID, '_humanitarian_project_latitude', true);
        $longitude = get_post_meta($post->ID, '_humanitarian_project_longitude', true);
        $description = get_post_meta($post->ID, '_humanitarian_project_location_description', true);
        
        echo '<div class="zd-humanitarian-meta">';

        echo '<p style="color: #666; margin-bottom: 15px;"><em>Localisation GPS pour la carte interactive. Laissez vide pour masquer de la carte.</em></p>';

        echo '<div class="meta-row-flex">';
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_latitude">Latitude:</label>';
        echo '<input type="text" id="humanitarian_project_latitude" name="humanitarian_project_latitude" value="' . esc_attr($latitude) . '" placeholder="Ex: -4.3371" />';
        echo '</div>';
        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_longitude">Longitude:</label>';
        echo '<input type="text" id="humanitarian_project_longitude" name="humanitarian_project_longitude" value="' . esc_attr($longitude) . '" placeholder="Ex: 15.3136" />';
        echo '</div>';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_project_location_description">Description de la localisation:</label>';
        echo '<input type="text" id="humanitarian_project_location_description" name="humanitarian_project_location_description" value="' . esc_attr($description) . '" placeholder="Ex: Province de Kasai, RDC" />';
        echo '</div>';

        echo '</div>';
    }

    /**
     * Rendu : Galerie de photos
     */
    public function render_project_gallery_box($post) {
        $gallery = get_post_meta($post->ID, '_humanitarian_project_gallery', true);
        
        wp_enqueue_media();
        
        echo '<div class="zd-humanitarian-gallery">';
        echo '<button type="button" class="button" id="zd_humanitarian_gallery_btn">Ajouter des photos</button>';
        echo '<div id="zd_humanitarian_gallery_preview" style="margin-top: 15px; display: flex; flex-wrap: wrap; gap: 10px;">';
        
        if ($gallery) {
            $gallery_ids = explode(',', $gallery);
            foreach ($gallery_ids as $id) {
                if ($id) {
                    $thumb = wp_get_attachment_thumb_url($id);
                    echo '<div style="position: relative; width: 100px; height: 100px;"><img src="' . esc_url($thumb) . '" style="max-width: 100%; height: auto;" /><span class="remove-gallery-item dashicons dashicons-trash" data-id="' . esc_attr($id) . '" style="cursor: pointer; position: absolute; top: 0; right: 0; background: #f00; color: #fff; border-radius: 2px;"></span></div>';
                }
            }
        }
        
        echo '</div>';
        echo '<input type="hidden" id="zd_humanitarian_gallery" name="humanitarian_project_gallery" value="' . esc_attr($gallery) . '" />';
        echo '</div>';
    }

    /**
     * Rendu : Métadonnées rapports (date, résumé, PDF, année)
     */
    public function render_report_meta_box($post) {
        wp_nonce_field('zd_humanitarian_nonce', 'zd_humanitarian_nonce');
        
        $report_date = get_post_meta($post->ID, '_humanitarian_report_date', true);
        $report_year = get_post_meta($post->ID, '_humanitarian_report_year', true);
        $report_summary = get_post_meta($post->ID, '_humanitarian_report_summary', true);
        $report_pdf_url = get_post_meta($post->ID, '_humanitarian_report_pdf_url', true);
        
        echo '<div class="zd-humanitarian-meta">';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_report_date">Date du rapport:</label>';
        echo '<input type="date" id="humanitarian_report_date" name="humanitarian_report_date" value="' . esc_attr($report_date) . '" />';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_report_year">Année du rapport:</label>';
        echo '<input type="number" id="humanitarian_report_year" name="humanitarian_report_year" value="' . esc_attr($report_year) . '" min="2000" placeholder="' . current_time('Y') . '" />';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_report_summary">Résumé court (100-200 caractères):</label>';
        echo '<textarea id="humanitarian_report_summary" name="humanitarian_report_summary" rows="3" placeholder="Résumé du rapport d\'impact">' . esc_textarea($report_summary) . '</textarea>';
        echo '</div>';

        echo '<div class="meta-row">';
        echo '<label for="humanitarian_report_pdf_url">URL du PDF (téléchargeable):</label>';
        echo '<input type="url" id="humanitarian_report_pdf_url" name="humanitarian_report_pdf_url" value="' . esc_attr($report_pdf_url) . '" placeholder="https://example.com/rapport.pdf" />';
        echo '<p style="font-size: 12px; color: #666; margin-top: 5px;"><em>Lien direct vers le fichier PDF pour téléchargement.</em></p>';
        echo '</div>';

        echo '</div>';
    }

    /**
     * Sauvegarde les métadonnées des projets
     */
    public function save_project_meta($post_id) {
        if (!isset($_POST['zd_humanitarian_nonce']) || !wp_verify_nonce($_POST['zd_humanitarian_nonce'], 'zd_humanitarian_nonce')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Sauvegarde les métadonnées simples
        $fields = [
            '_humanitarian_project_status',
            '_humanitarian_project_beneficiaries',
            '_humanitarian_project_budget',
            '_humanitarian_project_currency',
            '_humanitarian_project_start_date',
            '_humanitarian_project_end_date',
            '_humanitarian_project_team',
            '_humanitarian_project_impact_percentage',
            '_humanitarian_project_latitude',
            '_humanitarian_project_longitude',
            '_humanitarian_project_location_description',
            '_humanitarian_project_gallery',
        ];

        foreach ($fields as $field) {
            $key = str_replace('_humanitarian_project_', '', $field);
            $value = isset($_POST['humanitarian_project_' . $key]) ? sanitize_text_field($_POST['humanitarian_project_' . $key]) : '';
            
            if ($value) {
                update_post_meta($post_id, $field, $value);
            } else {
                delete_post_meta($post_id, $field);
            }
        }
    }

    /**
     * Sauvegarde les métadonnées des rapports
     */
    public function save_report_meta($post_id) {
        if (!isset($_POST['zd_humanitarian_nonce']) || !wp_verify_nonce($_POST['zd_humanitarian_nonce'], 'zd_humanitarian_nonce')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $fields = [
            '_humanitarian_report_date',
            '_humanitarian_report_year',
            '_humanitarian_report_summary',
            '_humanitarian_report_pdf_url',
        ];

        foreach ($fields as $field) {
            $key = str_replace('_humanitarian_report_', '', $field);
            $value = isset($_POST['humanitarian_report_' . $key]) ? sanitize_text_field($_POST['humanitarian_report_' . $key]) : '';
            
            if ($value) {
                update_post_meta($post_id, $field, $value);
            } else {
                delete_post_meta($post_id, $field);
            }
        }
    }
}
