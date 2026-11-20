# -*- coding: utf-8 -*-
"""
Source of the French and German translations of ZD Humanitarian Hub.
Run:  python tools/translations.py   (writes languages/*.po from the .pot)
then: php tools/i18n.php build
German strings must be reviewed by a native speaker before production.
"""
import os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
LANGS = os.path.join(ROOT, "languages")

# msgid -> (fr, de). Plurals: msgid -> ((fr_sing, fr_plur), (de_sing, de_plur)).
T = {
 "— Select —": ("— Choisir —", "— Auswählen —"),
 "Choose a file": ("Choisir un fichier", "Datei auswählen"),
 "Remove": ("Retirer", "Entfernen"),
 "Choose photos": ("Choisir des photos", "Fotos auswählen"),
 "Remove all": ("Tout retirer", "Alle entfernen"),
 "Nothing to select yet.": ("Rien à sélectionner pour l'instant.", "Noch nichts zur Auswahl."),
 "— None —": ("— Aucun —", "— Keine —"),
 "Beneficiaries or budget are filled in without a source: these figures will not be displayed until the source is given.":
   ("Bénéficiaires ou budget renseignés sans source : ces chiffres ne seront pas affichés tant que la source n'est pas indiquée.",
    "Begünstigte oder Budget ohne Quelle angegeben: Diese Zahlen werden erst angezeigt, wenn die Quelle angegeben ist."),
 "Progress has no measurement date: it will not be displayed until the date is given.":
   ("L'avancement n'a pas de date de mesure : il ne sera pas affiché tant que la date n'est pas indiquée.",
    "Der Fortschritt hat kein Messdatum: Er wird erst angezeigt, wenn das Datum angegeben ist."),
 "Publication consent": ("Accord de publication", "Einwilligung zur Veröffentlichung"),
 "Yes": ("Oui", "Ja"),
 "No (hidden)": ("Non (masqué)", "Nein (verborgen)"),
 "Status": ("Statut", "Status"),
 "Code": ("Code", "Code"),
 "View the project": ("Voir le projet", "Projekt ansehen"),
 "Humanitarian Hub": ("Humanitarian Hub", "Humanitarian Hub"),
 "Projects": ("Projets", "Projekte"),
 "Project": ("Projet", "Projekt"),
 "Add project": ("Ajouter un projet", "Projekt hinzufügen"),
 "Add a new project": ("Ajouter un nouveau projet", "Neues Projekt hinzufügen"),
 "Edit project": ("Modifier le projet", "Projekt bearbeiten"),
 "New project": ("Nouveau projet", "Neues Projekt"),
 "View project": ("Voir le projet", "Projekt ansehen"),
 "View projects": ("Voir les projets", "Projekte ansehen"),
 "Search projects": ("Rechercher des projets", "Projekte durchsuchen"),
 "No projects found": ("Aucun projet trouvé", "Keine Projekte gefunden"),
 "No projects in the trash": ("Aucun projet dans la corbeille", "Keine Projekte im Papierkorb"),
 "All projects": ("Tous les projets", "Alle Projekte"),
 "Reports": ("Rapports", "Berichte"),
 "Report": ("Rapport", "Bericht"),
 "Add report": ("Ajouter un rapport", "Bericht hinzufügen"),
 "Add a new report": ("Ajouter un nouveau rapport", "Neuen Bericht hinzufügen"),
 "Edit report": ("Modifier le rapport", "Bericht bearbeiten"),
 "New report": ("Nouveau rapport", "Neuer Bericht"),
 "View report": ("Voir le rapport", "Bericht ansehen"),
 "View reports": ("Voir les rapports", "Berichte ansehen"),
 "Search reports": ("Rechercher des rapports", "Berichte durchsuchen"),
 "No reports found": ("Aucun rapport trouvé", "Keine Berichte gefunden"),
 "No reports in the trash": ("Aucun rapport dans la corbeille", "Keine Berichte im Papierkorb"),
 "All reports": ("Tous les rapports", "Alle Berichte"),
 "Partners": ("Partenaires", "Partner"),
 "Partner": ("Partenaire", "Partner"),
 "Add partner": ("Ajouter un partenaire", "Partner hinzufügen"),
 "Add a new partner": ("Ajouter un nouveau partenaire", "Neuen Partner hinzufügen"),
 "Edit partner": ("Modifier le partenaire", "Partner bearbeiten"),
 "New partner": ("Nouveau partenaire", "Neuer Partner"),
 "Search partners": ("Rechercher des partenaires", "Partner durchsuchen"),
 "No partners found": ("Aucun partenaire trouvé", "Keine Partner gefunden"),
 "No partners in the trash": ("Aucun partenaire dans la corbeille", "Keine Partner im Papierkorb"),
 "All partners": ("Tous les partenaires", "Alle Partner"),
 "Logo": ("Logo", "Logo"),
 "Set logo": ("Définir le logo", "Logo festlegen"),
 "Remove logo": ("Retirer le logo", "Logo entfernen"),
 "Use as logo": ("Utiliser comme logo", "Als Logo verwenden"),
 "Team": ("Équipe", "Team"),
 "Team member": ("Membre de l'équipe", "Teammitglied"),
 "Add member": ("Ajouter un membre", "Mitglied hinzufügen"),
 "Add a new team member": ("Ajouter un nouveau membre", "Neues Teammitglied hinzufügen"),
 "Edit team member": ("Modifier le membre", "Teammitglied bearbeiten"),
 "New team member": ("Nouveau membre", "Neues Teammitglied"),
 "Search team members": ("Rechercher des membres", "Teammitglieder durchsuchen"),
 "No team members found": ("Aucun membre trouvé", "Keine Teammitglieder gefunden"),
 "No team members in the trash": ("Aucun membre dans la corbeille", "Keine Teammitglieder im Papierkorb"),
 "All members": ("Tous les membres", "Alle Mitglieder"),
 "Portrait": ("Portrait", "Porträt"),
 "Set portrait": ("Définir le portrait", "Porträt festlegen"),
 "Remove portrait": ("Retirer le portrait", "Porträt entfernen"),
 "Use as portrait": ("Utiliser comme portrait", "Als Porträt verwenden"),
 "Project categories": ("Catégories de projets", "Projektkategorien"),
 "Project category": ("Catégorie de projet", "Projektkategorie"),
 "Regions": ("Régions", "Regionen"),
 "Region": ("Région", "Region"),
 "Localities": ("Localités", "Orte"),
 "Locality": ("Localité", "Ort"),
 "Report types": ("Types de rapports", "Berichtsarten"),
 "Report type": ("Type de rapport", "Berichtsart"),
 "Intervention domains": ("Domaines d'intervention", "Interventionsbereiche"),
 "Intervention domain": ("Domaine d'intervention", "Interventionsbereich"),
 "Team units": ("Pôles", "Bereiche"),
 "Team unit": ("Pôle", "Bereich"),
 "Add %s": ("Ajouter : %s", "%s hinzufügen"),
 "Edit %s": ("Modifier : %s", "%s bearbeiten"),
 "Planned": ("Planifié", "Geplant"),
 "Ongoing": ("En cours", "Laufend"),
 "Completed": ("Terminé", "Abgeschlossen"),
 "Donor": ("Bailleur", "Geldgeber"),
 "International partner": ("Partenaire international", "Internationaler Partner"),
 "Local partner": ("Partenaire local", "Lokaler Partner"),
 "Research and training": ("Recherche et formation", "Forschung und Ausbildung"),
 "Project code": ("Code du projet", "Projektcode"),
 "Component carried by the organisation": ("Volet porté par l'organisation", "Von der Organisation getragene Komponente"),
 "Start date": ("Date de début", "Startdatum"),
 "End date (planned)": ("Date de fin (prévue)", "Enddatum (geplant)"),
 "Project team (free text, kept from v1)": ("Équipe du projet (texte libre, hérité de la v1)", "Projektteam (Freitext, aus v1 übernommen)"),
 "Number of beneficiaries": ("Nombre de bénéficiaires", "Anzahl der Begünstigten"),
 "Budget": ("Budget", "Budget"),
 "Currency": ("Devise", "Währung"),
 "Progress (%)": ("Avancement (%)", "Fortschritt (%)"),
 "Progress measured on": ("Avancement mesuré le", "Fortschritt gemessen am"),
 "Progress is only displayed when it is dated.": ("L'avancement n'est affiché que s'il est daté.", "Der Fortschritt wird nur angezeigt, wenn er datiert ist."),
 "Source of the figures": ("Source des chiffres", "Quelle der Zahlen"),
 "e.g. Baseline survey, March 2026": ("ex. Enquête de base, mars 2026", "z. B. Basiserhebung, März 2026"),
 "Required when beneficiaries or budget are filled in. Figures without a source are not displayed.":
   ("Obligatoire si les bénéficiaires ou le budget sont renseignés. Les chiffres sans source ne sont pas affichés.",
    "Erforderlich, wenn Begünstigte oder Budget angegeben sind. Zahlen ohne Quelle werden nicht angezeigt."),
 "Donors": ("Bailleurs", "Geldgeber"),
 "Lead partner": ("Chef de file", "Federführender Partner"),
 "Local partners": ("Partenaires locaux", "Lokale Partner"),
 "Location": ("Localisation", "Standort"),
 "e.g. Mahagi, Ituri": ("ex. Mahagi, Ituri", "z. B. Mahagi, Ituri"),
 "Health zones (one per line)": ("Zones de santé (une par ligne)", "Gesundheitszonen (eine pro Zeile)"),
 "Latitude": ("Latitude", "Breitengrad"),
 "Longitude": ("Longitude", "Längengrad"),
 "Photos": ("Photos", "Fotos"),
 "Report date": ("Date du rapport", "Berichtsdatum"),
 "Year": ("Année", "Jahr"),
 "Short summary": ("Résumé court", "Kurzfassung"),
 "File from the media library": ("Fichier de la médiathèque", "Datei aus der Mediathek"),
 "Or external file URL": ("Ou adresse d'un fichier externe", "Oder Adresse einer externen Datei"),
 "Languages available": ("Langues disponibles", "Verfügbare Sprachen"),
 "Related project": ("Projet lié", "Zugehöriges Projekt"),
 "Partner type": ("Type de partenaire", "Partnerart"),
 "Website": ("Site web", "Website"),
 "Related projects": ("Projets liés", "Zugehörige Projekte"),
 "The partner agreed to the publication of its logo": ("Le partenaire a accepté la publication de son logo", "Der Partner hat der Veröffentlichung seines Logos zugestimmt"),
 "The logo (featured image) is only displayed when this box is ticked.": ("Le logo (image mise en avant) n'est affiché que si cette case est cochée.", "Das Logo (Beitragsbild) wird nur angezeigt, wenn dieses Kästchen angekreuzt ist."),
 "Position": ("Fonction", "Funktion"),
 "Email": ("E-mail", "E-Mail"),
 "Phone": ("Téléphone", "Telefon"),
 "Display order": ("Ordre d'affichage", "Anzeigereihenfolge"),
 "This person agreed to the publication of their photo and contact details": ("Cette personne a accepté la publication de sa photo et de ses coordonnées", "Diese Person hat der Veröffentlichung ihres Fotos und ihrer Kontaktdaten zugestimmt"),
 "Without consent the profile is not displayed on the public site.": ("Sans accord, la fiche n'est pas affichée sur le site public.", "Ohne Einwilligung wird das Profil auf der öffentlichen Website nicht angezeigt."),
 "Project details": ("Détails du projet", "Projektdetails"),
 "Figures and source": ("Chiffres et source", "Zahlen und Quelle"),
 "Donors and partners": ("Bailleurs et partenaires", "Geldgeber und Partner"),
 "Photo gallery": ("Galerie de photos", "Fotogalerie"),
 "Report details": ("Détails du rapport", "Berichtsdetails"),
 "Partner details": ("Détails du partenaire", "Partnerdetails"),
 "Team member details": ("Détails du membre", "Details zum Teammitglied"),
 "Management": ("Direction", "Leitung"),
 "Programmes": ("Programmes", "Programme"),
 "Administration and logistics": ("Administration et logistique", "Verwaltung und Logistik"),
 "Annual report": ("Rapport annuel", "Jahresbericht"),
 "Yearly activity report": ("Rapport d'activités annuel", "Jährlicher Tätigkeitsbericht"),
 "Project evaluation": ("Évaluation de projet", "Projektevaluierung"),
 "Detailed evaluation of one project": ("Évaluation détaillée d'un projet", "Detaillierte Evaluierung eines Projekts"),
 "Financial report": ("Rapport financier", "Finanzbericht"),
 "Use of funds": ("Utilisation des fonds", "Mittelverwendung"),
 "Impact study": ("Étude d'impact", "Wirkungsstudie"),
 "Assessment of the impact of projects in the field": ("Évaluation de l'impact des projets sur le terrain", "Bewertung der Wirkung der Projekte vor Ort"),
 "Domain": ("Domaine", "Bereich"),
 "Type": ("Type", "Art"),
 "Other partners": ("Autres partenaires", "Weitere Partner"),
 "Unit": ("Pôle", "Bereich"),
 "All": ("Tous", "Alle"),
 "Order": ("Ordre", "Reihenfolge"),
 "Lead paragraph": ("Chapeau", "Einleitung"),
 "Image": ("Image", "Bild"),
 "What we do (one item per line)": ("Ce que nous faisons (un élément par ligne)", "Was wir tun (ein Punkt pro Zeile)"),
 "Choose an image": ("Choisir une image", "Bild auswählen"),
 "beneficiaries": ("bénéficiaires", "Begünstigte"),
 "budget": ("budget", "Budget"),
 "%s month": (("%s mois", "%s mois"), ("%s Monat", "%s Monate")),
 "duration": ("durée", "Dauer"),
 "progress": ("avancement", "Fortschritt"),
 "as of %s": ("au %s", "Stand %s"),
 "File": ("Fichier", "Datei"),
 "Map of projects": ("Carte des projets", "Karte der Projekte"),
 "The map needs JavaScript. The projects are also listed on this page.": ("La carte nécessite JavaScript. Les projets sont aussi listés sur cette page.", "Die Karte benötigt JavaScript. Die Projekte sind auch auf dieser Seite aufgeführt."),
 "%d project located": (("%d projet localisé", "%d projets localisés"), ("%d Projekt verortet", "%d Projekte verortet")),
 "No partners to show yet.": ("Aucun partenaire à afficher pour l'instant.", "Noch keine Partner anzuzeigen."),
 "No projects to show yet.": ("Aucun projet à afficher pour l'instant.", "Noch keine Projekte anzuzeigen."),
 "No documents published yet.": ("Aucun document publié pour l'instant.", "Noch keine Dokumente veröffentlicht."),
 "Logo of %s": ("Logo de %s", "Logo von %s"),
 "Progress": ("Avancement", "Fortschritt"),
 "%1$s %% as of %2$s": ("%1$s %% au %2$s", "%1$s %% Stand %2$s"),
 "Download %1$s (%2$s)": ("Télécharger %1$s (%2$s)", "%1$s herunterladen (%2$s)"),
 "Download": ("Télécharger", "Herunterladen"),
 "Health zones": ("Zones de santé", "Gesundheitszonen"),
 "Documents": ("Documents", "Dokumente"),
 "Project:": ("Projet :", "Projekt:"),
 "What we do": ("Ce que nous faisons", "Was wir tun"),
 "News": ("Actualités", "Aktuelles"),
 "Show filters": ("Afficher les filtres", "Filter anzeigen"),
 "Colours": ("Couleurs", "Farben"),
 "Accent (links, buttons)": ("Accent (liens, boutons)", "Akzent (Links, Schaltflächen)"),
 "Text": ("Texte", "Text"),
 "Secondary text": ("Texte secondaire", "Sekundärtext"),
 "Borders": ("Bordures", "Rahmen"),
 "Background of figures": ("Fond des chiffres", "Hintergrund der Zahlen"),
 "Number of projects": ("Nombre de projets", "Anzahl der Projekte"),
 "Number of documents": ("Nombre de documents", "Anzahl der Dokumente"),
 "Projects map": ("Carte des projets", "Projektkarte"),
 "Map": ("Carte", "Karte"),
 "Height (px)": ("Hauteur (px)", "Höhe (px)"),
 "Zoom (0 = automatic)": ("Zoom (0 = automatique)", "Zoom (0 = automatisch)"),
 "Markers": ("Marqueurs", "Markierungen"),
 "Select photos": ("Sélectionner des photos", "Fotos auswählen"),
 "Select a file": ("Sélectionner un fichier", "Datei auswählen"),
 "Use": ("Utiliser", "Verwenden"),
 "Project ID (empty = current project)": ("ID du projet (vide = projet affiché)", "Projekt-ID (leer = aktuelles Projekt)"),
 "Settings": ("Réglages", "Einstellungen"),
 "Nothing to display yet": ("Rien à afficher pour l'instant", "Noch nichts anzuzeigen"),
 "This block shows content once it has been published (and, for the team, once consent is given).":
   ("Ce bloc affiche le contenu une fois publié (et, pour l'équipe, une fois l'accord donné).",
    "Dieser Block zeigt Inhalte, sobald sie veröffentlicht sind (beim Team erst nach erteilter Einwilligung)."),
 "%d result": (("%d résultat", "%d résultats"), ("%d Ergebnis", "%d Ergebnisse")),
 # block.json (context "block title" / "block description")
 "Projects map|block title": ("Carte des projets", "Projektkarte"),
 "Map of located projects, loaded only when it scrolls into view.|block description": ("Carte des projets localisés, chargée seulement quand elle apparaît à l'écran.", "Karte der verorteten Projekte, wird erst geladen, wenn sie ins Bild kommt."),
 "Partners|block title": ("Partenaires", "Partner"),
 "Partners grouped by type. Logos only appear with the partner's consent.|block description": ("Partenaires groupés par type. Les logos n'apparaissent qu'avec l'accord du partenaire.", "Partner nach Art gruppiert. Logos erscheinen nur mit Zustimmung des Partners."),
 "Project figures|block title": ("Chiffres du projet", "Projektzahlen"),
 "Figures of a project, each with its source line (place · year · source).|block description": ("Chiffres d'un projet, chacun avec sa ligne de source (lieu · année · source).", "Zahlen eines Projekts, jeweils mit Quellenzeile (Ort · Jahr · Quelle)."),
 "Projects|block title": ("Projets", "Projekte"),
 "Grid of project cards with status, domain and region filters.|block description": ("Grille de fiches projet avec filtres par statut, domaine et région.", "Raster von Projektkarten mit Filtern nach Status, Bereich und Region."),
 "Reports|block title": ("Rapports", "Berichte"),
 "List of documents with format, size and languages, filterable by year and type.|block description": ("Liste de documents avec format, taille et langues, filtrable par année et type.", "Dokumentenliste mit Format, Größe und Sprachen, filterbar nach Jahr und Art."),
 "Team|block title": ("Équipe", "Team"),
 "Team members grouped by unit. Only members who consented are shown.|block description": ("Membres de l'équipe groupés par pôle. Seuls les membres ayant donné leur accord sont affichés.", "Teammitglieder nach Bereich gruppiert. Nur Mitglieder mit Einwilligung werden angezeigt."),
 "ZD Humanitarian Hub": ("ZD Humanitarian Hub", "ZD Humanitarian Hub"),
 "Projects, reports, partners, team and intervention domains for humanitarian NGOs. Dynamic blocks, overridable templates, optional Elementor widgets.":
   ("Projets, rapports, partenaires, équipe et domaines d'intervention pour les ONG humanitaires. Blocs dynamiques, gabarits surchargeables, widgets Elementor facultatifs.",
    "Projekte, Berichte, Partner, Team und Interventionsbereiche für humanitäre NGOs. Dynamische Blöcke, überschreibbare Vorlagen, optionale Elementor-Widgets."),
}

