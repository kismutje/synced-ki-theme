# Synced KI – Modern (WordPress-Theme)

Modernes WordPress-Theme für ein Unternehmen, das **KI-Tools entwickelt** und **Unternehmen im KI-Umgang schult**. Layout inspiriert von führenden KI-Agenturen, Inhalte an synced-service.com angelehnt.

**Version:** 1.0.1

---

## Aktueller Stand (für weitere Entwicklung)

- **Theme-Version:** 1.0.1 (in `style.css` und `functions.php` → `SYNCED_KI_VERSION`).
- **CSS:** Wird in `header.php` explizit geladen (`get_stylesheet_uri()` + Versions-Query), damit das Layout auch bei fehlendem Enqueue funktioniert. Inter-Schrift wird im Header per Google Fonts eingebunden.
- **Navigation:** Logo links; rechts eine Gruppe: Menülinks (Leistungen → `#leistungen`, KI Lösungen → `#ki-im-einsatz`, Branchen, Vorteile) und daneben der blaue **Kontakt**-Button. In `header.php` filtert ein Aufruf `wp_nav_menu_items`, sodass ein Menüpunkt „Kontakt“ aus der Liste entfernt wird (nur der Button bleibt). CSS: `.synced-header-nav-group` mit `flex-wrap: nowrap`, Kontakt-Button mit `order: 2`.
- **Kontaktformular:** Shortcode `[synced_contact_form]` in `functions.php`. Felder: Name, E-Mail, Telefon, Nachricht. Versand an `info@synced-service.com`, Nonce, Validierung. Template **„Kontaktformular“** (`template-contact.php`) zeigt nur das Formular; alternativ Shortcode auf beliebiger Seite einfügen.
- **Zertifizierungen:** `assets/certifications.svg` – drei Badges (DSGVO konform, EU AI Act mit 12 Sternen, Software made in Germany). In `front-page.php` und in der Sektion „Zertifizierungen“ eingebunden.
- **Wichtige Dateien:**  
  `style.css`, `functions.php`, `header.php`, `front-page.php`, `footer.php`, `template-contact.php`, `page.php`, `single.php`, `index.php`, `assets/certifications.svg`, `preview/index.html` (statische Vorschau).

---

## Features

- **Modernes Dark-UI** mit klaren Sektionen, Karten und Akzentfarbe (Blau)
- **Startseite (Front Page)** mit Hero, Leistungen (`#leistungen`), KI Lösungen / AI Nodes (`#ki-im-einsatz`), Branchen, Vorteile, Zertifizierungen, CTA
- **Kontaktformular** per Shortcode `[synced_contact_form]` oder Template „Kontaktformular“
- **Responsiv**, sticky Header, Inter-Schrift
- **WordPress-Standard:** Menüs (Hauptmenü, Footer), Custom Logo, `style.css` als Haupt-Stylesheet

## Installation / Theme in WordPress laden

**Variante A – ZIP hochladen (empfohlen)**  
1. Den kompletten Ordner `synced-ki-theme` als ZIP packen (der **Inhalt** der ZIP muss mit `style.css` und `functions.php` im Root beginnen, also z. B. `synced-ki-theme.zip` enthält einen Ordner `synced-ki-theme/` mit allen Dateien darin).  
2. Im WordPress-Backend: **Design → Themes → Hinzufügen** → **Theme hochladen** → ZIP-Datei wählen → **Jetzt installieren**.  
3. Nach der Installation: **Aktivieren**.

**Variante B – per FTP/Dateimanager**  
1. Ordner `synced-ki-theme` (mit allen Dateien und Unterordnern wie `assets/`, `preview/`) nach `wp-content/themes/` kopieren.  
2. Unter **Design → Themes** das Theme **Synced KI – Modern** aktivieren.

**Damit die Webseite wie die index.html-Vorschau aussieht:**  
4. **Einstellungen → Lesen:** Unter „Deine Startseite zeigt“ unbedingt **„Eine statische Seite“** wählen und eine Seite als Startseite auswählen. Nur dann wird die Theme-Datei `front-page.php` genutzt (Hero, Leistungen mit farbigen SVG-Icons, KI-Nodes, Branchen-Karten, Vorteile, CTA). Ohne statische Startseite zeigt WordPress den Blog – dann fehlen die Icons und das Layout.  
5. **Einstellungen → Allgemein:** Seitentitel (z. B. Synced-Service) und optional Tagline setzen.  
6. **Design → Menüs:** Menü anlegen, der Position „Hauptmenü“ zuweisen (Leistungen, KI Lösungen, Branchen, Vorteile, Blog; Kontakt-Button kommt separat).  
7. **Design → Anpassen → Website-Identität:** Optional Logo hochladen.

## Seiten anlegen (Empfehlung)

- **Startseite:** Statische Seite als Startseite festlegen.
- **Kontakt:** Seite anlegen und entweder Shortcode `[synced_contact_form]` einfügen **oder** unter Seitenattribute das Template **„Kontaktformular“** wählen.
- **Impressum**, **Datenschutz**, ggf. Leistungen/Branchen/Blog – normale Seiten; Verlinkung im Menü.

## Anpassung

- Farben, Abstände und Schriftgrößen in `style.css` über **CSS-Variablen** (`:root`): z. B. `--color-accent`, `--color-bg`, `--section-padding-y`.
- E-Mail-Versand: Bei Problemen auf dem Host (z. B. Hostinger) ggf. ein SMTP-Plugin (z. B. WP Mail SMTP) nutzen.

## Technik

- PHP 7.4+, WordPress 5.9+
- Theme-Dateien: `style.css`, `functions.php`, `header.php`, `footer.php`, `front-page.php`, `page.php`, `single.php`, `index.php`, `template-contact.php`, `assets/` (u. a. `certifications.svg`).
- Statische Vorschau: `preview/index.html` (verweist auf `../style.css` und `../assets/`).
- **Vorschau anzeigen:** `preview/index.html` im Browser öffnen – dabei muss der Dateipfad so sein, dass `../style.css` auf die Datei `style.css` im Theme-Ordner zeigt (z. B. Ordner `synced-ki-theme` öffnen und dann `preview/index.html` aufrufen). Dann werden alle SVG-Icons (Leistungen, KI-Nodes) und das Branchen-Kartenlayout korrekt dargestellt.
- **Live-Seite (z. B. synced-service.com):** Damit SVGs und Branchen wie in der Vorschau erscheinen, muss dieses Theme aktiv sein und die aktuellen Dateien (inkl. `front-page.php`, `style.css`, `functions.php`) deployed sein. In `functions.php` erlaubt der Filter `synced_ki_allow_svg_in_templates` SVG-Markup, damit Icons nicht entfernt werden.

## Screenshot

Für die Theme-Vorschau in WordPress ein Bild **screenshot.png** (1200×900 px) in den Theme-Ordner legen.
