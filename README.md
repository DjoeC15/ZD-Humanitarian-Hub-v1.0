# ZD Humanitarian Hub

Plugin WordPress de JID Technology pour les ONG : projets, rapports, partenaires, équipe et domaines d'intervention. Il porte **la structure et le balisage** ; **l'apparence reste dans le thème** de chaque organisation.

- Version 2.0.0 · WordPress 6.4+ · PHP 7.4+ · Licence GPL-2.0-or-later
- Elementor **facultatif** · compatible **Polylang** · traduit en **français** et **allemand** (textes source en anglais)

## Installation

1. Copier le dossier `zd-humanitarian-hub` dans `wp-content/plugins/` et activer le plugin.
2. Les menus **Projets**, **Rapports**, **Partenaires** et **Équipe** apparaissent dans l'administration.
3. Les permaliens sont régénérés automatiquement. Archives : `/projets/`, `/rapports/` ; domaines : `/domaines/<domaine>/`.

Aucune dépendance externe : Leaflet est inclus dans `assets/vendor/leaflet/`.

## Contenus

| Type | Identifiant | Points clés |
|---|---|---|
| Projet | `humanitarian_project` | statut, code, dates, bénéficiaires, budget, **source des chiffres**, avancement **daté**, bailleurs, chef de file, partenaires locaux, zones de santé, GPS, galerie |
| Rapport | `humanitarian_report` | date, année, résumé, fichier de la médiathèque ou URL, langues, projet lié |
| Partenaire | `zd_partner` | type, site web, projets liés, logo (image mise en avant) **affiché seulement avec l'accord du partenaire** |
| Membre de l'équipe | `zd_team_member` | fonction, e-mail, téléphone, ordre, pôle ; **fiche publiée seulement avec le consentement de la personne** |

Taxonomies : `zd_domain` (domaines : ordre, chapeau, image, « Ce que nous faisons »), `project_category`, `project_region`, `project_locality`, `report_category`, `zd_team_unit`.

Toutes les méta sont déclarées avec `register_post_meta` et visibles dans l'API REST. Clés : voir `includes/class-zd-hub-fields.php` (une seule définition par champ pour l'enregistrement, l'administration et le nettoyage).

### Règles d'affichage
- Bénéficiaires et budget : affichés **seulement si une source est renseignée** (ligne « lieu · année · source »).
- Avancement : affiché **seulement s'il est daté**.
- Statuts : texte + forme, jamais la couleur seule.
- Filtre pour assouplir les deux premières règles : `add_filter( 'zd_hub_require_sources', '__return_false' );`

## Affichage

### Blocs (éditeur de blocs) et shortcodes

| Bloc | Shortcode | Attributs |
|---|---|---|
| `zd/projects` | `[zd_projects]` | `number`, `status`, `domain`, `region`, `category`, `show_filters` |
| `zd/project-facts` | `[zd_project_facts]` | `post_id` (projet affiché par défaut) |
| `zd/reports` | `[zd_reports]` | `number`, `category`, `project`, `show_filters` |
| `zd/partners` | `[zd_partners]` | `type`, `show_filters` |
| `zd/team` | `[zd_team]` | `unit`, `show_filters` |
| `zd/map` | `[zd_map]` | `height`, `status`, `domain`, `zoom` |

Les filtres fonctionnent sans rechargement, au clavier, et restent masqués sans JavaScript (tout le contenu reste visible).

### Gabarits
Fiche et archive des projets et des rapports, page de domaine. Ordre de priorité :
1. le fichier standard du thème (`single-humanitarian_project.php`, `taxonomy-zd_domain.php`…) ;
2. la surcharge du thème dans `zd-hub/` (`zd-hub/single-project.php`, `zd-hub/archive-project.php`, `zd-hub/single-report.php`, `zd-hub/archive-report.php`, `zd-hub/taxonomy-domain.php`) ;
3. le fichier du plugin (`templates/`).

Chaque fragment est aussi surchargeable : `zd-hub/parts/project-card.php`, `project-facts.php`, `report-item.php`, `partner-card.php`, `team-card.php`, et `zd-hub/blocks/*.php`.

