<?php
/**
 * Classe pour créer les termes par défaut (catégories, régions, localités)
 */

if (!defined('ABSPATH')) exit;

class ZD_Humanitarian_Default_Terms {

    public function create_default_terms() {
        $this->create_project_categories();
        $this->create_rdc_regions();
        $this->create_report_categories();
    }

    /**
     * Crée les catégories de projets par défaut
     */
    private function create_project_categories() {
        $categories = [
            [
                'name' => 'Eau et Assainissement',
                'description' => 'Projets d\'accès à l\'eau potable et amélioration de l\'assainissement',
            ],
            [
                'name' => 'Éducation',
                'description' => 'Construction d\'écoles, formation des enseignants, fournitures pédagogiques',
            ],
            [
                'name' => 'Santé',
                'description' => 'Centres de santé, formation du personnel médical, prévention des maladies',
            ],
            [
                'name' => 'Agriculture',
                'description' => 'Promotion de l\'agriculture durable, formation agricole, accès aux intrants',
            ],
            [
                'name' => 'Protection sociale',
                'description' => 'Aide humanitaire, nutrition, protection des populations vulnérables',
            ],
            [
                'name' => 'Développement économique',
                'description' => 'Microcrédit, création d\'emplois, entrepreneuriat local',
            ],
        ];

        foreach ($categories as $cat) {
            if (!term_exists($cat['name'], 'project_category')) {
                wp_insert_term(
                    $cat['name'],
                    'project_category',
                    [
                        'description' => $cat['description'],
                    ]
                );
            }
        }
    }

    /**
     * Crée les régions/provinces de RDC par défaut (surtout Est)
     */
    private function create_rdc_regions() {
        $regions = [
            // Provinces de l'Est (prioritaires)
            'Kasai',
            'Kasai Central',
            'Kasai Oriental',
            'Katanga',
            'Nord-Kivu',
            'Sud-Kivu',
            'Ituri',
            'Maniema',
            'Tshopo',
            // Autres régions
            'Kinshasa',
            'Kongo Central',
            'Équateur',
            'Sud-Ubangi',
            'Nord-Ubangi',
            'Lomami',
            'Kasai',
        ];

        $regions = array_unique($regions); // Supprime les doublons

        foreach ($regions as $region) {
            if (!term_exists($region, 'project_region')) {
                wp_insert_term(
                    $region,
                    'project_region',
                    [
                        'description' => 'Région/Province : ' . $region . ', RDC',
                    ]
                );
            }
        }
    }

    /**
     * Crée les catégories de rapports par défaut
     */
    private function create_report_categories() {
        $categories = [
            [
                'name' => 'Rapport annuel',
                'description' => 'Rapport d\'activités et réalisations annuelles',
            ],
            [
                'name' => 'Évaluation de projet',
                'description' => 'Évaluation détaillée d\'un projet spécifique',
            ],
            [
                'name' => 'Rapport financier',
                'description' => 'Rapport de transparence financière et utilisation des fonds',
            ],
            [
                'name' => 'Étude d\'impact',
                'description' => 'Évaluation de l\'impact des projets sur le terrain',
            ],
        ];

        foreach ($categories as $cat) {
            if (!term_exists($cat['name'], 'report_category')) {
                wp_insert_term(
                    $cat['name'],
                    'report_category',
                    [
                        'description' => $cat['description'],
                    ]
                );
            }
        }
    }
}
