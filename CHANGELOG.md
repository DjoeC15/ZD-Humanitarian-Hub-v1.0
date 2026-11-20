# Changelog

## 2.0.0 — 2026-11-20

Refonte complète. Les données v1 restent lisibles telles quelles (mêmes types de contenu, mêmes clés méta) ; seule la galerie est convertie au premier chargement.

### Ajouté
- **Elementor facultatif** : le plugin s'active seul. Affichage par **blocs Gutenberg dynamiques** (`zd/projects`, `zd/project-facts`, `zd/reports`, `zd/partners`, `zd/team`, `zd/map`), shortcodes équivalents (`[zd_projects]`…) et widgets Elementor quand Elementor est actif.
- **Gabarits surchargeables** : fiche et archive des projets et des rapports, page de domaine. Le thème peut les remplacer dans `zd-hub/` (ou par la hiérarchie standard `single-humanitarian_project.php`…), ainsi que chaque fragment (`zd-hub/parts/project-card.php`…).
- Taxonomie **`zd_domain`** (domaines d'intervention) sur les projets, les rapports et les articles, avec méta de terme : ordre, chapeau, image, liste « Ce que nous faisons ».
- Type de contenu **`zd_partner`** : type de partenaire, site web, projets liés, **accord de publication du logo** (sans accord, le logo n'est pas affiché).
- Type de contenu **`zd_team_member`** et taxonomie **`zd_team_unit`** (pôles) : fonction, e-mail, téléphone, ordre, **consentement de publication** (sans consentement, la fiche n'est pas publiée).
- Projet : code, volet porté par l'organisation, bailleurs et chef de file (relations vers `zd_partner`), partenaires locaux, zones de santé, **source des chiffres**, **date de l'avancement**. Bénéficiaires et budget ne s'affichent qu'avec leur source, l'avancement seulement s'il est daté.
- Rapport : fichier depuis la médiathèque (taille calculée), langues disponibles, projet lié.
- Filtres côté client sans rechargement, accessibles au clavier (`aria-pressed`, nombre de résultats annoncé), invisibles sans JavaScript.
- **Traductions** : textes source en anglais, traductions **français** et **allemand** complètes (PHP et scripts de l'éditeur), `.pot` fourni. Outil `tools/i18n.php` (extraction, compilation `.mo` et JSON sans dépendance).
- **Compatibilité Polylang** : types de contenu et taxonomies traduisibles, méta numériques et relations synchronisées entre traductions (les relations pointent vers la traduction du partenaire quand elle existe).
- Colonnes d'administration : statut et code des projets, consentement des membres. Avertissements à l'enregistrement quand une source ou une date d'avancement manque.

### Modifié
- Méta déclarées avec `register_post_meta` (types, `show_in_rest`, nettoyage par champ : entiers, nombres, URL, e-mails, dates, listes d'identifiants).
- Une valeur « 0 » n'est plus effacée à l'enregistrement (un avancement à 0 % est conservé).
- Assets chargés seulement quand la page en a besoin. **Leaflet 1.9.4 est inclus dans le plugin** (plus de CDN) et ne se télécharge que lorsque la carte apparaît à l'écran.
- Feuille de style neutre fondée sur des variables `--zd-*` (aucune couleur de marque, aucune ombre, rayon 4 px) ; un thème peut la remplacer (`zd_hub_load_default_styles`).
- Statuts affichés par texte et forme, jamais par la couleur seule.
- Régions par défaut : les 26 provinces de la RDC (découpage de 2015). Plus de catégories de projets génériques à l'installation (`zd_hub_default_project_categories` pour en ajouter).
- Widgets Elementor réécrits autour des mêmes fonctions d'affichage ; noms v1 conservés (`zd_projects_list`, `zd_reports_grid`, `zd_projects_map`) ; deux nouveaux widgets (partenaires, équipe) ; couleurs passées en variables CSS.

### Corrigé
- `Requires Plugins: elementor` empêchait l'activation sans Elementor.
- Catégorie Elementor héritée d'un autre plugin (`zd-podcast`, « Zoom Est — Podcasts »).
- Popup de la carte construite en HTML non échappé (risque XSS) ; emoji et couleurs codées en dur retirés.
- `projects-map.js` vide chargé sur toutes les pages, avec un `console.log` en production.
- Galerie d'administration appelant une action AJAX inexistante.
- Coordonnées, URL et nombres nettoyés comme du texte.
- Liens du dépôt et adresse de contact erronés dans `composer.json`.

### Migration depuis la 1.0
Automatique au premier chargement (option `zd_hub_db_version`) : conversion de la galerie en liste d'identifiants, création des pôles par défaut, régénération des permaliens. Peut être relancée sans risque (`ZD_Hub_Install::migrate()`).
