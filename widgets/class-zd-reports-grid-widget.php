<?php
/**
 * Widget Elementor : Grille des Rapports avec filtrage et customisation 100%
 */

if (!defined('ABSPATH')) exit;

class ZD_Reports_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'zd_reports_grid';
    }

    public function get_title() {
        return 'ZD Rapports — Grille';
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return ['zd-podcast'];
    }

    public function get_keywords() {
        return ['rapports', 'impact', 'grille', 'grid'];
    }

    protected function register_controls() {
        $this->start_controls_section('content_section', [
            'label' => 'Contenu',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        // Nombre de rapports
        $this->add_control('posts_per_page', [
            'label' => 'Nombre de rapports à afficher',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 9,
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

        // Ordre
        $this->add_control('order_by', [
            'label' => 'Trier par',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date' => 'Date (récente)',
                'title' => 'Titre (A-Z)',
            ],
        ]);

        $this->end_controls_section();

        // Filtres
        $this->start_controls_section('filters_section', [
            'label' => 'Filtres',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        // Filtre année
        $this->add_control('filter_year', [
            'label' => 'Filtrer par année',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'description' => 'Laisser 0 pour afficher toutes les années',
            'min' => 0,
            'max' => 2100,
        ]);

        // Filtre catégorie
        $categories = get_terms(['taxonomy' => 'report_category', 'hide_empty' => false]);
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

        $this->end_controls_section();

        // Style des cartes
        $this->start_controls_section('card_style_section', [
            'label' => 'Style des cartes',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('card_bg_color', [
            'label' => 'Couleur de fond',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#FFFFFF',
            'selectors' => [
                '{{WRAPPER}} .zd-report-card' => 'background-color: {{VALUE}}',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'label' => 'Bordure',
            'selector' => '{{WRAPPER}} .zd-report-card',
        ]);

        $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow',
            'label' => 'Ombre',
            'selector' => '{{WRAPPER}} .zd-report-card',
        ]);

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
                '{{WRAPPER}} .zd-report-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();

        // Style bouton téléchargement
        $this->start_controls_section('button_style_section', [
            'label' => 'Style du bouton PDF',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('button_bg_color', [
            'label' => 'Couleur de fond',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#0073AA',
            'selectors' => [
                '{{WRAPPER}} .zd-report-download-btn' => 'background-color: {{VALUE}}',
            ],
        ]);

        $this->add_control('button_text_color', [
            'label' => 'Couleur du texte',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#FFFFFF',
            'selectors' => [
                '{{WRAPPER}} .zd-report-download-btn' => 'color: {{VALUE}}',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Build query
        $args = [
            'post_type' => 'humanitarian_report',
            'posts_per_page' => (int) $settings['posts_per_page'],
            'orderby' => $settings['order_by'] ?: 'date',
            'order' => 'DESC',
        ];

        $meta_query = [];

        if ((int) $settings['filter_year'] > 0) {
            $meta_query[] = [
                'key' => '_humanitarian_report_year',
                'value' => (int) $settings['filter_year'],
                'compare' => '=',
                'type' => 'NUMERIC',
            ];
        }

        if (!empty($meta_query)) {
            $args['meta_query'] = $meta_query;
        }

        $tax_query = [];
        if ($settings['filter_category'] !== '0') {
            $tax_query[] = [
                'taxonomy' => 'report_category',
                'terms' => (int) $settings['filter_category'],
            ];
        }

        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query($args);

        ?>
        <div class="zd-reports-grid-wrapper">
            <div class="zd-reports-grid" style="display: grid; grid-template-columns: repeat(<?php echo esc_attr($settings['columns']); ?>, 1fr); gap: 30px;">
                <?php
                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        $this->render_report_card();
                    }
                } else {
                    echo '<p style="grid-column: 1 / -1; text-align: center; color: #999;">Aucun rapport trouvé.</p>';
                }
                wp_reset_postdata();
                ?>
            </div>
        </div>
        <?php
    }

    private function render_report_card() {
        global $post;

        $report_date = get_post_meta($post->ID, '_humanitarian_report_date', true);
        $report_year = get_post_meta($post->ID, '_humanitarian_report_year', true);
        $report_summary = get_post_meta($post->ID, '_humanitarian_report_summary', true);
        $report_pdf_url = get_post_meta($post->ID, '_humanitarian_report_pdf_url', true);
        $categories = get_the_terms($post->ID, 'report_category');
        $image_url = get_the_post_thumbnail_url($post->ID, 'large') ?: 'https://via.placeholder.com/400x300?text=' . urlencode(get_the_title());

        // Format date
        $formatted_date = $report_date ? date('d/m/Y', strtotime($report_date)) : date('d/m/Y');

        ?>
        <div class="zd-report-card">
            <div class="zd-report-image" style="background-image: url('<?php echo esc_url($image_url); ?>'); background-size: cover; background-position: center; width: 100%; height: 180px; border-radius: 4px; margin-bottom: 15px;"></div>

            <div class="zd-report-year-badge" style="display: inline-block; background: #F5F5F5; color: #666; padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; margin-bottom: 10px;">
                <?php echo esc_html($report_year ?: date('Y')); ?>
            </div>

            <h3 class="zd-report-title" style="margin: 10px 0 10px 0; font-size: 16px;">
                <?php the_title(); ?>
            </h3>

            <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                <div class="zd-report-categories" style="margin-bottom: 10px; display: flex; gap: 5px; flex-wrap: wrap;">
                    <?php foreach ($categories as $cat) : ?>
                        <span style="background: #E8F4F8; color: #0073AA; padding: 3px 8px; border-radius: 3px; font-size: 11px;">
                            <?php echo esc_html($cat->name); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($report_summary) : ?>
                <p class="zd-report-summary" style="color: #666; font-size: 13px; line-height: 1.5; margin-bottom: 15px;">
                    <?php echo esc_html(wp_trim_words($report_summary, 20)); ?>
                </p>
            <?php endif; ?>

            <div class="zd-report-date" style="color: #999; font-size: 12px; margin-bottom: 15px;">
                📅 <?php echo esc_html($formatted_date); ?>
            </div>

            <?php if ($report_pdf_url) : ?>
                <a href="<?php echo esc_url($report_pdf_url); ?>" class="zd-report-download-btn" target="_blank" rel="noopener noreferrer" style="display: inline-block; padding: 10px 15px; text-decoration: none; border-radius: 3px; font-size: 14px; font-weight: 500; transition: opacity 0.3s;">
                    ⬇️ Télécharger PDF
                </a>
            <?php else : ?>
                <div style="color: #999; font-size: 12px; font-style: italic;">
                    Lire l'article complet
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