HEAD = {
 "fr_FR": 'Project-Id-Version: ZD Humanitarian Hub 2.0.0\nLanguage: fr_FR\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nPlural-Forms: nplurals=2; plural=(n > 1);\nX-Domain: zd-humanitarian-hub\n',
 "de_DE": 'Project-Id-Version: ZD Humanitarian Hub 2.0.0\nLanguage: de_DE\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nPlural-Forms: nplurals=2; plural=(n != 1);\nX-Domain: zd-humanitarian-hub\n',
}


def esc(s):
    return s.replace("\\", "\\\\").replace('"', '\\"').replace("\n", "\\n").replace("\t", "\\t")


def parse_pot(path):
    entries, cur, last = [], {}, None
    for line in open(path, encoding="utf-8").read().split("\n"):
        if not line.strip():
            if cur.get("msgid") is not None:
                entries.append(cur)
            cur, last = {}, None
            continue
        if line.startswith("#"):
            cur.setdefault("comments", []).append(line)
            continue
        m = re.match(r'^(msgctxt|msgid_plural|msgid|msgstr(?:\[\d\])?) "(.*)"$', line)
        if m:
            last = m.group(1)
            cur[last] = bytes(m.group(2), "utf-8").decode("unicode_escape").encode("latin-1").decode("utf-8")
        elif line.startswith('"') and last:
            cur[last] += bytes(line[1:-1], "utf-8").decode("unicode_escape").encode("latin-1").decode("utf-8")
    if cur.get("msgid") is not None:
        entries.append(cur)
    return [e for e in entries if e["msgid"] != "" or e.get("msgctxt")]


