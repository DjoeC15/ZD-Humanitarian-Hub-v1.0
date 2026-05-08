# ZD Humanitarian Hub

> Gestion et affichage des projets humanitaires et rapports d'impact pour ONG. CPT + widgets Elementor 100% customisables.

![Version](https://img.shields.io/badge/version-1.0-E67E22)
![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue)
![Elementor](https://img.shields.io/badge/Elementor-3.0%2B-2E7D32)
![License](https://img.shields.io/badge/license-GPL--2.0-green)

---

## 📖 Table des matières

- [Présentation](#-présentation)
- [Prérequis](#-prérequis)
- [Installation](#-installation)
- [Utilisation](#-utilisation)
- [Taxonomies par défaut](#-taxonomies-par-défaut)
- [Métadonnées des projets](#-métadonnées-des-projets)
- [Métadonnées des rapports](#-métadonnées-des-rapports)
- [Widgets Elementor](#-widgets-elementor)
- [Structure du plugin](#-structure-du-plugin)
- [Pour les développeurs](#-pour-les-développeurs)
- [FAQ](#-faq)
- [Licence & crédits](#-licence--crédits)

---

## 🎯 Présentation

**ZD Humanitarian Hub** est un plugin WordPress sur mesure développé pour les ONG gestion de projets humanitaires. Il permet de :

- ✅ **Créer et publier des projets humanitaires** avec interface admin simplifiée
- ✅ **Localiser les projets sur une carte interactive** avec Leaflet (OpenStreetMap)
- ✅ **Gérer les rapports d'impact** indépendants (annuels, globaux, sectoriels)
- ✅ **Afficher les projets dans des grilles customisables** via 3 widgets Elementor
- ✅ **Filtrer par catégorie, région, localité, statut** sur tous les widgets
- ✅ **100% customizable** — couleurs, typo, espacement via Elementor
- ✅ **Métadonnées avancées** — budget, bénéficiaires, durée, équipe, galerie photos, GPS

---

## ✅ Prérequis

| Logiciel | Version minimale |
|----------|------------------|
| WordPress | 6.0+ |
| PHP | 7.4+ |
| Elementor (Free ou Pro) | 3.0+ (pour les widgets) |

> **Note** : les CPT et l'interface admin fonctionnent **sans Elementor**. Vous pouvez aussi accéder aux projets/rapports via l'URL `/projets/nom-projet/` et `/rapports/nom-rapport/`. Elementor n'est requis que pour les widgets de liste/grille/carte.

---

## 🚀 Installation

### Méthode 1 : Upload du ZIP (recommandée)

1. Téléchargez `zd-humanitarian-hub.zip`
2. **Extensions → Ajouter → Téléverser une extension**
3. Sélectionnez le ZIP, cliquez sur **Installer maintenant**
4. Cliquez sur **Activer l'extension**

À l'activation, les **catégories, régions et termes par défaut** sont créés automatiquement.

### Méthode 2 : Installation manuelle

1. Décompressez le ZIP
2. Copiez `zd-humanitarian-hub/` dans `wp-content/plugins/`
3. Activez l'extension dans l'admin WordPress

### Méthode 3 : Depuis Git

```bash
cd wp-content/plugins/
git clone https://github.com/JIDTechnology/zd-humanitarian-hub.git
```

---

## 📝 Utilisation

### Créer un projet humanitaire

1. Allez dans **Projets** (menu principal)
2. Cliquez sur **Ajouter un projet**
3. Remplissez :
   - **Titre** — nom du projet
   - **Description** — contenu riche (éditeur WordPress)
   - **Image** — photo de couverture
4. Dans le bloc **Détails du Projet** :
   - Statut (Planifié / En cours / Terminé)
   - Nombre de bénéficiaires
   - Budget + devise
   - Durée (dates début/fin)
   - Progression (%)
   - Équipe responsable
5. Dans le bloc **Localisation & Impact** :
   - Latitude/Longitude (pour la carte interactive)
   - Description de localisation
6. Dans le bloc **Galerie de photos** :
   - Ajouter des photos du projet
7. Classez le projet dans **Catégories**, **Régions**, **Localités**
8. Publiez !

### Créer un rapport d'impact

1. Allez dans **Rapports**
2. Cliquez sur **Ajouter un rapport**
3. Remplissez :
   - **Titre** — ex: "Rapport d'activités 2023"
   - **Description** — contenu riche
4. Dans le bloc **Détails du Rapport** :
   - Date du rapport
   - Année (pour filtrage)
   - Résumé court
   - URL du PDF (lien téléchargeable)
5. Classez dans **Catégories de rapports**
6. Publiez !

---

## 🏛️ Taxonomies par défaut

### Catégories de projets
- Eau et Assainissement
- Éducation
- Santé
- Agriculture
- Protection sociale
- Développement économique

### Régions (RDC)
- **Est (prioritaire)** : Kasai, Kasai Central, Kasai Oriental, Katanga, Nord-Kivu, Sud-Kivu, Ituri, Maniema, Tshopo
- **Autres** : Kinshasa, Kongo Central, Équateur, Sud-Ubangi, Nord-Ubangi, Lomami

### Catégories de rapports
- Rapport annuel
- Évaluation de projet
- Rapport financier
- Étude d'impact

**Toutes les taxonomies sont librement éditables** depuis l'admin WordPress.

---

## 📊 Métadonnées des projets

| Champ | Type | Description |
|-------|------|-------------|
| Statut | Sélect | Planifié / En cours / Terminé |
| Bénéficiaires | Nombre | Nombre de personnes impactées |
| Budget | Nombre + Devise | Montant + USD/EUR/CDF/XOF |
| Durée | Dates | Date début + date fin estimée |
| Progression | % | Indicateur de progression (0-100%) |
| Équipe | Texte | Noms/titres/contacts responsables |
| Localisation GPS | Lat/Lng | Coordonnées pour la carte interactive |
| Galerie | Multi-images | Photos du projet |

---

## 📄 Métadonnées des rapports

| Champ | Type | Description |
|-------|------|-------------|
| Date du rapport | Date | Date de publication |
| Année | Année | Pour filtrage par année |
| Résumé | Texte | Court résumé (100-200 caractères) |
| PDF | URL | Lien direct du PDF pour téléchargement |

---

## 🎨 Widgets Elementor

### 1. **ZD Projets — Liste**

Affiche les projets en grille avec filtrage avancé.

**Contrôles Elementor** :
- Nombre de projets
- Colonnes (1-4)
- Tri (date, titre, aléatoire)
- Filtres : statut, catégorie, région, localité

**Customisation** :
- Couleurs, bordures, ombres, espacement de la carte
- Typographie du titre
- Style du bouton CTA

### 2. **ZD Rapports — Grille**

Affiche les rapports en grille avec téléchargement PDF.

**Contrôles Elementor** :
- Nombre de rapports
- Colonnes (1-4)
- Filtres : année, catégorie

**Customisation** :
- Couleurs, bordures, ombres
- Style du bouton PDF

### 3. **ZD Projets — Carte Interactive**

Affiche les projets sur une carte Leaflet (OpenStreetMap) avec épingles cliquables.

**Contrôles Elementor** :
- Hauteur de la carte (px)
- Zoom par défaut (1-18)
- Centre de la carte (lat/lng)
- Filtres : statut, catégorie, région

**Customisation** :
- Couleur des marqueurs
- Style du popup
- Zoom et positionnement libre

---

## 📁 Structure du plugin

```
zd-humanitarian-hub/
├── zd-humanitarian-hub.php              [fichier principal]
├── includes/
│   ├── class-zd-humanitarian-cpt.php         [CPT + taxonomies]
│   ├── class-zd-humanitarian-meta.php        [métadonnées custom]
│   └── class-zd-humanitarian-default-terms.php [termes par défaut]
├── widgets/
│   ├── class-zd-projects-list-widget.php     [Widget liste projets]
│   ├── class-zd-reports-grid-widget.php      [Widget grille rapports]
│   └── class-zd-projects-map-widget.php      [Widget carte interactive]
├── assets/
│   ├── css/
│   │   ├── widgets.css          [CSS widgets frontend]
│   │   └── admin.css            [CSS admin]
│   └── js/
│       ├── projects-map.js      [JS carte Leaflet]
│       └── admin.js             [JS admin]
└── README.md                    [cette documentation]
```

---

## 🛠 Pour les développeurs

### Récupérer les métadonnées en template

```php
// Métadonnées du projet
$status = get_post_meta($post_id, '_humanitarian_project_status', true);
$beneficiaries = get_post_meta($post_id, '_humanitarian_project_beneficiaries', true);
$budget = get_post_meta($post_id, '_humanitarian_project_budget', true);
$currency = get_post_meta($post_id, '_humanitarian_project_currency', true);
$latitude = get_post_meta($post_id, '_humanitarian_project_latitude', true);
$longitude = get_post_meta($post_id, '_humanitarian_project_longitude', true);
$impact_percentage = get_post_meta($post_id, '_humanitarian_project_impact_percentage', true);
```

```php
// Métadonnées du rapport
$report_date = get_post_meta($post_id, '_humanitarian_report_date', true);
$report_year = get_post_meta($post_id, '_humanitarian_report_year', true);
$report_summary = get_post_meta($post_id, '_humanitarian_report_summary', true);
$pdf_url = get_post_meta($post_id, '_humanitarian_report_pdf_url', true);
```

### Query personnalisée pour les projets

```php
$args = [
    'post_type' => 'humanitarian_project',
    'posts_per_page' => 10,
    'tax_query' => [
        [
            'taxonomy' => 'project_category',
            'field' => 'slug',
            'terms' => 'eau-et-assainissement'
        ],
        [
            'taxonomy' => 'project_region',
            'field' => 'slug',
            'terms' => 'nord-kivu'
        ]
    ],
    'meta_query' => [
        [
            'key' => '_humanitarian_project_status',
            'value' => 'ongoing',
            'compare' => '='
        ]
    ]
];

$query = new WP_Query($args);
```

---

## ❓ FAQ

**Q: Comment mettre à jour les catégories/régions?**
R: Les catégories et régions sont modifiables directement depuis l'admin WordPress (Projets → Catégories / Régions). Les changements s'appliquent automatiquement à tous les projets.

**Q: La carte ne s'affiche pas?**
R: Vérifiez que Leaflet est chargé (fichier JS CDN). Assurez-vous que les projets ont des coordonnées GPS (latitude/longitude) remplies.

**Q: Puis-je personnaliser les filtres des widgets?**
R: Oui! Tous les filtres sont customisables dans les contrôles Elementor de chaque widget.

**Q: Comment exporter les données des projets?**
R: Utilisez les outils standards WordPress (Export) ou des plugins comme WP All Export.

**Q: Puis-je avoir plusieurs cartes sur la même page?**
R: Oui, vous pouvez ajouter plusieurs widgets "Carte Interactive" avec des filtres différents.

---

## 🔗 Licence & crédits

**Licence** : GPL 2.0 (compatible WordPress)

**Auteur** : JID Technology

**Librairies utilisées** :
- Leaflet (https://leafletjs.com) — Carte interactive open-source
- OpenStreetMap — Fonds de carte

**Créé pour** : Zoom-Est & ONG humanitaires

---

## 📞 Support

Pour les bugs ou suggestions, contactez l'équipe JID Technology.

**Version actuelle** : 1.0
**Dernière mise à jour** : Mai 2026