### Widgets Elementor
Si Elementor est actif : Projets, Rapports, Carte des projets (noms v1 conservés), Partenaires, Équipe, dans la catégorie « Humanitarian Hub ». Les réglages de couleur alimentent les variables CSS.

## Habillage par le thème

La feuille `assets/css/zd-hub.css` ne contient aucune couleur de marque. Le thème définit les variables :

```css
:root {
  --zd-text: #16181a;
  --zd-muted: #5b6168;
  --zd-accent: #1f5fb4;        /* liens, boutons */
  --zd-accent-hover: #1a4f96;
  --zd-bar: #357ed9;           /* barres d'avancement */
  --zd-map-marker: #357ed9;
  --zd-surface: #f4f3f0;
  --zd-border: #e6e4df;
  --zd-font-title: "IBM Plex Sans Condensed", sans-serif;
  --zd-font-mono: "IBM Plex Mono", monospace;
}
```

ou désactive complètement la feuille : `add_filter( 'zd_hub_load_default_styles', '__return_false' );`

Les styles et scripts ne sont chargés que sur les pages qui en ont besoin ; Leaflet n'est téléchargé que lorsque la carte apparaît à l'écran.

## Traductions

- Fichiers dans `languages/` : `zd-humanitarian-hub.pot`, `-fr_FR.po/.mo`, `-de_DE.po/.mo` et les JSON des scripts.
- Après modification des textes du code :

```bash
php tools/i18n.php pot      # extraire les chaînes
python tools/translations.py  # régénérer les .po FR/DE à partir du dictionnaire
php tools/i18n.php build    # compiler .mo et JSON
php tools/i18n.php check    # lister les chaînes non traduites
```

Les traductions allemandes doivent être relues par une personne germanophone avant la mise en ligne.

## Polylang

Types de contenu et taxonomies traduisibles d'office. Les méta numériques, dates, fichiers et relations sont copiés et synchronisés entre traductions ; les textes (volet, lieu, source, fonction…) restent propres à chaque langue. Les relations pointent vers la traduction du partenaire ou du projet quand elle existe.

## Filtres et actions

`zd_hub_fields`, `zd_hub_project_statuses`, `zd_hub_partner_types`, `zd_hub_currencies`, `zd_hub_rewrite_slugs`, `zd_hub_domain_object_types`, `zd_hub_projects_query`, `zd_hub_reports_query`, `zd_hub_partners_query`, `zd_hub_team_query`, `zd_hub_map_query`, `zd_hub_project_facts`, `zd_hub_require_sources`, `zd_hub_member_is_public`, `zd_hub_partner_logo_allowed`, `zd_hub_locate_template`, `zd_hub_load_default_styles`, `zd_hub_map_tiles`, `zd_hub_default_regions`, `zd_hub_default_report_categories`, `zd_hub_default_project_categories`, `zd_hub_default_team_units`, `zd_hub_migrated`.

Fonctions utiles dans un thème : `zd_hub_field()`, `zd_hub_project_facts()`, `zd_hub_status_badge()`, `zd_hub_report_file()`, `zd_hub_template_part()`.

## Mise à jour depuis la 1.0

Automatique au premier chargement : la galerie est convertie en liste d'identifiants, les pôles par défaut sont créés et les permaliens régénérés. Les clés méta v1 sont conservées. Voir `CHANGELOG.md`.

## Structure

```
zd-humanitarian-hub.php     chargement
includes/                   types de contenu, champs, méta, admin, rendu, blocs, assets, Polylang, installation, Elementor
templates/                  gabarits et fragments surchargeables
blocks/*/block.json         métadonnées des blocs
widgets/                    widgets Elementor (chargés seulement avec Elementor)
assets/                     CSS/JS du plugin, Leaflet 1.9.4 (vendor)
languages/                  .pot, FR, DE
tools/                      chaîne de traduction
```

## Licence

GPL-2.0-or-later. Leaflet : BSD-2-Clause (`assets/vendor/leaflet/LICENSE`).