def main():
    pot = parse_pot(os.path.join(LANGS, "zd-humanitarian-hub.pot"))
    missing = []
    for li, loc in enumerate(("fr_FR", "de_DE")):
        out = ['msgid ""', 'msgstr ""'] + ['"%s\\n"' % esc(h) for h in HEAD[loc].strip("\n").split("\n")]
        for e in pot:
            key = e["msgid"] + ("|" + e["msgctxt"] if e.get("msgctxt") else "")
            tr = T.get(key) or (T.get(e["msgid"]) if not e.get("msgctxt") else None)
            out.append("")
            out += [c for c in e.get("comments", [])]
            if e.get("msgctxt"):
                out.append('msgctxt "%s"' % esc(e["msgctxt"]))
            out.append('msgid "%s"' % esc(e["msgid"]))
            if "msgid_plural" in e:
                out.append('msgid_plural "%s"' % esc(e["msgid_plural"]))
                sing, plur = tr[li] if tr else ("", "")
                out.append('msgstr[0] "%s"' % esc(sing))
                out.append('msgstr[1] "%s"' % esc(plur))
            else:
                out.append('msgstr "%s"' % esc(tr[li] if tr else ""))
            if not tr and li == 0:
                missing.append(key)
        open(os.path.join(LANGS, "zd-humanitarian-hub-%s.po" % loc), "w", encoding="utf-8", newline="\n").write("\n".join(out) + "\n")
    print("missing:", missing)


if __name__ == "__main__":
    main()
