# Aktueller Stand – Synced KI Theme

**Datum:** 18.02.2025  
**Theme-Version:** 1.0.2

---

## Umgesetzte Funktionen

- **Startseite (front-page.php):** Hero, Leistungen (3 Karten mit Bild + Icon + Text), KI-Nodes (6 Karten mit SVG-Icons), Branchen (4 Karten mit Nummer 01–04), Vorteile, Zertifizierungen, CTA
- **SVG-Icons:** Moderne Stroke-Icons mit leuchtenden Farben und Glow (Leistungen: Zahnrad, Abschlusskappe, Chart | Nodes: je eigene Farbe)
- **Branchen:** Kartenlayout mit großer blauer Nummer links, Titel und Beschreibung
- **Header:** Logo links, Navigation + blauer Kontakt-Button rechts (Layout per kritischem CSS abgesichert)
- **Kontaktformular:** Shortcode `[synced_contact_form]`, Template „Kontaktformular“, Formular-Action auf aktuelle Seite, Styling in style.css + kritischem CSS
- **WordPress:** Stylesheet per `wp_enqueue_style`, kritisches Inline-CSS für Icons, Branchen, Header und Kontaktformular; SVG in `wp_kses_allowed_html` erlaubt

## Wichtige Dateien

| Datei | Rolle |
|-------|--------|
| `style.css` | Haupt-Stylesheet, Variablen, Header, Formulare, Buttons, Branchen, Nodes |
| `functions.php` | Theme-Setup, Shortcode Kontaktformular, SVG-Erlaubnis, Enqueue + kritisches CSS |
| `header.php` | DOCTYPE, Head (wp_head), Header mit Logo, Nav, Kontakt-Button |
| `front-page.php` | Startseiten-Inhalt (nur bei statischer Startseite) |
| `footer.php` | Abschluss main, Footer, wp_footer |
| `template-contact.php` | Seite „Kontaktformular“ – nur Shortcode-Ausgabe |
| `preview/index.html` | Statische Vorschau (wie Live-Seite) |

## Installation in WordPress

1. Theme als ZIP hochladen (Ordner `synced-ki-theme` = Wurzel der ZIP) oder nach `wp-content/themes/` kopieren.
2. Theme aktivieren.
3. **Einstellungen → Lesen:** „Eine statische Seite“ als Startseite wählen (wichtig für front-page.php).
4. Kontaktseite anlegen und Shortcode `[synced_contact_form]` einfügen oder Template „Kontaktformular“ zuweisen.

## Bekannte Abhängigkeiten

- Statische Startseite muss gesetzt sein, damit Layout wie in `preview/index.html` erscheint.
- Kontakt-Button und Formular-Layout werden durch kritisches Inline-CSS abgesichert (in `functions.php`).

---

*Stand gespeichert für spätere Referenz.*
