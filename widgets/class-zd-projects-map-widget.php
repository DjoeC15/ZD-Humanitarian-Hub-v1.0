<?php
/**
 * Widget Elementor : Carte Interactive des Projets avec Leaflet
 */

if (!defined('ABSPATH')) exit;

class ZD_Projects_Map_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'zd_projects_map';
    }

    public function get_title() {
        return 'ZD Projets — Carte Interactive';
    }

    public function get_icon() {
        return 'eicon-google-maps';
    }

    public function get_categories() {
        return ['zd-podcast'];
    }

    public function get_keywords() {
        return ['carte', 'map', 'projets', 'localisation', 'interactive'];
    }

    protected function register_controls() {
        $this->start_controls_section('map_section', [
            'label' => 'Carte',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        // Hauteur de la carte
        $this->add_responsive_control('map_height', [
            'label' => 'Hauteur de la carte (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 500,
            'min' => 200,
            'max' => 1000,
            'selectors' => [
                '{{WRAPPER}} .zd-projects-map-container' => 'height: {{VALUE}}px',
            ],
        ]);

        // Zoom par défaut
        $this->add_control('default_zoom', [
            'label' => 'Niveau de zoom par défaut',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 5,
            'min' => 1,
            'max' => 18,
        ]);

        // Centre de la carte (RDC)
        $this->add_control('map_center_lat', [
            'label' => 'Latitude centre (RDC)',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '-4.0383',
            'description' => 'Latitude du centre de la RDC',
        ]);

        $this->add_control('map_center_lng', [
            'label' => 'Longitude centre (RDC)',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '21.7587',
            'description' => 'Longitude du centre de la RDC',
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

        $this->end_controls_section();

        // Style
        $this->start_controls_section('style_section', [
            'label' => 'Style',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('marker_color', [
            'label' => 'Couleur des épingles (marqueurs)',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#FF6B6B',
        ]);

        $this->add_control('popup_bg_color', [
            'label' => 'Couleur de fond du popup',
            'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#FFFFFF',
            'selectors' => [
                '{{WRAPPER}} .zd-map-popup' => 'background-color: {{VALUE}}',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'popup_border',
            'label' => 'Bordure du popup',
            'selector' => '{{WRAPPER}} .zd-map-popup',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Query projets avec GPS
        $args = [
            'post_type' => 'humanitarian_project',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => '_humanitarian_project_latitude',
                    'compare' => 'EXISTS',
                ],
                [
                    'key' => '_humanitarian_project_longitude',
                    'compare' => 'EXISTS',
                ],
            ],
        ];

        // Apply filters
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

        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query($args);

        // Collect marker data
        $markers = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $lat = get_post_meta(get_the_ID(), '_humanitarian_project_latitude', true);
                $lng = get_post_meta(get_the_ID(), '_humanitarian_project_longitude', true);

                if ($lat && $lng) {
                    $status = get_post_meta(get_the_ID(), '_humanitarian_project_status', true);
                    $beneficiaries = get_post_meta(get_the_ID(), '_humanitarian_project_beneficiaries', true);
                    $categories = wp_get_post_terms(get_the_ID(), 'project_category');
                    
                    $cat_names = [];
                    foreach ($categories as $cat) {
                        $cat_names[] = $cat->name;
                    }

                    $markers[] = [
                        'lat' => (float) $lat,
                        'lng' => (float) $lng,
                        'title' => get_the_title(),
                        'url' => get_permalink(),
                        'status' => $status,
                        'beneficiaries' => $beneficiaries,
                        'categories' => implode(', ', $cat_names),
                        'excerpt' => wp_trim_words(get_the_excerpt(), 15),
                    ];
                }
            }
            wp_reset_postdata();
        }

        $map_id = 'zd-map-' . uniqid();

        ?>
        <div class="zd-projects-map-wrapper">
            <div id="<?php echo esc_attr($map_id); ?>" class="zd-projects-map-container" style="border-radius: 4px; overflow: hidden;"></div>
        </div>

        <script>
            (function() {
                const mapElement = document.getElementById('<?php echo esc_js($map_id); ?>');
                if (!mapElement || !window.L) return;

                const map = L.map(mapElement).setView([<?php echo esc_js($settings['map_center_lat']); ?>, <?php echo esc_js($settings['map_center_lng']); ?>], <?php echo esc_js($settings['default_zoom']); ?>);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19,
                }).addTo(map);

                const markerColor = '<?php echo esc_js($settings['marker_color']); ?>';
                const markers = <?php echo wp_json_encode($markers); ?>;

                markers.forEach(function(marker) {
                    const popupContent = `
                        <div class="zd-map-popup" style="min-width: 250px; padding: 0;">
                            <div style="padding: 12px;">
                                <h4 style="margin: 0 0 8px 0; font-size: 14px;"><a href="${marker.url}" style="color: #0073AA; text-decoration: none;">${marker.title}</a></h4>
                                ${marker.categories ? `<p style="margin: 5px 0; font-size: 12px; color: #666;"><strong>Catégories:</strong> ${marker.categories}</p>` : ''}
                                ${marker.beneficiaries ? `<p style="margin: 5px 0; font-size: 12px; color: #0073AA;"><strong>👥 ${marker.beneficiaries} bénéficiaires</strong></p>` : ''}
                                <p style="margin: 5px 0; font-size: 12px; color: #666;">${marker.excerpt}</p>
                                <a href="${marker.url}" style="color: #0073AA; font-size: 12px; text-decoration: none; font-weight: bold;">Voir le projet →</a>
                            </div>
                        </div>
                    `;

                    const icon = L.icon({
                        iconUrl: 'data:image/svg+xml;base64,' + btoa(`
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" fill="${markerColor}">
                                <path d="M12 0C6.48 0 2 4.48 2 10c0 7 10 14 10 14s10-7 10-14c0-5.52-4.48-10-10-10zm0 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/>
                            </svg>
                        `),
                        iconSize: [32, 32],
                        iconAnchor: [16, 32],
                        popupAnchor: [0, -32],
                    });

                    L.marker([marker.lat, marker.lng], { icon }).bindPopup(popupContent).addTo(map);
                });

                // Cluster markers if too many
                if (markers.length > 20) {
                    map.fitBounds(L.latLngBounds(markers.map(m => [m.lat, m.lng])), { padding: [50, 50] });
                }
            })();
        </script>
        <?php
    }
}
