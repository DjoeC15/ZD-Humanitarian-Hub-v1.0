<?php
/**
 * Widget Elementor : Liste des Projets avec filtrage avancé et customisation 100%
 */

if (!defined('ABSPATH')) exit;

class ZD_Projects_List_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'zd_projects_list';
    }

    public function get_title() {
        return 'ZD Projets — Liste';
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return ['zd-podcast'];
    }

    public function get_keywords() {
        return ['projets', 'humanitaire', 'liste', 'grid'];
    }

    protected function register_controls() {
        $this->start_controls_section('content_section', [
            'label' => 'Contenu',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        // Nombre de projets
        $this->add_control('posts_per_page', [
            'label' => 'Nombre de projets à afficher',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
            'min' => 1,
            'max' => 50,
        ]);

        // Colonnes
        $this->add_control('columns', [
            'label' => 'Nombre de colonnes',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 3,
            'options' => [
                '1' => '1 colonne',
                '2' => '2 colonnes',
                '3' => '3 colonnes',
                '4' => '4 colonnes',
            ],
        ]);

        // Ordre de tri
        $this->add_control('order_by', [
            'label' => 'Trier par',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date' => 'Date de publication (récente)',
                'title' => 'Titre (A-Z)',
                'rand' => 'Aléatoire',
            ],
        ]);

        $this->end_controls_section();

        // Filtres
        $this->start_controls_section('filters_section', [
            'label' => 'Filtres',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        // Filtre statut
        $this->add_control('filter_status', [
            'label' => 'Filtrer par statut',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '',
            'options' => [
                '' => 'Tous les statuts',
                'planned' => 'Planifié',
                'ongoing' => 'En cours',
                'completed' => 'Terminé',
            ],
        ]);

        // Filtre catégorie
        $categories = get_terms(['taxonomy' => 'project_category', 'hide_empty' => false]);
        $cat_options = ['0' => 'Toutes les catégories'];
        foreach ($categories as $cat) {
            $cat_options[$cat->term_id] = $cat->name;
        }

        $this->add_control('filter_category', [
            'label' => 'Filtrer par catégorie',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '0',
            'options' => $cat_options,
        ]);

        // Filtre région
        $regions = get_terms(['taxonomy' => 'project_region', 'hide_empty' => false]);
        $region_options = ['0' => 'Toutes les régions'];
        foreach ($regions as $region) {
            $region_options[$region->term_id] = $region->name;
        }

        $this->add_control('filter_region', [
            'label' => 'Filtrer par région',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '0',
            'options' => $region_options,
        ]);

        // Filtre localité
        $localities = get_terms(['taxonomy' => 'project_locality', 'hide_empty' => false]);
        $locality_options = ['0' => 'Toutes les localités'];
        foreach ($localities as $locality) {
            $locality_options[$locality->term_id] = $locality->name;
        }

        $this->add_control('filter_locality', [
            'label' => 'Filtrer par localité/village',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '0',
            'options' => $locality_options,
        ]);

        $this->end_controls_section();

        // Style des cartes
        $this->start_controls_section('card_style_section', [
            'label' => 'Style des cartes',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        // Couleur de fond
        $this->add_control('card_bg_color', [
            'label' => 'Couleur de fond de la carte',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#FFFFFF',
            'selectors' => [
                '{{WRAPPER}} .zd-project-card' => 'background-color: {{VALUE}}',
            ],
        ]);

        // Bordure
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'label' => 'Bordure de la carte',
            'selector' => '{{WRAPPER}} .zd-project-card',
        ]);

        // Shadow
        $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow',
            'label' => 'Ombre de la carte',
            'selector' => '{{WRAPPER}} .zd-project-card',
        ]);

        // Espacement interne
        $this->add_responsive_control('card_padding', [
            'label' => 'Espacement interne',
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'default' => [
                'top' => 20,
                'right' => 20,
                'bottom' => 20,
                'left' => 20,
                'unit' => 'px',
            ],
            'selectors' => [
                '{{WRAPPER}} .zd-project-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();

        // Style du titre
        $this->start_controls_section('title_style_section', [
            'label' => 'Style du titre',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'label' => 'Typographie du titre',
            'selector' => '{{WRAPPER}} .zd-project-title',
        ]);

        $this->add_control('title_color', [
            'label' => 'Couleur du titre',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#000000',
            'selectors' => [
                '{{WRAPPER}} .zd-project-title' => 'color: {{VALUE}}',
            ],
        ]);

        $this->end_controls_section();

        // Style bouton CTA
        $this->start_controls_section('button_style_section', [
            'label' => 'Style du bouton CTA',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'button_typography',
            'label' => 'Typographie du bouton',
            'selector' => '{{WRAPPER}} .zd-project-btn',
        ]);

        $this->add_control('button_bg_color', [
            'label' => 'Couleur de fond du bouton',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#0073AA',
            'selectors' => [
                '{{WRAPPER}} .zd-project-btn' => 'background-color: {{VALUE}}',
            ],
        ]);

        $this->add_control('button_text_color', [
            'label' => 'Couleur du texte du bouton',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#FFFFFF',
            'selectors' => [
                '{{WRAPPER}} .zd-project-btn' => 'color: {{VALUE}}',
            ],
        ]);

        $this->add_responsive_control('button_padding', [
            'label' => 'Espacement du bouton',
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => [
                '{{WRAPPER}} .zd-project-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Build query arguments
        $args = [
            'post_type' => 'humanitarian_project',
            'posts_per_page' => (int) $settings['posts_per_page'],
            'orderby' => $settings['order_by'] ?: 'date',
            'order' => 'DESC',
            'paged' => 1,
        ];

        // Add tax query if filters are set
        $tax_query = [];

        if ($settings['filter_status']) {
            $args['meta_key'] = '_humanitarian_project_status';
            $args['meta_value'] = $settings['filter_status'];
        }

        if ($settings['filter_category'] !== '0') {
            $tax_query[] = [
                'taxonomy' => 'project_category',
                'terms' => (int) $settings['filter_category'],
            ];
        }

        if ($settings['filter_region'] !== '0') {
            $tax_query[] = [
                'taxonomy' => 'project_region',
                'terms' => (int) $settings['filter_region'],
            ];
        }

        if ($settings['filter_locality'] !== '0') {
            $tax_query[] = [
                'taxonomy' => 'project_locality',
                'terms' => (int) $settings['filter_locality'],
            ];
        }

        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query($args);

        ?>
        <div class="zd-projects-list" data-columns="<?php echo esc_attr($settings['columns']); ?>">
            <?php
            if ($query->have_posts()) {
                echo '<div class="zd-projects-grid" style="display: grid; grid-template-columns: repeat(' . esc_attr($settings['columns']) . ', 1fr); gap: 30px;">';
                
                while ($query->have_posts()) {
                    $query->the_post();
                    $this->render_project_card();
                }
                
                echo '</div>';
            } else {
                echo '<p style="text-align: center; color: #999;">Aucun projet trouvé.</p>';
            }

            wp_reset_postdata();
            ?>
        </div>
        <?php
    }

    private function render_project_card() {
        global $post;
        
        $status = get_post_meta($post->ID, '_humanitarian_project_status', true);
        $beneficiaries = get_post_meta($post->ID, '_humanitarian_project_beneficiaries', true);
        $impact_percentage = get_post_meta($post->ID, '_humanitarian_project_impact_percentage', true) ?: 0;
        $categories = get_the_terms($post->ID, 'project_category');
        $regions = get_the_terms($post->ID, 'project_region');
        $image_url = get_the_post_thumbnail_url($post->ID, 'large') ?: 'https://via.placeholder.com/400x300?text=' . urlencode(get_the_title());
        
        $status_labels = [
            'planned' => 'Planifié',
            'ongoing' => 'En cours',
            'completed' => 'Terminé',
        ];
        $status_label = $status_labels[$status] ?? 'Statut inconnu';
        
        ?>
        <div class="zd-project-card">
            <div class="zd-project-image" style="background-image: url('<?php echo esc_url($image_url); ?>'); background-size: cover; background-position: center; width: 100%; height: 200px; border-radius: 4px; margin-bottom: 15px; position: relative;">
                <div class="zd-project-status" style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 5px 10px; border-radius: 3px; font-size: 12px;">
                    <?php echo esc_html($status_label); ?>
                </div>
            </div>

            <h3 class="zd-project-title" style="margin: 10px 0;">
                <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;">
                    <?php the_title(); ?>
                </a>
            </h3>

            <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                <div class="zd-project-categories" style="margin-bottom: 10px; display: flex; gap: 5px; flex-wrap: wrap;">
                    <?php foreach ($categories as $cat) : ?>
                        <span style="background: #E8F4F8; color: #0073AA; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                            <?php echo esc_html($cat->name); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($regions) && !is_wp_error($regions)) : ?>
                <div class="zd-project-regions" style="margin-bottom: 10px; color: #666; font-size: 13px;">
                    <strong>Région:</strong> <?php echo esc_html($regions[0]->name); ?>
                </div>
            <?php endif; ?>

            <p class="zd-project-excerpt" style="color: #666; font-size: 14px; line-height: 1.5; margin-bottom: 10px;">
                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
            </p>

            <?php if ($beneficiaries) : ?>
                <div class="zd-project-beneficiaries" style="margin-bottom: 10px; color: #0073AA; font-weight: bold;">
                    👥 <?php echo number_format((int) $beneficiaries); ?> bénéficiaires
                </div>
            <?php endif; ?>

            <?php if ($impact_percentage) : ?>
                <div class="zd-project-progress" style="margin-bottom: 15px;">
                    <div style="background: #f0f0f0; border-radius: 3px; height: 8px; overflow: hidden;">
                        <div style="background: #0073AA; width: <?php echo esc_attr($impact_percentage); ?>%; height: 100%;"></div>
                    </div>
                    <small style="color: #999;"><?php echo esc_html($impact_percentage); ?>% de progression</small>
                </div>
            <?php endif; ?>

            <a href="<?php the_permalink(); ?>" class="zd-project-btn" style="display: inline-block; text-decoration: none; border-radius: 3px; cursor: pointer; transition: opacity 0.3s;">
                En savoir plus →
            </a>
        </div>
        <?php
    }
}
