<div class="panel panel-edit">
	<header class="panel-heading"><div class="panel-title">Vendor Lizenzen</div></header>
	<div class="panel-body">
		<ul>
			<li><a href="https://getbootstrap.com/docs/5.3/getting-started/download/" target="_blank">Bootstrap 5 (5.3.8)</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://getbootstrap.com/docs/4.6/getting-started/download/" target="_blank">Bootstrap 4 (4.6.2)</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://github.com/ashleydw/lightbox" target="_blank">Bootstrap (Ekko) Lightbox (5.4.0-rc2)</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://fontawesome.com" target="_blank">FontAwesome Free (7.3.1)</a>: <a href="https://fontawesome.com/license/free" target="_blank">Icons CC BY 4.0, Fonts SIL OFL 1.1, Code MIT</a></li>
			<li><a href="https://leafletjs.com" target="_blank">Leaflet (1.9.4)</a>: BSD</li>
			<li><a href="https://codepen.io/JakubHonisek/pen/xXaYqg" target="_blank">Megamenu</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://github.com/FriendsOfREDAXO/mform/tree/master" target="_blank">MForm</a>: <a href="https://github.com/FriendsOfREDAXO/mform/blob/master/LICENSE" target="_blank">MIT</a></li>
			<li><a href="https://photo-sphere-viewer.js.org/" target="_blank">PhotoSphereViewer (5.1.4)</a> mit Three.js: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://www.codrops.com" target="_blank">Responsive MultiLevelMenu (1.0.1)</a> mit <a href="http://modernizr.com/" target="_blank">Modernizr</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://github.com/ComputerWolf/SlickNav" target="_blank">Slicknav (1.0.10)</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
			<li><a href="https://www.smartmenus.org/" target="_blank">Smartmenus (1.2.1)</a>: <a href="https://opensource.org/licenses/MIT" target="_blank">MIT</a></li>
		</ul>
	</div>
	<header class="panel-heading"><div class="panel-title">D2U Helper Changelog</div></header>
	<div class="panel-body">
		<p>2.4.1-DEV</p>
		<ul>
			<li>Bugfix Überschriften-Doppelkodierung in den Texteditor-/Box-Modulen 01-2, 01-5, 02-4, 02-9 und 10-1 (BS4): Enthielt die Überschrift ein Sonderzeichen wie <code>'</code>, wurde es im Frontend als <code>&amp;#039;</code> ausgegeben. Die bereits (ggf. vorkodiert) gespeicherte Überschrift wird jetzt vor der Ausgabe per <code>html_entity_decode(..., ENT_QUOTES | ENT_HTML5)</code> normalisiert und erst dann einmalig mit <code>rex_escape</code> ausgegeben – konsistent mit den übrigen Headline-Modulen (02-1 ff.).</li>
			<li>Änderung: Modul 18-2 „FAQ Accordion mit Tag-Filter" ist jetzt für BS4 und BS5 freigegeben (Filter „Beide"). Die Ausgabe nutzt native <code>&lt;details&gt;/&lt;summary&gt;</code>-Elemente mit eigenem CSS/JS und ist damit Bootstrap-unabhängig; das Styling greift auf die Template-Variablen <code>--article-color-*</code> zu. Für BS4-Templates ohne <code>--article-color-box</code>/<code>--article-color-h10</code> wurden CSS-Fallbacks ergänzt. Zudem umschließt die Ausgabe jetzt ein <code>col-12</code>, damit das Modul – wie die übrigen Module – korrekt in der <code>.row</code> des Inhaltsbereichs sitzt und die volle Breite inkl. Gutter nutzt.</li>
		</ul>
		<p>2.4.0</p>
		<ul>
			<li>Neu: Template 04-7 „Top Navigation Template (BS5)“ hinzugefügt. Aufbau ohne Headerfoto: oben Navigation mit Logo links, Menü mittig sowie Sprachwähler und Dark-Mode-Schalter rechts; darunter direkt Breadcrumbs (falls aktiviert) und Seiteninhalt. Footer-Ausgabe weiter über die bestehenden Einstellungen.</li>
			<li>Neu: Modul 03-7 „Hero Picture mit Content-Block (BS5)“ hinzugefügt. Hintergrundbild über volle Breite, Content-Block wahlweise links oder rechts mit Artikel-Hintergrundfarbe; Block enthält Überschrift, Freitext (Editor) und optionalen Button mit Artikel-/URL-/Medien-Link.</li>
			<li>Neu: Modul 10-5 „Boxen mit Bild, Text und Button (BS5)“ hinzugefügt. Backend speichert eine unbegrenzte Anzahl Boxen als JSON in einem Feld (je Box: Überschrift, Bild-Dateiname aus Medienpool, Freitext, Button-Text, verlinkter Redaxo-Artikel). Zusätzlich können eine einheitliche CSS-Klasse für alle ausgegebenen Boxen, die Position der Überschrift oberhalb oder unterhalb des Bildes sowie 2, 3 oder 4 Boxen pro Zeile gesetzt werden (Standard: 3).</li>
			<li>Neu: Modul 18-2 „FAQ Accordion mit Tag-Filter (BS5)“ hinzugefügt. Mehrere Frage/Antwort-Paare werden als Wiederhol-Einträge gepflegt und Base64-kodiert als JSON gespeichert. Frontend zeigt ein Bootstrap-5-kompatibles Accordion mit optionalem Tag-Filter und schema.org FAQPage JSON-LD.</li>
			<li>Neu: Zusätzliche Artikel-Sekundärfarbe für Buttons als Light/Dark-Einstellung ergänzt (<code>article_color_button_secondary</code> / <code>dark_article_color_button_secondary</code>). Beim Update/Reinstall wird die Sekundärfarbe automatisch mit der Primärfarbe vorbelegt, falls noch nicht gesetzt. Verwendet in Modul 03-7 sowie in weiteren Button-/Control-Stilen der Module 02-4, 02-9, 04-1, 04-3, 06-1, 06-5, 11-1, 11-4, 14-1, 16-1, 16-2 und 17-1.</li>
			<li>Neu (Prototyp): Modul „Strukturierte Daten (schema.org JSON-LD)" (18-1). Gibt im Body der Seite einen frei konfigurierbaren JSON-LD-Block aus (reines <code>&lt;script type="application/ld+json"&gt;</code> ohne sichtbares Markup, daher Bootstrap-unabhängig und in jedem Template nutzbar): Redakteur wählt den schema.org-<code>@type</code> per Dropdown (z. B. <code>LodgingBusiness</code>, <code>VacationRental</code>, <code>Restaurant</code>, <code>LocalBusiness</code>, <code>Event</code>, <code>Product</code>) und füllt gängige Felder (Name, Beschreibung, URL, Bild, Telefon, E-Mail, Preisspanne, Adresse, Geo-Koordinaten, Öffnungszeiten). Das Bild kommt aus dem Medienpool; bleibt das URL-Feld leer, wird automatisch die aktuelle Seite verwendet. Längen- und Breitengrad lassen sich per Knopf aus der eingegebenen Adresse ermitteln (Geocoding über OpenStreetMap/Nominatim, ohne API-Schlüssel). Je nach gewähltem Typ werden zusätzlich passende Felder eingeblendet (z. B. bei Ferienwohnung: Zimmerzahl, max. Gäste, Check-in/Check-out, Ausstattung), sodass auch ohne JSON-Kenntnisse typ-spezifische Angaben möglich sind. Ein optionales Freitext-JSON-Feld (für Fortgeschrittene) wird darüber zusammengeführt. Eine Live-Vorschau im Backend zeigt, wie die eingegebenen Daten als JSON-LD ausgegeben werden; auch die Modul-Ausgabe in der Slice-Ansicht stellt die Daten im Backend lesbar dar (im Frontend wird nur der JSON-LD-Code ausgegeben).</li>
			<li>Neu: Die KI-Übersetzungshilfe hängt den System-Prompt des Standard-Textprofils (ai_platform) an ihren eigenen Übersetzungs-Prompt an. So lassen sich projektspezifischer Kontext und Fachterminologie (Glossar) direkt im Profil pflegen, z. B. „Coping → Ausklinken" im Stahlbearbeitungs-Kontext. Ist kein Profil-Prompt gesetzt, bleibt das Verhalten unverändert.</li>
			<li>Bugfix Footer-/CTA-Fragmente: <code>tel:</code>-Links der Telefon- und Mobilnummern enthielten den rohen Einstellungswert inkl. Leerzeichen, Klammern und Schrägstrichen und waren damit teils nicht wählbar. Neue Methode <code>FrontendHelper::telNumber()</code> entfernt für das <code>href</code> alles außer Ziffern und einem führenden <code>+</code> (angezeigte Nummer bleibt unverändert formatiert). Betrifft alle sechs Footer-Fragmente (BS5 und Legacy) sowie die CTA-Box.</li>
			<li>Bugfix niederländische Sprachdatei: <code>d2u_helper_article_action_all</code> enthielt die literale Escape-Sequenz <code>\u00eb</code> statt des Zeichens „ë" („Alles kopiëren en vertalen").</li>
			<li>Bugfix Modul 14-1 (Search It Suchmodul): Null-Checks beim Laden von gelöschten Artikeln aus dem Search-Index und fehlenden Yrewrite-Domain-Zuordnungen verhindert „Call to member function getUrl() on null".</li>
			<li>Neu: <code>BackendHelper::form_textarea()</code> akzeptiert einen optionalen Parameter <code>$notice</code>, der direkt unter dem Label ausgegeben wird. Nützlich, wenn ein WYSIWYG-Editor einen nachgestellten Hinweis sonst weit nach unten schiebt.</li>
		</ul>
		<p>2.3.0</p>
		<ul>
			<li>Neu: Übersetzungshilfe komplett überarbeitet mit drei Tabs: <strong>„Redaxo Artikel Inhalte"</strong> (Artikel-Slices als Baum-Tabelle mit Status je Artikel; Einzel- und Sammelübersetzung per KI/AJAX ohne Neuladen; einzelne Slices direkt im Content-Editor übersetzbar), <strong>„Kategorien &amp; SEO"</strong> (Seitentitel sowie – bei installiertem <code>yrewrite</code> – SEO-Titel/-Beschreibung/-Bild und den Online-Status je Sprache übersetzen bzw. angleichen, per AJAX) und <strong>„D2U Addons"</strong> (fehlende/zu aktualisierende Addon-Objekte). KI-Übersetzung über das Addon <code>ai_platform</code>. Medien-Referenzen werden beim Übersetzen automatisch auf die Zielsprache umgebogen (Sprach-Suffix, z.&nbsp;B. <code>flyer_en.pdf</code> → <code>flyer_de.pdf</code>); ein im Ziel gesetztes PDF bleibt beim Aktualisieren erhalten. Seiten mit PDF-Medien werden markiert (Sprunglink zum PDF-Slice) und beim Sammel-Übersetzen standardmäßig übersprungen. Baum-Darstellung mit Ordner-/Artikel-Symbolen und ebenengleicher Einrückung.</li>
			<li>Neu: <code>BackendHelper::getWYSIWYGEditorClass()</code> und <code>BackendHelper::form_textarea()</code> akzeptieren jetzt einen optionalen Parameter <code>$tinyProfile</code>. Ist TinyMCE der aktive Editor, überschreibt das übergebene Profil das konfigurierte Standardprofil (z. B. ein schlankes „simple"-Profil für Überschriften-Felder).</li>
			<li>Neu: Gemeinsame SEO-Hinweis-Sprachschlüssel <code>d2u_helper_seo_hint_meta_title</code>, <code>d2u_helper_seo_hint_meta_description</code>, <code>d2u_helper_seo_hint_first_image</code> und <code>d2u_helper_seo_hint_image</code>. Damit können die D2U-Addons einheitlich an den betroffenen Formularfeldern anzeigen, dass ein Feld als Meta-Titel bzw. Meta-Beschreibung oder ein Bild als SEO-/Social-Media-Vorschau (<code>og:image</code>) genutzt wird, ohne den Text je Addon zu duplizieren.</li>
			<li>Farb-Doppelfeld (<code>BackendHelper::form_input_color_pair()</code>): Das Textfeld war leer, während der Color-Picker sichtbar Weiß (Light) bzw. Schwarz (Dark) vorwählte. Jetzt wird das Textfeld mit dem aufgelösten Wert vorbelegt (gespeicherter Wert bzw. <code>#ffffff</code>/<code>#000000</code>), sodass Anzeige und gespeicherter Wert übereinstimmen. Zum Zurücksetzen auf die Theme-Farbe kann das Textfeld geleert werden.</li>
			<li>Sprach-Wildcards / Sprog-2-Kompatibilität (<code>ALangHelper</code>): Sprog 2.0 nutzt ein neues Schema (<code>sprog_unit</code>/<code>sprog_translation</code>) mit eigener Repository-API. D2U schreibt seine Wildcards jetzt schema-abhängig: unter Sprog 2 über die v2-API (<code>UnitRepository</code>/<code>TranslationRepository</code>, Namespace <code>wildcard</code>), unter Sprog 1 weiterhin in die Tabelle <code>rex_sprog_wildcard</code>. Ist weder die v2-API noch die v1-Tabelle vorhanden, wird nichts geschrieben (keine Tabelle wird angelegt) – das behebt die <code>rex_sql_exception</code> („Table <code>rex_sprog_wildcard</code> doesn't exist") beim Speichern der Einstellungen bzw. beim (Neu-)Installieren eines D2U-Addons unter Sprog 2. <code>uninstall()</code> entfernt die Wildcards entsprechend aus dem jeweils vorhandenen Schema.</li>
			<li>Bugfix Breadcrumbs: Ein Addon-Breadcrumb (Extension Point <code>D2U_HELPER_BREADCRUMBS</code>, z.&nbsp;B. aus d2u_references) wird nicht mehr doppelt angezeigt, wenn das <code>url</code>-Addon den aktuellen Artikel bereits auf den Detail-Datensatz umbenannt hat. <code>getBreadcrumbs()</code> überspringt jetzt ein Addon-Breadcrumb, dessen Link-Ziel identisch zum vorherigen Eintrag ist.</li>
			<li>Bugfix Backend-Bildlisten-Feld (<code>BackendHelper::form_imagelistfield()</code>): SVG-Dateien wurden nach dem Speichern als defektes Bild angezeigt, weil die Vorschau über den Media-Manager-Effekt <code>rex_medialistbutton_preview</code> lief, der SVG nicht rastern kann. Für SVG wird jetzt die Originaldatei als Vorschau ausgegeben; sie skaliert nativ über CSS auf die Thumbnail-Größe.</li>
			<li>Bugfix Zahlen-Eingabefeld (<code>BackendHelper::form_input()</code> mit <code>type="number"</code>, z. B. das Prioritätsfeld): Bei jeder Änderung wurde ein <code>onChange</code> ausgelöst, das ein nur für Farbfelder existierendes <code>text-</code>-Eingabefeld ansprach. Ergebnis war ein <code>TypeError: document.getElementById(...) is null</code>. Das <code>onChange</code> wird jetzt ausschließlich für Farbfelder gesetzt.</li>
		</ul>
		<p>2.2.7</p>
		<ul>
			<li>Wartung: Interne CI-Dateien im Verzeichnis <code>.github</code> (GitHub Actions, Dependabot) werden nicht mehr mit dem Installer-Paket ausgeliefert.</li>
			<li>Bugfix: Beim Addon-<em>Update</em> wurden Module und Templates nicht aktualisiert (nur ein manuelles Reinstall half). Ursache: In <code>install.php</code> lud <code>class_exists()</code> mit aktiviertem Autoload die alten Klassen aus dem bestehenden Addon-Pfad, wodurch die <code>require_once</code>-Aufrufe aus dem temporären Update-Ordner (<code>.new.d2u_helper</code>) übersprungen wurden und <code>ModuleManager::getModules()</code> bzw. <code>TemplateManager::getD2UHelperTemplates()</code> die alten Definitionen lieferten. Die Prüfungen nutzen jetzt <code>class_exists(..., false)</code> (ohne Autoload) und laden die neuen Klassen (inkl. <code>Template</code>) direkt aus dem Update-Ordner.</li>
		</ul>
		<p>2.2.6</p>
		<ul>
			<li>Neu: Strukturierte Daten (JSON-LD) werden automatisch aus den vorhandenen Einstellungen (Firma, Adresse, Telefon, E-Mail, Logo, Social-Media-Links) als <code>schema.org</code>-Objekt erzeugt (<code>FrontendHelper::generateStructuredData()</code>) und ausschließlich auf der Startseite (Site- bzw. YRewrite-Domain-Startartikel) direkt vor <code>&lt;/head&gt;</code> im <code>&lt;script type="application/ld+json"&gt;</code>-Tag ausgegeben (im Fragment <code>d2u_template_head.php</code>). Der Schema-Typ (<code>@type</code>, Standard <code>Organization</code>) und die Länderkennung der Adresse (<code>addressCountry</code>) sind in den Einstellungen konfigurierbar; die Telefonnummer wird auf ein E.164-nahes Format normalisiert (Leerzeichen/Klammern/<code>(0)</code>-Vorwahl entfernt, führendes <code>+</code> bleibt erhalten). Voraussetzung ist ein gesetzter Firmenname; Social-Links werden über <code>FrontendHelper::sanitizeUrl()</code> geprüft, <code>&lt;</code> im JSON zu <code>\u003C</code> maskiert.</li>
			<li>Verbesserung Backend-Einstellungen: Die Firmen-/Kontaktdaten (Firma, Geschäftsführer, Straße, PLZ/Ort, Land, Telefon, Mobil, Fax, E-Mail) bleiben jetzt unabhängig vom gewählten Footer-Typ und der CTA-Box immer editierbar, da sie auch die strukturierten Daten (JSON-LD) speisen. Das neue Feld „Länderkennung" (<code>addressCountry</code>) steht direkt bei der Adresse; das separate JSON-LD-Feld beschränkt sich auf den Schema-Typ (<code>@type</code>).</li>
			<li>Barrierefreiheit Header-Slider (<code>fragments/d2u_template_header_slider.php</code>): Bei nur einem Header-Bild wurde bisher fest <code>alt=""</code> ausgegeben. Jetzt wird auch im Einzelbild-Fall der Medientitel als <code>alt</code>-Text verwendet (escaped über <code>rex_escape()</code>), analog zur bereits vorhandenen Slider-Variante.</li>
		</ul>
		<p>2.2.5</p>
		<ul>
			<li>Bugfix Backend-Feld für mehrere Bilder (<code>BackendHelper::form_imagelistfield()</code>): Das zugehörige Styling (<code>mform_imglist.css</code>) wurde bisher nur geladen, wenn das MForm-Addon nicht installiert war. Neuere MForm-Versionen haben ihr Bildlisten-Widget auf das neue <code>mform-list-widget</code>-Pattern umgestellt, wodurch das mitgelieferte <code>imglist.css</code> das von d2u_helper erzeugte <code>.rex-js-widget-imglist</code>-Markup nicht mehr formatiert. Dadurch wurden die Bilder als unformatierte Aufzählungsliste (List-Bullets) mit unterschiedlichen Größen dargestellt. Das CSS wird jetzt immer geladen; das JavaScript weiterhin nur als Fallback ohne MForm, um doppeltes Event-Binding zu vermeiden.</li>
			<li>Bugfix Modul 04-1 (Google Maps Karte, BS4, deprecated): Analog zu Modul 04-3 wird der Datenschutz-Hinweis (<code>.maps-gdpr-hint</code>) jetzt korrekt über der Karte zentriert dargestellt (<code>position: relative</code> auf <code>#map_canvas</code>).</li>
			<li>Bugfix Modul 04-3 (Google Maps Karte, BS5): Der Datenschutz-Hinweis (<code>.maps-gdpr-hint</code>) wird jetzt korrekt über der Karte zentriert dargestellt. Das absolut positionierte Overlay bezog sich mangels <code>position: relative</code> auf <code>#map_canvas</code> auf einen weiter oben liegenden Vorfahren und wurde daher am Seitenanfang statt über der Karte angezeigt.</li>
			<li>Vendor-Assets: Die gebündelten Frontend-Bibliotheken werden jetzt über eine <code>assets/package.json</code> und Dependabot auf neue Versionen überwacht (Bootstrap bleibt auf 5.x bzw. 4.x, Leaflet auf 1.x). FontAwesome wurde auf 7.3.1 aktualisiert (nicht mehr benötigte <code>.ttf</code>-Webfonts entfernt). Ein GitHub-Workflow (<code>scripts/sync-vendor.mjs</code>) zieht bei Dependabot-PRs die tatsächlichen Vendor-Dateien nach.</li>
			<li>Refactoring Vendor-Assets: Leaflet (Module 04-2, 04-4) liegt jetzt unter <code>assets/leaflet/</code>, PhotoSphereViewer/Three.js (Module 03-3, 03-6) unter <code>assets/photosphereviewer/</code> statt in den modulspezifischen <code>assets/modules/*</code>-Ordnern. Die betroffenen Modul-Ausgaben (03-3, 03-6, 04-2, 04-4) wurden entsprechend angepasst. Aus Gründen der Abwärtskompatibilität bleiben die Dateien zusätzlich unter den alten Pfaden (<code>assets/modules/04-2/</code>, <code>assets/modules/03-3/</code>) erhalten (eingefrorene Kopien, werden nicht mehr über Dependabot aktualisiert). <strong>Hinweis für abhängige Addons</strong> (d2u_address, d2u_courses, d2u_immo), die diese Dateien über <code>rex_url::addonAssets('d2u_helper', 'modules/04-2/...')</code> bzw. <code>'modules/03-3/...'</code> einbinden: Die Pfade sollten auf <code>'leaflet/...'</code> bzw. <code>'photosphereviewer/...'</code> umgestellt werden.</li>
			<li>Bugfix Modul 17-1 (Google Places Bewertungen, BS5): Die Slider-Indikatoren (Bullets) liegen außerhalb des Bootstrap-Carousels und wurden daher beim Wechsel zur nächsten Rezension nicht mehr aktiv eingefärbt. Eine neue Modul-JS-Datei (<code>js.js</code>, wird über die gebündelte <code>helper.js</code> ausgeliefert) synchronisiert die Klasse <code>active</code> und das <code>aria-current</code>-Attribut jetzt per <code>slid.bs.carousel</code>-Event korrekt auf den passenden Bullet (mehrfach nutzbar über alle <code>.googleplaces-section</code>-Instanzen).</li>
		</ul>
		<p>2.2.4</p>
		<ul>
			<li>Bugfix Backend-Formularfelder (<code>BackendHelper::form_input()</code>, <code>form_input_color_pair()</code> sowie das schreibgeschützte Textarea-Feld): Doppelte Anführungszeichen im gespeicherten Wert wurden bei der Anzeige im Backend fälschlich durch einfache Anführungszeichen ersetzt (z. B. wurde aus <code>"Adler"</code> beim Bearbeiten <code>'Adler'</code>, was beim erneuten Speichern den Wert dauerhaft verfälschte). Die Werte werden jetzt korrekt über <code>rex_escape(..., 'html_attr')</code> ausgegeben. Betrifft alle Addons, die diese Hilfsfunktionen verwenden.</li>
			<li>Barrierefreiheit: Suchergebnis-Vorschaubilder (Modul 14-1) und Dokument-Vorschaubilder (Modul 10-4) erhalten ein <code>alt</code>-Attribut; dekorative Dateityp-Icons (PDF/Datei) im Download-Modul werden für Screenreader mit <code>aria-hidden="true"</code> ausgeblendet.</li>
			<li>Bugfix Überschriften-Module 02-1 (BS4), 02-2/02-3 (BS4) sowie 02-7/02-8 (BS5): Bereits HTML-kodierte Zeichen im Überschriftentext werden vor der Ausgabe normalisiert und anschließend wie bisher escaped. Dadurch werden Eingaben mit <code>&amp;</code> im Frontend wieder korrekt als <code>&amp;</code>-Zeichen dargestellt statt als sichtbares <code>&amp;amp;</code> (analog zum bereits in 2.2.3 korrigierten Modul 02-6).</li>
		</ul>
		<p>2.2.3</p>
		<ul>
			<li>Security <code>BackendHelper::form_select()</code>: Options-Werte und Options-Texte (z. B. aus der Datenbank stammende Media-Manager-Typ-Namen in den Einstellungen) werden jetzt zentral über <code>rex_escape(..., 'html_attr')</code> bzw. <code>rex_escape()</code> escaped. Dadurch sind alle Aufrufer dieser Hilfsfunktion (auch in weiteren D2U-Addons) vor Stored-XSS in <code>&lt;select&gt;</code>-Listen geschützt.</li>
			<li>Security <code>boot.php</code> (Medienpool-Verwendungsprüfung): Der in der Warnmeldung verlinkte Template-Name wird jetzt vor der Ausgabe über <code>rex_escape()</code> escaped.</li>
			<li>Security Navigations-Klassen (<code>FrontendNavigationBS5</code>, <code>FrontendNavigationMegaMenu</code>, <code>FrontendNavigationResponsiveMultiLevel</code>, <code>FrontendNavigationSlickNav</code>, <code>FrontendNavigationSmartmenu</code>): Im Frontend ausgegebene Kategorie- und Artikelnamen sowie Sprachnamen werden jetzt durchgängig über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped (Linktext, <code>title</code>- und <code>alt</code>-Attribute, Sprachumschalter-Links). Die Sprachwechsel-URLs im Sprachmodal/Dropdown werden ebenfalls per <code>html_attr</code> escaped.</li>
			<li>Security <code>BackendHelper::form_linkfield()</code> / <code>form_linklistfield()</code>: Die im Backend angezeigten Artikelnamen werden jetzt vor der Ausgabe in das <code>value</code>-Attribut bzw. die <code>&lt;option&gt;</code>-Liste über <code>rex_escape()</code> escaped.</li>
			<li>Security Backend-Modulformulare (Eingabemasken 01-2, 01-5, 03-1, 03-4, 10-1, 10-2, 11-2, 11-5, 14-1, 12-1, 12-2): Aus der Datenbank stammende Media-Manager-Typ-Namen und Feed-Titel werden in den <code>&lt;option&gt;</code>-Listen jetzt über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped.</li>
			<li>Security Module 11-2, 11-3, 11-5 (Kontaktperson / Kontaktbereich): Im Frontend ausgegebene REX_VALUE-Inhalte (Name, Straße, Ort, Telefon, E-Mail, Überschrift, Kontakt-Linktext) sowie Medien-Titel werden jetzt durchgängig über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped. In Modul 11-3 wird die als Inline-CSS verwendete Hintergrundfarbe zusätzlich über <code>BackendHelper::sanitizeHexColor()</code> validiert.</li>
			<li>Security Modul 05-1 (Weiterleitung): Die im Backend angezeigte Debug-Ausgabe (Ziel-URL, Maschinen-/Immobilien-/Kategorie-/Artikelnamen, Zusatzparameter, Anker) wird jetzt über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped.</li>
			<li>Security Footer-Templates / CTA-Box (<code>fragments/d2u_template_cta_box.php</code>, <code>d2u_template_footer*</code>, <code>d2u_template_bs5_footer*</code>): Im Frontend ausgegebene Einstellungs-Werte (Telefon, Mobil, Fax, E-Mail, Firma, Geschäftsführer, Straße, PLZ/Ort), verlinkte Social-Media-URLs, Artikelnamen sowie Medien-Titel werden jetzt durchgängig über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped. Social-Media-Links werden zusätzlich über den neuen Helper <code>FrontendHelper::sanitizeUrl()</code> auf zulässige Schemata (<code>http</code>, <code>https</code>, schemenlose bzw. relative URLs) eingeschränkt, sodass <code>javascript:</code>- und andere gefährliche Schemata nicht mehr in das <code>href</code>-Attribut gelangen. Das HTML-Freitextfeld <code>footer_text</code> bleibt bewusst unverändert.</li>
			<li>Bugfix Modul 02-6 (Überschrift, BS5): Bereits HTML-kodierte Zeichen im Überschriftentext werden vor der Ausgabe normalisiert und anschließend wie bisher escaped. Dadurch werden Eingaben mit <code>&amp;</code> im Frontend wieder korrekt als <code>&amp;</code>-Zeichen dargestellt statt als sichtbares <code>&amp;amp;</code>.</li>
			<li>Bugfix: in den Einstellungen verwendete Medienpool Dateien für den Dark Mode werden vor dem Löschen auf Verwendung geprüft.</li>
		</ul>
		<p>2.2.2</p>
		<ul>
			<li>Bugfix zusätzliche CSS-Datei aus dem Medienpool: Bei <code>MEDIA_UPDATED</code> und <code>MEDIA_DELETED</code> prüft <code>boot.php</code> jetzt, ob die in den Einstellungen hinterlegte Custom-CSS-Datei betroffen ist. Falls ja, wird die gecachte <code>custom.css</code> im Addon-Cache gelöscht und sofort neu aufgebaut. Der Cache-Buster von <code>template.css</code> berücksichtigt diese Cache-Datei ebenfalls, sodass Browser die Styles nach einer Aktualisierung neu laden.</li>
			<li>Bugfix Templates, Fragmente und Asset-Einbindung: Stylesheets, Skripte und Medien-URLs verwenden jetzt konsistente Cache-Buster. Dynamische Endpunkte wie <code>helper.css</code>, <code>helper.js</code> und <code>template.css</code> erhalten ebenfalls einen Buster; außerdem wurden fehlende <code>type="text/css"</code>-Attribute bei Stylesheet-Links ergänzt.</li>
			<li>Security: Modul- und Template-Manager (<code>pages/modules.php</code>, <code>pages/templates.php</code>) validieren state-ändernde Aktionen jetzt über CSRF-Token; Action-Links und Formulare in <code>ModuleManager::showManagerList()</code> und <code>TemplateManager::showManagerList()</code> tragen das Token mit.</li>
			<li>Security: SQL-Injection-Härtung mittels Parameter-Binding in <code>BackendHelper::getMediapoolFilename()</code>, <code>BackendHelper::update_url_scheme()</code>, <code>Module::isModuleIDInstalled()</code>, <code>TemplateManager::getTemplatePairs()</code>, der Suchergebnisausgabe in Modul 14-1 sowie der Media-In-Use-Prüfung in <code>boot.php</code>.</li>
			<li>Security: Zusätzliche SQL-Injection-Härtung in <code>ALangHelper::getId()</code>, <code>ALangHelper::saveValue()</code>, <code>ALangHelper::uninstall()</code> und in den CronJob-Methoden <code>ACronJob::activate()</code>, <code>deactivate()</code>, <code>delete()</code>, <code>isInstalled()</code> sowie <code>save()</code>; Werte werden jetzt als Bind-Parameter übergeben statt per <code>addslashes</code>/Stringkonkatenation.</li>
			<li>Security: Hex-Farben aus den Einstellungen werden vor dem Speichern strikt validiert (#RGB / #RRGGBB / #RRGGBBAA). Zusätzlich validieren <code>FrontendHelper::generateCSSVariables()</code> und <code>FrontendHelper::applySettingsToCSS()</code> die Werte als Defense-in-Depth, damit ungültige Konfigurationen nicht in den ausgelieferten CSS-Block geraten. Neuer Helper <code>BackendHelper::sanitizeHexColor()</code>.</li>
			<li>Security Modul 14-1 (Search It Suchmodul): Suchtreffer-Ausgabe escaped jetzt Artikelnamen, URL-Titel, Mediatitel sowie verlinkte URLs durchgängig über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code>; das von search_it gelieferte <code>highlightedtext</code>-Markup bleibt unverändert.</li>
			<li>Security Module 04-1, 04-2, 04-3, 04-4 (Google Maps / OpenStreetMap): REX_VALUE-Werte für JS- und CSS-Kontexte werden jetzt strikt typisiert (Latitude/Longitude als float, Zoom/Höhe als int, Höheneinheit aus Whitelist <code>px|%|em|rem|vh|vw</code>), Map-Type aus fester Whitelist (<code>HYBRID|ROADMAP|SATELLITE|TERRAIN</code>), Google-API-Key per <code>rawurlencode</code> abgesichert, Adresse und Infotext via <code>json_encode</code> in JS-Strings eingefügt, Leaflet-Popup nutzt ebenfalls <code>json_encode</code> statt <code>addslashes</code>. Geolocation-positionColor wird vor der Ausgabe über <code>BackendHelper::sanitizeHexColor()</code> validiert.</li>
			<li>Security Modul 13-1 (Lauftext): Animationsdauer wird beim Einsetzen in den Inline-CSS-Wert strikt als positive Ganzzahl gecastet, damit kein CSS-Wert über die Eingabe eingeschleust werden kann.</li>
			<li>Security TOC-Generator (<code>boot.php addD2UHelperTOC</code>): Inhaltsverzeichnis wird jetzt durchgängig über DOM-API (<code>createElement</code>, <code>createTextNode</code>) aufgebaut statt per String-Konkatenation und <code>appendXML</code>; Überschriftentexte mit <code>&amp;</code> oder <code>&lt;</code> erzeugen damit kein fehlerhaftes XML mehr und werden korrekt escaped.</li>
			<li>Security Asset-Endpunkte (<code>helper.css</code>, <code>helper.js</code>, <code>template.css</code>, <code>custom.css</code>): Antworten setzen jetzt zusätzlich <code>X-Content-Type-Options: nosniff</code> sowie <code>Cache-Control: public, max-age=3600, must-revalidate</code> und liefern den Content-Type mit <code>charset=utf-8</code> aus, damit MIME-Sniffing unterbunden wird und Browser/Proxies die Auslieferung sauber zwischenspeichern.</li>
			<li>Security Custom-CSS-Einbindung (<code>boot.php sendD2UHelperCustomCSS</code> / <code>sendD2UHelperTemplateCSS</code>): Der in den Einstellungen hinterlegte Dateiname wird vor dem Einlesen jetzt strikt validiert (nur Mediapool-Dateinamen ohne Pfadanteile, Endung <code>.css</code>, vorhandener <code>rex_media</code>-Eintrag und Realpath-Prüfung gegen <code>rex_path::media('')</code>). Damit ist ein Auslesen beliebiger Dateien über manipulierte Konfigurationswerte ausgeschlossen.</li>
			<li>Security Module 02-1, 02-2, 02-3, 02-6, 02-7, 02-8 (Überschriften / Klapptexte): Der Überschriften-HTML-Tag wird vor der Ausgabe gegen eine Whitelist (<code>h1</code>–<code>h6</code>, <code>b</code>, <code>p</code>) geprüft, der Überschriftentext wird über <code>rex_escape()</code> escaped. Damit kann über manipulierte REX_VALUE-Inhalte kein eigener Tag oder Skript-Markup mehr eingeschleust werden.</li>
			<li>Security Module 06-2, 06-6 (IFrame einbinden): Die IFrame-URL wird vor der Ausgabe auf zulässige Schemata (<code>http</code>, <code>https</code>, schemenlose <code>//host</code> oder relative Pfade ab <code>/</code>) eingeschränkt und über <code>rex_escape()</code> ins <code>src</code>- bzw. <code>href</code>-Attribut eingefügt. Breite und Höhe werden als <code>int</code> gecastet, der <code>overflow</code>-Wert gegen die Whitelist <code>auto|scroll|hidden</code> validiert.</li>
			<li>Security Module 02-4, 02-9 (Überschrift mit Hintergrundbild und 2 Buttons): Überschriften-Tag jetzt gegen Whitelist (<code>h1</code>–<code>h6</code>, <code>b</code>, <code>p</code>) validiert; Überschrift, Button-Beschriftung sowie verlinkte URLs/Titel und das Hintergrundbild-<code>src</code> werden über <code>rex_escape()</code> escaped. Außerdem CSS-Fix: Der Wrapper bekommt <code>position: relative</code> und das Hintergrundbild wird auf volle Breite gesetzt, damit der Content-Layer korrekt über dem Bild liegt und nicht weiter oben auf der Seite gerendert wird.</li>
			<li>Security Module 12-1, 12-2 (Feeds Stream Galerie): Stream-/Item-Titel und Item-URLs aus externen Feeds werden jetzt durchgängig über <code>rex_escape(..., 'html_attr')</code> bzw. <code>rex_escape()</code> escaped (inkl. <code>data-title</code>, <code>data-footer-url</code>, <code>data-footer-text</code>, <code>data-footer</code> sowie <code>img</code>-<code>alt</code>/<code>title</code>); externe Feed-Inhalte können dadurch keinen ungewollten Markup mehr in das Galerie-Layout einschleusen.</li>
			<li>Security Module 15-1, 15-2 (Kategorie mit Liste der Unterkategorien): Kategorie-Namen und URLs werden vor der Ausgabe in <code>&lt;a href&gt;</code>, <code>title</code> und Linktext über <code>rex_escape()</code> escaped, ebenso die <code>&lt;h1&gt;</code>-Top-Kategorie-Überschrift.</li>
			<li>Security Module 03-1, 03-4 (Bild): Bild-URL, <code>alt</code>, <code>title</code> und Bildunterschrift werden über <code>rex_escape()</code> escaped.</li>
			<li>Security Module 03-2, 03-5 (Bildergalerie Lightbox): Detail- und Thumbnail-URLs sowie Medien-Titel (<code>data-title</code>, <code>alt</code>, <code>title</code>) werden über <code>rex_escape()</code> escaped; Lightbox-IDs als <code>int</code> gecastet. Im Inline-<code>onclick</code> wird der Galerie-Name jetzt JS-escaped.</li>
			<li>Security Module 03-3, 03-6 (360° Bild): Panorama-URL im Inline-Script wird über <code>rex_escape(..., 'js')</code> escaped, Viewer-IDs als <code>int</code> gecastet.</li>
			<li>Security Module 00-1 (Umbruch ganze Breite): Optionaler CSS-Klassenname aus REX_VALUE wird vor der Ausgabe über <code>rex_escape(..., 'html_attr')</code> escaped.</li>
			<li>Security Module 01-1, 01-2, 01-4, 01-5 (Texteditor / Texteditor mit Bild): Überschriften-Tag jetzt gegen Whitelist (<code>h1</code>–<code>h6</code>, <code>b</code>, <code>p</code>) validiert; Überschrift, Bild-URL, <code>alt</code>/<code>title</code>, Bildunterschrift und Link-URL werden über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped. Show-more/less-Buttontexte werden nicht mehr über <code>addslashes</code>, sondern über <code>rex_escape(..., 'js')</code> in den Inline-Script-Kontext eingefügt.</li>
			<li>Security Module 01-3, 01-6 (Texteditor in Alertbox): Alert-Typ wird gegen Bootstrap-Whitelist (<code>primary|secondary|success|danger|warning|info|light|dark</code>) validiert, Default <code>info</code>.</li>
			<li>Security Module 06-1, 06-5 (YouTube Video): YouTube-Video-ID wird vor der Verwendung in HTML-Attributen, IDs und Inline-CSS auf das sichere Zeichenset <code>[A-Za-z0-9_-]</code> beschränkt; Videotitel aus der oEmbed-Antwort wird über <code>rex_escape()</code> escaped.</li>
			<li>Security Module 06-3, 06-7 (Video Vidstack): JSON-LD-Felder <code>contentUrl</code>, <code>thumbnailUrl</code> und <code>name</code> werden jetzt durchgängig über <code>json_encode</code> serialisiert statt per String-Konkatenation, damit Server- oder Mediatitel keine ungewollten Steuerzeichen in den Strukturierte-Daten-Block einschleusen können.</li>
			<li>Security Module 10-1, 10-2 (Box mit Bild): Überschriften-Tag gegen Whitelist validiert; Bild-<code>src</code>, <code>alt</code>, <code>title</code> sowie die Spaltenbreiten als <code>int</code> escaped/gecastet.</li>
			<li>Security Module 10-3, 10-4 (Box mit Downloads): Überschrift, Download-Titel, Dateityp, Download-URL und Vorschaubild-<code>src</code> werden über <code>rex_escape()</code> bzw. <code>rex_escape(..., 'html_attr')</code> escaped.</li>
			<li>Security Modul 14-1 (Search It Suchmodul): Ähnliche-Wörter-Liste (Similar Words) escaped jetzt Wort-Text und URL der Folgesuche über <code>rex_escape()</code>.</li>
			<li>Modul 14-1 (Search It Suchmodul): Das Autocomplete-Plugin <code>$.fn.suggest</code> wurde durch eine jQuery-freie Vanilla-JS-Implementierung (<code>D2UHelperSearchSuggest.init()</code>) ersetzt. Damit funktioniert die Live-Suche auch in Templates, die kein jQuery mehr einbinden, und die Ergebnisliste escaped Server-Antworten zusätzlich gegen HTML-Injection.</li>
			<li>Bugfix Modul 02-10 (Inhaltsverzeichnis der Überschriften, BS5): Beim Aufklappen wurde das Inhaltsverzeichnis nicht angezeigt, weil die Toggle-Funktion nur den Inline-<code>style.display</code> ausgewertet hat, das initiale <code>display: none</code> aber aus dem Stylesheet kommt. Die Toggle-Funktion liest jetzt den Computed-Style und schaltet zwischen <code>block</code> und <code>none</code> um.</li>
			<li>Modul 02-9 (Überschrift mit Hintergrundbild und 2 Buttons, BS5): Eigene CSS-Klassen-Präfixe <code>d2u_helper_mod_02_9_*</code> statt der bisher mit Modul 02-4 geteilten Präfixe; verhindert versehentliche Style-Kollisionen, wenn beide Module auf einer Seite verwendet werden.</li>
			<li>BackendHelper um gemeinsame CSRF-Helfer erweitert; D2U-Addons können damit Formular-Submits sowie mutierende Backend-Links konsistent mit Token absichern.</li>
			<li>Bugfix Templates 00-2, 01-2, 02-2, 02-3, 03-3, 04-4 und 05-2: Breadcrumb-Links der BS5-Templates verwenden jetzt wieder konsistent die konfigurierte Titel-/Breadcrumb-Schriftfarbe statt später von Artikel- oder Navigations-Linkfarben überschrieben zu werden.</li>
			<li>Bugfix Templates 04-3 und 04-4 sowie Einstellungen: Die optionale News-Anbindung nutzt jetzt den neuen Namespace <code>TobiasKrais\D2UNews</code>; Paketkonflikte für d2u_news und d2u_courses wurden entsprechend angehoben.</li>
		</ul>
		<p>2.2.1</p>
		<ul>
			<li>Bugfix Templates 00-2, 01-2, 02-2, 02-3 und 03-3: Die BS5-Untermenüs übernehmen Hintergrund-, Schrift- sowie Hover-Farben jetzt wieder korrekt aus den Navigationseinstellungen.</li>
			<li>Neue Funktion BackendHelper::getFrontendLinkButton() hinzugefügt, um konsistent formatierte Frontend-Links mit externem Link-Icon zu generieren.</li>
		</ul>
		<p>2.2.0</p>
		<ul>
			<li>Neue gemeinsame Backend-Helfer und Styles für Prioritätssteuerungen in <code>rex_list</code>-Tabellen hinzugefügt, damit Addons Positionsänderungen konsistent per Hoch-/Runter-Buttons anbieten können.</li>
			<li>Bugfix Templates 00-1, 00-2, 04-1, 04-2, 04-3 und 04-4: Gebrauchtmaschinen-Subhead und Reiternavigation werden nur noch ausgegeben, wenn die d2u_machinery Erweiterung "used_machines" tatsächlich aktiv ist.</li>
		</ul>
		<p>2.1.3</p>
		<ul>
			<li>Kompatibilität d2u_machinery >=1.7.0 hergestellt; BS4-Templates enthalten den neuen Reiter "Ergaenzende Maschinen" und die BS5-Templates 00-2 / 04-4 geben keine d2u_machinery-Reiternavigation mehr selbst aus.</li>
			<li>Bugfix Modul 01-2: Auf Vanilla JS umgestellt; das globale helper.js und die Modulausgabe funktionieren jetzt auch ohne jQuery.</li>
		</ul>
		<p>2.1.2</p>
		<ul>
			<li>Bugfix: Smartmenu wurde in den Einstellungen nicht mehr als Option für die Navigation angezeigt.</li>
		</ul>
		<p>2.1.1</p>
		<ul>
			<li>Bugfix Template 03-2: Immobilienanzeigen wurden nicht korrekt dargestellt</li>
			<li>Bugfix Template 03-4: Immobilienanzeigen wurden nicht korrekt dargestellt</li>
			<li>Kompatibilität d2u_immo >=1.4.0 hergestellt.</li>
			<li>Bugfix Template 04-1: Fuer den Slogan wird bei leerem oder nur aus Leerzeichen bestehendem Artikelfeld wieder korrekt auf den in den Einstellungen hinterlegten Standard-Slogan zurueckgegriffen.</li>
			<li>Bugfix Template 04-4: Logo-/Slogan-Ausgabe im Header und Slider ueberarbeitet; doppelte Logoausgabe bei Navigation unterhalb des Sliders behoben, rechte Logoaussrichtung bei Header-Slogan ergaenzt, Slider-Vollbreite korrigiert und Slogan-Ausgabe im Slider inklusive Fallback ohne Sliderbilder sowie verbessertem Styling und Zeilenverhalten berichtigt.</li>
			<li>Bugfix Footer: .footer-title verwendet fuer die Trennlinie jetzt die konfigurierte Footer-Schriftfarbe statt footer-color-box.</li>
		</ul>
		<p>2.1.0</p>
		<ul>
			<li>Wichtige Hinweise
				<ul>
					<li>Mit der geplanten Version 3 werden alle Bootstrap-4-Module und -Templates entfernt. Bitte rechtzeitig auf die BS5-Varianten wechseln. Alle reinen BS4 Module und Templates tragen deshalb den Hinweis "deprecated".</li>
					<li>Mit der geplanten Version 3 wird nur noch Consent Manager 5.x unterstützt. Consent Manager 4.x wird dann nicht mehr unterstützt.</li>
					<li>Mit der geplanten Version 3 werden alle Module, die Plyr für die Videoausgabe verwenden, auf Vidstack umgestellt. Bitte rechtzeitig wechseln, da der Support aus den Modulen entfernt wird.</li>
					<li>Mit der geplanten Version 3 wird applySettingsToCSS() entfernt.</li>
				</ul>
			</li>
			<li>Module
				<ul>
					<li>Bootstrap 5 Modulvarianten: Für alle BS4-spezifischen Module wurden BS5-kompatible Varianten erstellt (kein jQuery, BS5 Utility-Klassen). BS4-Module erhalten den Hinweis "(BS4, deprecated)" im Namen, BS5-Module "(BS5)". Neue Module: 01-4, 01-5, 01-6, 02-6, 02-7, 02-8, 02-9, 02-10, 03-4, 03-5, 03-6, 04-3, 04-4, 06-5, 06-6, 06-7, 06-8, 10-4, 11-4, 11-5, 12-2, 15-2.</li>
					<li>Module 01-2 und 01-5 "Texteditor mit Bild und Überschrift": Überschrift kann jetzt als Fettschrift (Standard) oder als h1-h6 Überschrift ausgegeben werden. Modul umbenannt von "Fettschrift" zu "Überschrift".</li>
					<li>Module 01-2 und 01-5: Bildbreite wird im Backend ausgeblendet, wenn das Bild oberhalb oder unterhalb des Textes positioniert wird (Breite greift nur bei links/rechts).</li>
					<li>Modul 03-5 "Bildergalerie Lightbox (BS5)": Ekko Lightbox durch eigenständige Vanilla JS Lightbox ersetzt (Tastaturnavigation, Galerie-Support).</li>
					<li>Module 06-3 und 06-4: Bootstrap-4 Videomodule erkennen jetzt automatisch Vidstack oder Plyr. Vidstack wird bevorzugt, Plyr bleibt als Fallback erhalten. Die Eingabemasken passen sich an den verfügbaren Player an.</li>
					<li>Module 06-7 und 06-8: Bootstrap-5 Videomodule von Plyr auf Vidstack umgestellt. Modul 06-7 bleibt das Einzelvideo-Modul mit Suchmaschinenbeschreibung, Modul 06-8 die separate Video- / Audioliste.</li>
					<li>Modul 07-1 "JavaScript einbinden": Vereinfacht auf reines JavaScript-Textfeld (Eingabe) und reine JavaScript-Ausgabe. Spaltenbreiten und JS-Datei-Optionen entfernt. BS4 und BS5 zusammengeführt, Modul 07-2 entfernt.</li>
					<li>Neues Modul 11-3 "Kontakt-Sektion mit farbigem Hintergrund (BS5)": Kontaktbereich mit farbigem Hintergrund, Telefon, E-Mail und Kontaktformular-Link.</li>
					<li>Modul 12-2 "Feeds Stream Galerie (BS5)": Ekko Lightbox durch Vanilla JS Lightbox ersetzt.</li>
					<li>Neue Module 16-1 "Link als Button (BS4)" und 16-2 "Link als Button (BS5)": Link als Bootstrap Button (primary/secondary) mit Text sowie Linkziel (extern, Redaxo Artikel oder Medienpool-Datei).</li>
					<li>Neues Modul 17-1 "Google Places Bewertungen (BS5)": Zeigt Google Places Bewertungen als Bootstrap 5 Cards mit Sternebewertung an. Benötigt das Google Places Addon.</li>
				</ul>
			</li>
			<li>Templates
				<ul>
					<li>Bootstrap 5 Templatevarianten: Für alle 10 BS4-Templates wurden BS5-kompatible Varianten erstellt (kein jQuery, BS5 Utility-Klassen, Dark Mode, CSS Custom Properties). BS4-Templates erhalten den Hinweis "(BS4, deprecated)" im Namen, BS5-Templates "(BS5)". Neue Templates: 00-2, 01-2, 02-2, 02-3, 03-3, 03-4, 04-4, 05-2, 06-2.</li>
					<li>Neues Template 02-3 "Header Pic Template 2026 (BS5)" hinzugefügt: Basiert auf Bootstrap 5, benötigt kein jQuery.</li>
					<li>Template 03-3 "Immo Template - 2 Columns (BS5)": Bootstrap-5-Navigation vollständig integriert und gestylt, inklusive Logo-Leiste, Utility-Navigation, Suche, Sprachwahl und Dark-Mode-Toggle.</li>
					<li>Bildbasierte Header-Templates unterstützen jetzt echte Art Direction für Headerbilder: Über separate Media Manager Typen für Mobile, Tablet und Desktop werden je Breakpoint unterschiedliche Bildausschnitte per picture-Element ausgeliefert. Ab 1400px wird der allgemeine Headerbild-Typ als XXL-Stufe verwendet. Leere Breakpoint-Felder fallen ebenfalls darauf zurück. Ausgenommen sind reine Background-Image-Templates.</li>
					<li>BS5 Header Slider Templates zusammengeführt: Die drei BS5-Varianten 04-4, 04-5 und 04-6 wurden in ein einziges Template 04-4 zusammengeführt. Features (Slogan, konfigurierbare Nav-Position, News-Spalte) werden automatisch erkannt und bei Bedarf angezeigt.</li>
					<li>Bugfix Template 02-3: art_file Metainfo wird jetzt bei der Installation registriert (fehlte bisher). Templates 06-1 und 06-2 registrieren art_file nicht mehr, weil es dort nicht verwendet wird.</li>
				</ul>
			</li>
			<li>Einstellungen
				<ul>
					<li>jQuery sowie Bootstrap-4 CSS/JS werden jetzt direkt in den Templates eingebunden und nicht mehr über die Addon-Einstellungen gesteuert.</li>
					<li>Die Einstellungen "jQuery einbinden" und "Bootstrap einbinden" wurden entfernt.</li>
					<li>CSS Custom Properties (:root Variablen): Alle Templates, Module und Asset-CSS-Dateien auf CSS Variablen (var(--name)) umgestellt. FrontendHelper::generateCSSVariables() generiert den :root Block. Alte Platzhalter in externen Addons funktionieren weiterhin über applySettingsToCSS().</li>
					<li>Dark Mode Unterstützung für Bootstrap 5 Templates und Module: Neue Dark Mode Farbfelder in den Einstellungen neben den bisherigen Farben (Light ☀ / Dark ☽). Dark-Mode-Farben werden als [data-bs-theme="dark"] CSS Block ausgegeben. Toggle-Button in der BS5 Navigation mit localStorage Speicherung und prefers-color-scheme Auto-Detection.</li>
				</ul>
			</li>
			<li>Kompatibilität und Integrationen
				<ul>
					<li>Anpassungen an Search It 7.x: Search-Modul und Such-Icon nutzen jetzt die namespaced Klasse FriendsOfRedaxo\SearchIt\SearchIt sowie den neuen Autocomplete-Endpunkt search_it_autocomplete.</li>
					<li>Anpassungen an Search It >= 6.14.5: Autocomplete-Support in Suchformularen nicht mehr vom Plugin abhängig, da das Addon die Funktionalität übernimmt.</li>
				</ul>
			</li>
			<li>Sonstiges
				<ul>
					<li>Agents.md Datei hinzugefügt.</li>
				</ul>
			</li>
		</ul>
		<p>2.0.4</p>
		<ul>
			<li>Kompatibilität mit Consent Manager 5.x</li>
		</ul>
		<p>2.0.3</p>
		<ul>
			<li>Modul 01-2 "Texteditor mit Bild und Fettschrift": Text lässt sich jetzt vertikal mittig am Bild ausrichten.</li>
			<li>Minimale Redaxo Version auf 5.19.0 angehoben, da seit Version 2.0.0 eine neue Funktion daraus verwendet wird.</li>
			<li>Fehler beim Update von Version < 1.14 behoben.</li>
		</ul>
		<p>2.0.2</p>
		<ul>
			<li>Bugfix: Checkbox Template Einstellungen für Breite des Sliders wird jetzt korrekt angezeigt.</li>
			<li>Bugfix: Version beim Laden des Logos in Templates 04-x hinzugefügt.</li>
			<li>Bugfix: Module und Templates wurden beim Update nicht korrekt aktualisiert.</li>
			<li>Bugfix: waren mehrere Templates vom Typ 04-x installiert, wurden die Einstellungen mehrfach angezeigt.</li>
			<li>Template Footer: Link zum Youtube Profil hinzugefügt und Barrierefreiheit verbessert.</li>
		</ul>
		<p>2.0.1</p>
		<ul>
			<li>Modul 06-1 "YouTube Video einbinden": Gesamtes Bild kann nun zum Abspielen angeklickt werden und Autoplay nach Klick für Chrome aktiviert.</li>
			<li>Anpassungen an YForm 5.x</li>
		</ul>
		<p>2.0.0</p>
		<ul>
			<li>Folgende Klassen werden ab dieser umbenannt und die alten Klassennamen stehen nicht mehr zur Verfügung:
				<ul>
					<li><code>D2U_Helper\ACronJob</code> wird zu <code>TobiasKrais\D2UHelper\ACronJob</code>.</li>
					<li><code>D2U_Helper\ALangHelper</code> wird zu <code>TobiasKrais\D2UHelper\ALangHelper</code>.</li>
					<li><code>D2U_Helper\ITranslationHelper</code> wird zu <code>TobiasKrais\D2UHelper\ITranslationHelper</code>.</li>
					<li><code>d2u_addon_backend_helper</code> wird zu <code>TobiasKrais\D2UHelper\BackendHelper</code>.</li>
					<li><code>d2u_addon_frontend_helper</code> wird zu <code>TobiasKrais\D2UHelper\FrontendHelper</code>.</li>
					<li><code>d2u_helper_lang_helper</code> wird zu <code>TobiasKrais\D2UHelper\LangHelper</code>.</li>
					<li><code>d2u_mobile_navi</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationResponsiveMultiLevel</code>.</li>
					<li><code>d2u_mobile_navi_mega_menu</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationMegaMenu</code>.</li>
					<li><code>d2u_mobile_navi_slicknav</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationSlickNav</code>.</li>
					<li><code>d2u_mobile_navi_smartmenus</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationSmartmenu</code>.</li>
					<li><code>D2UModule</code> wird zu <code>TobiasKrais\D2UHelper\Module</code>.</li>
					<li><code>D2UModuleManager</code> wird zu <code>TobiasKrais\D2UHelper\ModuleManager</code>.</li>
					<li><code>D2UTemplate</code> wird zu <code>TobiasKrais\D2UHelper\Template</code>.</li>
					<li><code>D2UTemplateManager</code> wird zu <code>TobiasKrais\D2UHelper\TemplateManager</code>.</li>	
				</ul>
			</li>
			<li>Module unterstützen nur noch Geolocation > 2.0.</li>
			<li>Templates unterstützen nur noch Consent-Manager > 4.0</li>
			<li>Lieblingseditoren in den Einstellungen und Modulen des Addons angepasst:
				<ul>
					<li>MarkItUp Addon als Option im Lieblingseditor entfernt. Module 01-1, 02-2, 02-2, 02-3 und 10-2 wurden entsprechend angepasst.</li>
					<li>TinyMCE 4 und TinyMCE 5 Addon als Option im Lieblingseditor entfernt. Bitte statt dessen das TinyMCE Addon verwenden.</li>
					<li>CKEditor Addon als Option im Lieblingseditor entfernt. Bitte statt dessen das CKE5 Addon verwenden.</li>
					<li>Redactor 2 Addon als Option im Lieblingseditor entfernt. Bitte statt dessen das Redactor Addon verwenden.</li>
				</ul>
			</li>
			<li>Modul 00-1 "Umbruch ganze Breite" Bugfix: Zuweisung einer eigenen Klasse wurde nicht korrekt ausgewertet.</li>
			<li>Modul 05-1 "Artikelweiterleitung" Anpassungen an D2U Courses Addon Version > 3.5 vorgenommen.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Barrierefreiheit verbessert.</li>
			<li>Templates 00-1, 02-1, 03-1 und 04-x: Korrektur um Zusammenhang mit Änderung im Modul 00-1.</li>
			<li>Templates 00-1, 01-1, 02-1, 03-1, 04-x und 05-1: Verbesserungen in Bezug auf Barrierefreiheit.</li>
			<li>Facebook Icon aus Template Konfiguration entfernt. Statt dessen wird das Icon aus dem Font Awesome 6 verwendet.</li>
			<li>Links zu Google, Instagram und Linkedin in Template Konfiguration hinzugefügt.</li>
			<li>Wechsel der Icons in Modulen und Templates auf Font Aweseome 6.</li>
		</ul>
		<p>1.14.0</p>
		<ul>
			<li>Vorbereitung auf R6: Folgende Klassen werden ab Version 2 dieses Addons umbenannt. Schon jetzt stehen die neuen Klassen für die Übergangszeit zur Verfügung:
				<ul>
					<li><code>D2U_Helper\ACronJob</code> wird zu <code>TobiasKrais\D2UHelper\ACronJob</code>.</li>
					<li><code>D2U_Helper\ALangHelper</code> wird zu <code>TobiasKrais\D2UHelper\ALangHelper</code>.</li>
					<li><code>D2U_Helper\ITranslationHelper</code> wird zu <code>TobiasKrais\D2UHelper\ITranslationHelper</code>.</li>
					<li><code>d2u_addon_backend_helper</code> wird zu <code>TobiasKrais\D2UHelper\BackendHelper</code>.</li>
					<li><code>d2u_addon_frontend_helper</code> wird zu <code>TobiasKrais\D2UHelper\FrontendHelper</code>.</li>
					<li><code>d2u_helper_lang_helper</code> wird zu <code>TobiasKrais\D2UHelper\LangHelper</code>.</li>
					<li><code>d2u_mobile_navi</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationResponsiveMultiLevel</code>.</li>
					<li><code>d2u_mobile_navi_mega_menu</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationMegaMenu</code>.</li>
					<li><code>d2u_mobile_navi_slicknav</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationSlickNav</code>.</li>
					<li><code>d2u_mobile_navi_smartmenus</code> wird zu <code>TobiasKrais\D2UHelper\FrontendNavigationSmartmenu</code>.</li>
					<li><code>D2UModule</code> wird zu <code>TobiasKrais\D2UHelper\Module</code>.</li>
					<li><code>D2UModuleManager</code> wird zu <code>TobiasKrais\D2UHelper\ModuleManager</code>.</li>
					<li><code>D2UTemplate</code> wird zu <code>TobiasKrais\D2UHelper\Template</code>.</li>
					<li><code>D2UTemplateManager</code> wird zu <code>TobiasKrais\D2UHelper\TemplateManager</code>.</li>			
				</ul>
			</li>
			<li>Vorbereitung auf R6: translation_helper Plugin in Hauptaddon integriert.</li>
			<li>Modul 00-1 "Umbruch ganze Breite" Bugfix: Option Fluid Container wurde nicht korrekt ausgewertet.</li>
			<li>Modul 03-2 "Bildergalerie Ekko Lightbox" Bugfix: leeres Bild wenn gar kein Bild vorhanden war.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Unterstützt jetzt auch Youtube Shorts URLs.</li>
			<li>Modul 06-3 "Video mit Plyr einbinden": Bugfix: Einfaches ' wurde nicht korrekt kodiert. Und neue Option für Autoplay hinzugefügt.</li>
			<li>Modul 10-3 "Box mit Downloads": Fehlerhafte Darstellung korrigiert.</li>
			<li>Template 00-1, 01-1, 03-1 und 03-2: Ausgabe, dass Einstellungen fehlen im Frontend entfernt.</li>
			<li>Template 01-1, 02-1 und 03-1: Bugfix, falls Artikel Headerbild nicht einen leeren string sondern null zurückgibt.</li>
			<li>Template 04-1, 04-2 und 04-3: Cart für D2U Veranstaltungen Addon wird nur angezeigt, wenn auch Veranstaltungen vorhanden sind die gebucht werden können.</li>
		</ul>
		<p>1.13.0</p>
		<ul>
			<li>Funktion d2u_addon_backend_helper::form_imagelistfield() hinzugefügt. Dieses und andere D2U Addons verwenden künftig dieses Feld um Bilderlistenfelder im Stil von MForm darzustellen.</li>
			<li>Modul 03-2 "Bildergalerie Ekko Lightbox" nutzt neue Bilderliste Funktion.</li>
			<li>Template 00-1 "Big Header Template": Fehler bei Darstellung des Headerbildes behoben.</li>
		</ul>
		<p>1.12.4</p>
		<ul>
			<li>Modul 00-1 "Umbruch ganze Breite": Ausgabe der optionalen CSS Klasse im Backend war inkorrekt.</li>
			<li>Templates sind jetzt mit Consent Manager Addon Version > 4 kompatibel.</li>
			<li>Template 05-1 "Double Logo Template": Fehlerbehebung bei der Anzeige des Headerbildes.</li>
		</ul>
		<p>1.12.3</p>
		<ul>
			<li>Methode d2u_addon_backend_helper::getMediapoolFilename() aus dem d2u_jobs Addon ausgelagert.</li>
			<li>Templates dieses Addons funktionieren jetzt auch mit Redaxo Installationen in Unterverzeichnissen.</li>
			<li>Modul 04-2 "OpenStreetMap Karte": Unterstützt nur auch Karten des Geolocation Addons Version 2.</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)": Fehler im Spamschutz und CSRF Schutz behoben.</li>
			<li>Modul 14-1 "Search It Suchmodul": Fehler im Spamschutz und CSRF Schutz behoben.</li>
		</ul>
		<p>1.12.2</p>
		<ul>
			<li>Bugfix: Wenn das Sprog Addon nicht installiert war, wurde ein Fehler angezeigt.</li>
			<li>Bugfix: Fehler in der Logoanzeige des Footer Fragments Links, Adresse, Kontakt und Logo behoben.</li>
			<li>Modul 04-2 "OpenStreetMap Karte": Eingabefeld zum Zentrieren der Ausgabe wird optional ausgeblendet.</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)": Eingabefeld zum Zentrieren der Ausgabe wird optional ausgeblendet.</li>
		</ul>
		<p>1.12.1</p>
		<ul>
			<li>Bugfix: Fehler beim Aufruf von Nicht-HTML-Seiten behoben.</li>
			<li>Modul 01-2 "Texteditor mit Bild und Fettschrift": Bildbreite wurde im Backend nicht wie ausgewählt angezeigt.</li>
			<li>Modul 03-2 "Bildergalerie Ekko Lightbox": Bildbreite wurde im Backend nicht wie ausgewählt angezeigt.</li>
		</ul>
		<p>1.12.0</p>
		<ul>
			<li>Kompatibel mit TinyMCE Addon (Version 6).</li>
			<li>Modul 02-2 "Überschrift mit Klapptext": Icons verbessert.</li>
			<li>Modul 02-4 "Überschrift mit Hintergrundbild und 2 Buttons" hinzugefügt.</li>
			<li>Modul 02-5 "Inhaltsverzeichnis der Überschriften" hinzugefügt. Dieses Modul liest alle Überschriften aus der Seite aus und fügt ein verlinktes Inhaltsverzeichnis zu den Überschriften ein.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Cache Pfadrechte waren für PHP kleiner Version 8.1 fehlerhaft.</li>
		</ul>
		<p>1.11.0</p>
		<ul>
			<li>CTA Box Fragment wird nicht mehr mit ausgedruckt.</li>
			<li>Vendor Update <a href="https://www.smartmenus.org/" target="_blank">Smartmenus</a> von Version 1.1.1 auf 1.2.1.</li>
			<li>Vendor Update <a href="https://getbootstrap.com/docs/4.6/getting-started/download/" target="_blank">Bootstrap</a> 4.6.2 Upgrade.</li>
			<li>Modul 03-3 "360° Bild" hinzugefügt.</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)" Bestimmte Styles auf dieses Modul beschränkt.</li>
		</ul>
		<p>1.10.3</p>
		<ul>
			<li>Modul 14-1 "Search It Suchmodul": Fehlerbehebung für Sucheergebnissen mit URLs aus dem URL Addon.</li>
		</ul>
		<p>1.10.2</p>
		<ul>
			<li>Modul 03-1 "Bild": Kann jetzt auch die Breite für mittlere und kleine Bildschirme einstellen.</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)": Formularname hinzugefügt, damit mehrere Formulare auf einer Webseite mit YFrom Spamprotection funktionieren.</li>
			<li>Fragment für Suchfunktion: Formularname hinzugefügt, damit mehrere Formulare auf einer Webseite mit YFrom Spamprotection funktionieren.</li>
		</ul>
		<p>1.10.1</p>
		<ul>
			<li>Cache Pfadrechte waren fehlerhaft.</li>
			<li>Modul 01-3 "Texteditor in Alertbox" hinzugefügt.</li>
			<li>Modul 04-1 "Google Maps Karte": Bugfix Typprüfung Eingabefeld.</li>
			<li>Modul 04-2 "OpenStreetMap Karte": Bugfix Typprüfung Eingabefeld.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Cache Pfadrechte waren fehlerhaft.</li>
		</ul>
		<p>1.10.0</p>
		<ul>
			<li>PHP-CS-Fixer Code Verbesserungen.</li>
			<li>Knapp 3000 rexstan Verbesserungen.</li>
			<li>Nutzt die getTags() Methode von YRewrite 2.9. Daher nicht mehr kompatibel mit YRewrite < 2.9.0 und URL < 2.1.0.</li>
			<li>Fehler im Megamenü behoben: Elemente in der ersten Ebene ohne Untermenü waren nicht klickbar.</li>
			<li>Smartmenu: aktives Navigationselement wird mit Hover Elementen hervorgehoben.</li>
			<li>Fragment für Sprachwähler: Standardicon entfernt und Link zur Standardsprache korrigiert.</li>
			<li>Fragment für Footer/CTA Box: Telefonnummern mit 'tel:' Links versehen.</li>
			<li>Modul 04-1 "Google Maps Karte": Kann nun auch zentriert werden.</li>
			<li>Modul 04-2 "OpenStreetMap Karte": Funktioniert nun auch mit dem Geolocation, nicht nur mit OSM Proxy und kann nun auch zentriert werden.</li>
			<li>Modul 06-3 "Video mit Plyr einbinden": kann nun Informationen für Videosuchmaschinen ausgeben, wenn Vorschaubild angegeben wird.</li>
			<li>Modul 06-4 "Videoliste mit Plyr einbinden": hatte Playlist unter bestimmten Umständen nicht angezeigt.</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)" YForm Template Fehler behoben.</li>
			<li>Template 04-1, 04-2 und 04-3: Ausgabe von unnötigem Code verhindert.</li>
			<li>Template "04-3 Header Slider Template with news column" berücksichtigt nun auch, ob News in der Sprache ausgeblendet werden sollen und Fehler in der Hintergrundfarbe der Navigation korrigiert.</li>
			<li>Template "00-1 Big Header Template" Ausgabe korrigiert, wenn kein Headerbild angegeben ist.</li>
			<li>Template "99-1 Feed Template" entfernt.</li>
			<li>Templates: neuer Footer "Einfache Zeilen mit Adresse, Kontakt und Links" steht zur Verfügung.</li>
		</ul>
		<p>1.9.3</p>
		<ul>
			<li>Modul "10-2 Box mit Bild und Text": Eingabefelder besser formatiert.</li>
			<li>Templates: Einige Templates haben fälschlicherweise CSS eines anderen Templates geladen.</li>
		</ul>
		<p>1.9.2</p>
		<ul>
			<li>.github Verzeichnis aus Installer Action ausgeschlossen.</li>
			<li>Bootstrap 4.6.1 Upgrade.</li>
			<li>Updateskript und Installationsskript vereinheitlicht.</li>
			<li>Modul "06-1 - YouTube Video einbinden" Notice entfernt.</li>
			<li>Modul "11-1 - YForm Kontaktformular (DSGVO kompatibel)" Notice entfernt.</li>
			<li>Template "02-1 - Header Pic Template": Wenn Menü oberhalb des Headerbildes eingestellt war, ist Breite des Menüs nun korrigiert.</li>
			<li>Template "04-1 - Header Slider Template with Slogan": Position des Slogans kann in den Einstellungen festgelegt werden (Optionen: Slider oder Header).</li>
			<li>Template "06-1 - Paper Sheet Template" Fehler Anzeige Navigation behoben.</li>
			<li>Templates und Module: CSS Ladegeschwindigkeit von Fonts verbessert.</li>
			<li>Templates: Invalid Eingabefelder an Hauptfarben angepasst.</li>
			<li>Templates: Einige Templates erlauben nun auch ein Megamenü.</li>
			<li>Templates: Installation der Metafelder nun mit Redaxo interner Methode und nicht mehr über die Datenbank. Außerdem werden diese Metafelder bei Addon Deinstallation wieder gelöscht.</li>
			<li>Templates: Meta Tags in Fragment ausgelagert.</li>
			<li>Templates mit Slider: wird ein Media Manager Typ für den Slider ausgewählt, kann ein zweiter Typ mit gleichem Namen und der Endung _webp erstellt werden um die Bilder SEO optimiert auszugeben.</li>
			<li>CTA Box kann nun auch Redaxo Artikel verlinken, z.B. für Kontaktformular. Auf kleinen Bildschirmen ist CTA Box ab jetzt am unteren Bildschirmrand zu finden, um Text nicht zu überdecken.</li>
			<li>Sporg Sprachersetzungen für Google Analytics 4 zur Verfügung gestellt.</li>
			<li>Bugfix: Einstellungen hatten den Artikelnamen teilweise in falscher Sprache angezeigt.</li>
		</ul>
		<p>1.9.1</p>
		<ul>
			<li>Templates allgemein: Sprachmodal war nicht klickbar.</li>
			<li>Templates 05-1 und 06-1: Anpassungen an Sprachwähler.</li>
		</ul>
		<p>1.9.0</p>
		<ul>
			<li>Anpassungen an Publish Github Release to Redaxo.</li>
			<li>Unterstützt nur noch URL Addon >= 2.0.</li>
			<li>In den Einstellungen können beim Lieblingseditor nun Profile des TinyMCE 5 Addons ausgewählt werden.</li>
			<li>Modul "06-1 - YouTube Video einbinden" Kann Titel des Videos von YouTube auslesen und anzeigen lassen. Außerdem kann die Breite des für mittlere und kleine Bildschirme eingestellt werden.</li>
			<li>Bugfix: Im Übersetzungshilfe Plugin wurden Titel aus dem D2U News Addon manchmal nicht angezeigt.</li>
			<li>Bugfix: Beim Löschen von Medien die im Template verwendet werden wurde der Name der verlinkenden Quelle in der Warnmeldung nicht immer korrekt angegeben.</li>
			<li>Bugfix: 2 Warnungen auf Einstellungsseite entfernt.</li>
			<li>Templates: Farbe der Links in CTA Box an die Linkfarbe der Artikel angepasst.</li>
		</ul>
		<p>1.8.9</p>
		<ul>
			<li>Bugfix: Neuinstallation des Addons schlug fehl.</li>
			<li>Templates 04-1, 04-2 und 04-3: Sprungpunkt vom Fuß zum Kopf der Seite hinzugefügt.</li>
			<li>Templates 00-1, 01-1, 02-1, 03-1, 04-1, 04-2 und 04-3 Navigation ist jetzt Sticky und scrollt am Seitenkopf mit.</li>
		</ul>
		<p>1.8.8</p>
		<ul>
			<li>Bugfix: beim Neuinstallation wurden die Farben in den Einstellungen nicht korrekt gesetzt. Außerdem hatte das Farbfeld in den Einstellungen nicht korrekt funktioniert.</li>
			<li>Bugfix: die Option "Beim Löschen eines Mediums aus dem Medienpool prüfen, ob es in einem Template verwendet wird." in den Einstellungen funktioniert wieder korrekt.</li>
			<li>Sprog Wildcards für Übersetzungen in Modul 11-1 umbenannt.</li>
			<li>Modul "01-1 - Texteditor" mit optionalem ausklappbaren Text.</li>
			<li>Modul "01-2 - Texteditor mit Bild und Fettschrift" mit optionalem ausklappbaren Text.</li>
			<li>Modul "05-1 - Artikelweiterleitung" Weiterleitung zu Redaxo Artikel um Parameter ergänzt.</li>
			<li>Modul "06-1 - YouTube Video einbinden" Kann jetzt zentriert werden.</li>
			<li>Modul "14-1 - Search It Suchmodul" fatal error behoben</li>
			<li>Module 01-1, 02-1, 03-1, 03-2, 06-1 Spaltenbreite jetzt auch 10 Spalten.</li>
			<li>Module 00-1, 01-1, 02-1, 02-3, 03-1, 10-3, 11-1, 14-1 Eingabe jetzt mit animierten Checkboxen.</li>
			<li>Niederländische Modulübersetzungen hinzugefügt.</li>
			<li>In den Einstellungen lässt sich jetzt ein Media Manager Typ für das Headerbild in den angebotenen Templates einstellen.</li>
			<li>Templates 00-1, 01-1, 02-1, 03-1, 03-2, 05-1 und 06-1 Anpassungen an neue Einstellungen für Headerbild Typ.</li>
		</ul>
		<p>1.8.7</p>
		<ul>
			<li>Kleinere Anpassungen in den Einstellungen und der Hilfe an den R5.13 Dark Mode.</li>
			<li>Modul "10-3 Box mit Downloads": Es gibt eine neue Option die automatisch generierte Vorschaubilder anzeigen lässt.</li>
			<li>Modul "15-1 Kategorie mit Liste der Unterkategorien" berücksichtigt nun auch YCom Rechte und es kann die Anzahl anzuzeigender Ebenen ausgewählt werden.</li>
		</ul>
		<p>1.8.6</p>
		<ul>
			<li>Optionale Möglichkeit Google Analytics Code einzubinden entfernt, da Code nicht DSGVO konform eingebunden wurde.</li>
			<li>Optionale Möglichkeit Wired Minds eMetrics Code einzubinden entfernt, da Code nicht DSGVO konform eingebunden wurde.</li>
			<li>Farbwähler Feld in allen D2U Addons um HEX Textfeld ergänzt.</li>
			<li>Änderung für alle D2U Addons: Mehrfachauswahlfelder ab dieser Version als Selectpicker.</li>
			<li>Bugfix Einstellungen. Erfoderliche Felder für CTA Box wurden nicht immer angezeigt.</li>
			<li>Modul 02-1 "Überschrift". Überschriften können zentriert und mit einer kurzen Linie unterstrichen werden.</li>
			<li>Modul 02-3 "Überschrift mit Untertitel und Textfeld" hinzugefügt</li>
			<li>Modul 06-1 "YouTube Video einbinden": Leerzeichen in Video URL hatte laden des Vorschaubildes verhindert.</li>
			<li>Modul 06-3 "Video mit Plyr einbinden": Dateityp m4v hinzugefügt.</li>
			<li>Modul 12-1 "Feeds": Fehler bei Modulinstallation behoben.</li>
			<li>Neues Modul 11-2 "Box mit Kontaktinformationen".</li>
			<li>Template 03-1 CSS für Druckansicht angepasst.</li>
			<li>translation_helper Plugin: bei zu aktualisierenden Übersetzungen wurde manchmal der Name nicht angezeigt.</li>
		</ul>
		<p>1.8.5</p>
		<ul>
			<li>Methode d2u_addon_frontend_helper::getMetaTags() nutzt nun die deutlich umfangreichere Funktion getTags aus dem URL Addon anstatt der einzelnen Funktionen der D2U Addons.</li>
			<li>Stiländerung: Checkboxen in D2U Addons werden durch Schalter ersetzt.</li>
			<li>Templates 02-1, 03-1, 03-2, 04-1, 04-2 und 04-3: Position des article tags und Bootstrap Containers vereinheitlicht.</li>
			<li>Modul 00-1 "Umbruch ganze Breite": kann bei Verwendung in einem der Templates 00-1, 02-1, 04-1, 04-2 (alles einspaltige Designs)
				auch einen neuen Bootstrap Container beginnen, der auch Fluid (ganze Breite) sein kann.</li>
			<li>Modul 04-2 "OpenStreetMap Karte" Bugfix, wenn Anführungszeichen im Infotext sind.</li>
			<li>Modul 05-1 "Artikelweiterleitung" Leitet zu einer D2U Veranstaltungen Kategorie nur weiter, wenn die Kategorie auch online ist.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Unterstützt jetzt auch .../embed/... Links und entfernt überflüssige Leerzeichen.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Datenschutzhinweis jetzt am Fuß des Vorschaubildes.</li>
		</ul>
		<p>1.8.4</p>
		<ul>
			<li>Modul Modul 04-1 "Google Maps Karte" zeigt Datenschutzhinweis bevor die Karte geladen wird.</li>
			<li>Neues Modul Modul 04-2 "OpenStreetMap Karte" hinzugefügt (verwendet Leaflet 1.7.1).</li>
			<li>Modul 06-1 "YouTube Video einbinden": Warnmeldung bei fehlerhaften URLs im Backend.</li>
			<li>Templates 04-1, 04-2 und 04-3 benutzen nun einen gemeinsamen Slider als Fragment.</li>
		</ul>
		<p>1.8.3</p>
		<ul>
			<li>Spanische Übersetzungen werden nun korrekt installiert.</li>
			<li>Bootstrap 4.6.0 Upgrade und Popper und Bootstrap JS in eine Datei gebündelt.</li>
			<li>Template CSS an consent_manager 3.x angepasst.</li>
			<li>Template Installation Empfehlung für emailobfuscator Addon entfernt.</li>
			<li>Templates 00-1, 01-1, 03-1, 03-2, 04-1, 04-2, 04-3 und 05-1: meta base Tag entfernt.</li>
			<li>Templates 00-1, 01-1, 02-1, 03-1, 04-1, 04-2, 04-3, 05-1 und 06-1: in den Einstellungen kann festgelegt werden, ob am rechten Seitenrand eine CTA / Kontakt Box eingeblendet werden soll.</li>
			<li>Templates 00-1, 01-1, 02-1, 03-1, 04-1, 04-2 und 04-3 benutzen nun die selbe Navigationsleiste aus einem neuen Fragment.</li>
			<li>Module 01-1, 01-2, 02-2, 03-1, 03-2, 10-2 und 13-1 wurden um Dateityp WebP ergänzt und bei Textfeldern Tabluatoren in der Eingabe entfernt.</li>
			<li>Modul "07-1 JavaScript einbinden" hinzugefügt.</li>
			<li>Modul "06-2 IFrame einbinden": die Breite des Blocks kann nun ausgewählt werden.</li>
			<li>Upgrade Smartmenu auf Version 1.1.1.</li>
		</ul>
		<p>1.8.2</p>
		<ul>
			<li>CSS Fehler behoben der Detailbilder im Modul 03-2 "Bildergalerie Ekko Lightbox" zu klein gemacht hatte.</li>
		</ul>
		<p>1.8.1</p>
		<ul>
			<li>ACHTUNG: Wenn bisher das Addon iwcc und ein Template aus diesem Addon verwendet wurde:
				bitte nach Update das den Nachfolger des iwcc Addons consent_manager installieren und dessen Einstellungen importieren.</li>
			<li>Templates: Bugfix im Cookie Hinweis im Footer.</li>
			<li>Template "02-1 Header Pic Template" CSS Fehler bezüglich der Breite der Navigation behoben.</li>
			<li>Template "04-3 Header Slider Template with news column" Darstellungsfehler von Navigation oben ist behoben.</li>
			<li>Templates unterstützen jetzt alle das consent_manager Addon und binden es sobald es aktiviert ist.</li>
			<li>Modul 06-1 "YouTube Video einbinden": Unterstützt jetzt auch youtu.be Links.</li>
			<li>Modul 06-3 "Video mit Plyr einbinden": Position Stummschalten Button korrigiert.</li>
			<li>Modul 06-4 "Videoliste mit Plyr einbinden": Position Stummschalten Button korrigiert.</li>
		</ul>
		<p>1.8.0</p>
		<ul>
			<li>ACHTUNG: wenn Templates aus diesem Addon verwendet werden, müssen nach dem Update die Einstellungen überarbeitet werden.
				Sofern das verwendete Template einen Footer mit Links hat, kann nun der Stil in den Einstellungen ausgewählt werden.</li>
			<li>Templates: alle Templates auf Mehrsprachigkeit erweitert. Neben der Navigation wird ein Sprachwähler angeboten.</li>
			<li>Templates: alle Templates um ein Icon für die Seitensuche erweitert, wenn das Addon search_it installiert und in den Einstellungen der Artikel mit der Suche hinterlegt ist.</li>
			<li>Templates Bugfix: beim Aufheben einer Verknüpfung eines Templates wurde der Template Key nicht gelöscht.</li>
			<li>Templates: Einstellungen für Templates Footer vereinheitlicht. Folgende Einstellungen wurden umbenannt:<br>
				template_02_1_footer_text => footer_text<br>
				template_04_1_footer_logo => footer_logo<br>
				template_04_2_facebook_icon => footer_facebook_icon<br>
				template_04_2_facebook_link => footer_facebook_link<br>
				template_05_1_footer_text => footer_text</li>
			<li>Modul 01-2 "Texteditor mit Bild und Fettschrift" Bildtitel kann optional angezeigt werden.</li>
			<li>Modul 03-1 "Bild" Bildtitel kann optional angezeigt werden.</li>
			<li>Modul 03-2 "Bildergalerie Ekko Lightbox" ermöglicht nun auch nur 2 Bilder und 1 Bild pro Zeile. Bilder werden nun auch lazy geladen.</li>
			<li>Modul 06-1 "YouTube Video einbinden": im Browser werden Daten von Youtube erst nach Zustimmung heruntergeladen. Falls nach dem Upate des Moduls keine Vorschaubilder des Videos gezeigt weden muss die von YRewirte zur Verfügung gestellt .htaccess Datei aktualisiert werden.</li>
			<li>Neues Modul 06-3 "Video mit Plyr einbinden" Modul zur Einbindung von Videos mit dem Plyr Addon.</li>
			<li>Neues Modul 06-4 "Videoliste mit Plyr einbinden" Modul zur Einbindung von MP4 Videolistens mit dem Plyr Addon.</li>
			<li>Modul 11-1 "YForm Kontaktformular": wenn Addon yform_spam_protection installiert ist, wird es verwendet.</li>
			<li>Modul 14-1 "Search It Suchmodul": Bugfix - Dokumente aus dem Medienpool wurden nicht angezeigt, wenn kein YCom installiert war.<br>
				Außerdem: Autofokus des Suchfeldes und Sprunganker zu den Suchergebnissen.<br>
				Und: Wenn das Addon yform_spam_protection installiert ist, wird es zur Spamabwehr genutzt.<br>
				Und: es werden maximal 10 ähnliche Begriffe ausgegeben.</li>
			<li>Neues Modul "15-1 Kategorie mit Liste der Unterkategorien".</li>
			<li>Module 01-2, 03-1, 03-2, 05-1, 06-3, 06-4, 10-1, 10-2 und 10-3: Bugfix Typeneinschränkungen der Eingabefelder hatte nicht funktioniert.</li>
			<li>Alle Module mit Medienfeldern: Fehler bei der Typebeschränkung von Medienfeldern behoben.</li>
			<li>Notices beim Speichern der Einstellungen entfernt.</li>
			<li>Menüs die das Addon zur Verfügung stellt prüft nun die angezeigten Artikel auf YCom Benutzerrechte und zeigt sie nur an, wenn die Rechte vorhanden sind.</li>
			<li>Bootstrap 4.5.3 Upgrade.</li>
		</ul>
		<p>1.7.0</p>
		<ul>
			<li>TinyMCE 5 als Lieblingseditor hinzugefügt.</li>
			<li>Benötigt Redaxo >= 5.10, da die neue Klasse rex_version und das neue key Feld in der Modultabelle verwendet wird.</li>
			<li>Hilfsklassen für URL 2 Addon auf aktuelle Git Version angepasst.</li>
			<li>d2u_addon_frontend_helper::getBreadcrumbs() gibt für die Startseite kein Breadcrumb mehr zurück.</li>
			<li>Update Ekko Lightbox to version <a href="https://github.com/ashleydw/lightbox/releases/tag/v5.4.0-rc2">5.4.0-rc2</a>.</li>
			<li>Bootstrap 4.5.0 Upgrade.</li>
			<li>Popper Upgrade auf Version 1.16.0.</li>
			<li>JQuery 3.5.1 Upgrade - ab dieser Version liefert das Addon keine eigene jQuery mehr mit aus, sondern bindet die schon mit Redaxo ausgelieferte Version ein.</li>
			<li>Spanische Frontend Übersetzungen für Modulausgabe hinzugefügt.</li>
			<li>Wenn Google Analytics in den Einstellungen aktiviert ist wird der Google Code nicht ausgegeben, wenn search_it die Seite zur Indexierung aufruft.</li>
			<li>Prüft vor dem Löschen eines Bildes ob es in einem Redaxo Template verwendet wird.</li>
			<li>Template Installation Empfehlung für email_obfuscator auf emailobfuscator Addon geändert.</li>
			<li>Modul 02-1 "Überschrift". Überschriften werden mit einer eigenen Klasse ihres Grades versehen (z.B. mit der Klasse "h1" oder "h2").</li>
			<li>Modul 03-1 "Bild" gibt Bild nur noch aus, wenn es auch im Medienpool vorhanden ist.</li>
			<li>Modul 04-1 "Google Maps" PHP Warnung in Moduleingab behoben.</li>
			<li>Modul 05-1 "Artikelweiterleitung" beherrscht nun auch Weiterleitungen zu Kategorien des D2U Veranstaltungen Addons.</li>
			<li>Modul 06-1 "YouTube Video einbinden" auf youtube-nocookie.com umgestellt.</li>
			<li>Modul 11-1 "YForm Kontaktformular": Übersetzungsfehler korrigiert und an YForm 3.4 angepasst.</li>
			<li>Modul 12-1 "YFeed Stream Galerie" auf das Addon Feeds aktualisiert. Neuer Name: "Feeds Stream Galerie".</li>
			<li>Modul 13-1 "Lauftext": Anzahl Sekunden in der der Lauftext durchlaufen soll kann eingestellt werden.</li>
			<li>Modul 14-1 "Search It Suchmodul" hinzugefügt.</li>
			<li>Bei Slider Templates 04-1 bis 04-3 ragt der Sliderhintergrund bei wenig Seiteninhalt nicht mehr über den Footer hinaus.</li>
			<li>Template "04-1 Header Slider Template with Slogan" bindet Cookie Gedöns Dialog ein, wenn das Addon installiert ist.</li>
			<li>Template "04-1 Header Slider Template with Slogan" verwendet Dropdown Menü als Sprachwähler, wenn mehr als 2 Sprachen online sind.</li>
			<li>Template "04-2 Header Slider Template" Notice entfernt. Außerdem kann ein eigenes Logo für den Footer festgelegt werden, das auf schmalen Bildschirmen unterhalb der Footer Links dargestellt wird.</li>
		</ul>
		<p>1.6.1</p>
		<ul>
			<li><b>ACHTUNG</b>: YRewrite Schema für russische und chinesische URLs entfernt. Statt dessen bitte das Addon <b>"YRewrite Scheme"</b> verwenden. Dort in den Einstellungen als Suffix "/" und als Schema "Standard" verwenden um die gleichen URLs zu generieren.</li>
			<li>Bootstrap 4.4.1 Upgrade.</li>
			<li>Backend: Hilfe Tab ist jetzt rechts ausgerichtet.</li>
			<li>Performance Verbesserungen wenn ein D2U Addon den Cache des URL Addons neu generiert hat.</li>
			<li>Template "01-1 Side Picture Template" Ansicht auf kleinen Bildschirmen optimiert.</li>
			<li>Modul 11-1 "YForm Kontaktformular": Fehler bei Installation behoben, wenn YForm Addon nicht aktiviert war.</li>
			<li>Modul 11-1 "YForm Kontaktformular": Honeypot als zusätzliche Spamschutzmaßnahme hinzugefügt.</li>
			<li>Modul 10-3 "Box mit Downloads": die Breite kann nun personalisiert werden.</li>
			<li>Modul 03-2 "Ekkolightbox Galerie" hat jetzt einen Abstand ober- und unterhalb der Bildervorschau, was vor allem für die mobile Ansicht wichtig war.</li>
		</ul>
		<p>1.6.0</p>
		<ul>
			<li>WiredMinds eMetrics Tracking Option (siehe Einstellungen) auf aktuellen WiredMinds LeadLab Tracking Account Code aktualisiert.</li>
			<li>Rewrite Schema für URL Encoded URLs verbessert (ACHTUNG: URL Kodierte URLs werden nur noch in Kleinbuchstaben ausgegeben).</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)" auf YForm E-Mail-Template umgestellt, damit "Antworten an" Feld benutzt werden kann.</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)" kann nun die Breite bestimmt werden.</li>
			<li>JQuery Update 3.4.1.</li>
			<li>Smartmenus Version 1.1.0 als Navigation zur Verfügung gestellt (<a href="https://www.smartmenus.org/">https://www.smartmenus.org/</a>).</li>
			<li>Templates mit Resonsive Multilevel Menu auf Smartmenu umgestellt (Ausnahme: Immo Template), da Google Probleme mit der Nutzerfreundlichkeit feststellte.</li>
			<li>Template 02-1, 04-1, 04-2 und 04-3 Detailverbesserungen.</li>
			<li>Template 06-1 "Paper Sheet Template" hinzugefügt.</li>
			<li>Doku Templates mit Beispielseiten versehen und eine FAQ hinzugefügt.</li>
		</ul>
		<p>1.5.8</p>
		<ul>
			<li>Template 04-3 "Header Slider Template with Slogan" hinzugefügt.</li>
			<li>Template 00-1, 04-1, 04-2 und 04-3 bei Verwendung des D2U Veranstaltungen Addon: Anzahl Kurse wird im Warenkorb angezeigt.</li>
			<li>Templates mit URL Addon 2.x kompatibel gemacht.</li>
			<li>Methoden fürs Frontend zur Verfügung gestellt um vom URL Addon Versionsunabhängig den Namespace und die Dataset ID zu ermitteln.</li>
			<li>Modul "02-2 Überschrift mit Klapptext": Formate Überschrift um "Fett" und "Absatz" ergänzt.</li>
			<li>Bugfix Modul "10-3 Box mit Download": Anpassungen an media_auth Plugin von YCom.</li>
			<li>Bugfix Modul "05-1 Artikelweiterleitung": Fehler bei Verwendung des D2U Immo Addons behoben.</li>
		</ul>
		<p>1.5.7</p>
		<ul>
			<li>Verbesserung Templates: Mobile Navi wurde von Google manchmals als nicht mobiloptimiert bemängelt.</li>
			<li>Verbesserung Templates: Bildhöhe per default auf "auto" geändert.</li>
			<li>Verbesserung Templates: YRewrite Multidomain support.</li>
			<li>Bugfix Modul "02-2 Überschrift mit Klapptext": JQuery Effekt geändert, damit es auch im Safari funktioniert.</li>
			<li>Bugfix Modul "05-1 Artikelweiterleitung": nach Klick auf Link im Backend wurde beim editieren die Standardsprache editiert.</li>
			<li>Bugfix Modul "05-2 Artikel aus anderer Sprache übernehmen": aktuelle Sprache steht nicht mehr in der Auswahlliste zur Verfügung.</li>
			<li>Bugfix Template "05-1 Double Logo Template".</li>
			<li>Popper auf Version 1.14.7 aktualisiert.</li>
			<li>Bootstrap auf Version 4.3.1 aktualisiert.</li>
			<li>Im optionalen YRewrite Schema werden nun HTML Tags im zu normalisierenden Text entfernt.</li>
		</ul>
		<p>1.5.6</p>
		<ul>
			<li>Möglicher Fehler in boot.php beim Senden von CSS Daeien entfernt.</li>
			<li>Modul 11-1 "YForm Kontaktformular" an YForm 3 angepasst.</li>
			<li>Template 05-1 "Double Logo Template" hinzugefügt.</li>
		</ul>
		<p>1.5.5</p>
		<ul>
			<li>JS Methode zum Ausblenden von Sprachübersetzungen in kommenden Versionen von D2U Addons hinzugefügt.</li>
			<li>Readme um Hinweis zum Impressum in Templates ergänzt.</li>
			<li>Template 03-2 "Immo Window Advertising Template" an D2U Immo 1.0.8 angepasst.</li>
		</ul>
		<p>1.5.4</p>
		<ul>
			<li>Popper auf Version 1.14.6 aktualisiert.</li>
			<li>Bootstrap auf Version 4.2.1 aktualisiert.</li>
			<li>Methode D2UModule::isModuleIDInstalled() hinzugefügt.</li>
			<li>Modul 04-1 "Google Maps" Geocoding im Modul hinzugefügt.</li>
			<li>Template D2U ID 02-2 in 04-2 geändert.</li>
			<li>Template 04-1 "Header Slider Template with Slogan" hinzugefügt.</li>
		</ul>
		<p>1.5.3</p>
		<ul>
			<li>Bugfix: Deaktiviertes Addon zu deinstallieren führte zu fatal error.</li>
			<li>d2u_mobile_navi und d2u_mobile_navi_slicknav Klassen für die Navigation beinhalten jetzt das title Attribut bei Links.</li>
			<li>Bugfix d2u_mobile_navi::getResponsiveMultiLevelDesktopMenu(): Menü konnte auf großen Bildschirmen trotz Einstellung nicht ausgeblendet werden.</li>
			<li>Alle Module: Backend Eingabefelder Style Redaxo konform gestaltet und unnötige Felder ausgeblendet.</li>
			<li>Modul 13-1 "Lauftext" hinzugefügt.</li>
			<li>Modul 11-2 "YForm Kontaktformular": Einrückung des Textes bei Checkboxen verbessert.</li>
			<li>Modul 04-1 "Google Maps" Geocoding Link erneuert.</li>
			<li>Modul 03-2 "Ekkolightbox Galerie" hat jetzt Option wie viele Bilder pro Reihe dargestellt werden sollen.</li>
			<li>Modul 02-2 "Überschrift mit Klapptext" hinzugefügt.</li>
			<li>Modul 01-2 "Texteditor mit Bild und Fettschrift" kann Bild nun auch 6 Spalten breit einbinden.</li>
		</ul>
		<p>1.5.2</p>
		<ul>
			<li>Bugfix: Deaktiviertes Addon zu deinstallieren führte zu fatal error.</li>
			<li>In den Einstellungen gibt es jetzt eine Option, eigene Übersetzungen in SProg dauerhaft zu erhalten.</li>
		</ul>
		<p>1.5.1</p>
		<ul>
			<li>Usability Modul 11-1 verbessert.</li>
			<li>Sliderbilder, die im Template 02-2 verwendet werden können nun nicht mehr aus dem Medienpool gelöscht werden.</li>
			<li>Template 02-2 zeigt bei installiertem D2U Veranstaltungen Addon einen Warenkorb neben den Breadcrumbs. Bei diesen wurde ein Fehler behoben.</li>
			<li>Breite des Logobereiches in Template 02-1 auf die ganze Breite erweitert. Einschränkungen müssen im Custom CSS hinterlegt werden.</li>
			<li>Eingabe der Module 02-1 und 06-2 optisch verbessert.</li>
			<li>Bugfix d2u_addon_frontend_helper::getAlternateURLs()</li>
			<li>Bugfix d2u_addon_frontend_helper::getBreadcrumbs() nun auch mit D2U Jobs Unterstützung</li>
			<li>Pflichtfelder im Backend werden nur noch markiert, wenn Eingabe fehlt oder inkorrekt ist.</li>
		</ul>
		<p>1.5.0</p>
		<ul>
			<li>Einige von anderen abhängige Einstellungen werden ausgeblendet wenn sie nicht relevant sind.</li>
			<li>Modul "12-1 YFeed Stream Galerie" hinzugefügt. Voraussetzung ist aber dieser Pull Request: https://github.com/yakamara/redaxo_yfeed/pull/68</li>
			<li>Modul "06-1 YouTube Video einbinden" fügt jetzt einen 15px Abstand unterhalb des Videos ein und kann nun 8 Spalten breit sein.</li>
			<li>Wenn in den Einstellungen die Option zum Automatischen hinzufügen von Bootstrap und JQuery aktiviert ist, gab es bisher keine Möglichkeit einzelne Templates auszunehmen. Das ist jetzt möglich, wenn im body Tag die Klasse 'prevent_d2u_helper_styles' hinzugefügt wird.</li>
			<li>Modul "01-1 Texteditor" Jetzt auch 9 von 12 Spalten auswählbar.</li>
			<li>Modul "01-2 Texteditor mit Bild und Fettschrift" bindet Bilder rechts und unterhalb vom Text ein. Außerdem können Bild und Überschrift nun verlinkt werden.</li>
			<li>Modul "03-1 Bild" bindet Bilder jetzt auch im Original ein.</li>
			<li>Übersetzungshilfe in Plugin ausgelagert.</li>
			<li>Lieblingseditor unterstützt nun CKEditor 5 mitsamt einzelnen Profilen und Profile des CKEditor (ab kommender Version 4.9.3).</li>
			<li>Slicknav als weitere Navigation hinzugefügt (Version 1.0.10, https://github.com/ComputerWolf/SlickNav).</li>
			<li>JQuery und Bootstrap 4 können jetzt getrennt voneinander eingebunden werden.</li>
		</ul>
		<p>1.4.7</p>
		<ul>
			<li>Bootstrap 4.1.3 upgrade.</li>
			<li>Template 00-1 bis 02-2: Meta Tags vereinheitlicht - mehr D2U Addons untersützt.</li>
			<li>Template 00-1 bis 02-2: Breadcrumbs um D2U Kurse Addon ergänzt und Ausblenden von Breadcrumbs auf der Startseite.</li>
			<li>Bugfix: Textarea Attributkonflikt Required und UseWYSIWYG: Required wird nicht mehr gesetzt wenn UseWYSIWYG gefordert ist.</li>
			<li>Bugfix: backend helper für textarea Feld ersetzt " durch '.</li>
			<li>Verhindert das Löschen von Impressum und Datenschutzerklärung solange sie in den Addoneinstellungen angegeben sind.</li>
			<li>Module 05-1 Artikelweiterleitung: Option zur Weiterleitung zu Datei im Medienpool hinzugefügt.</li>
			<li>Template 00-1: Warenkorbsymbol hinzugefügt wenn D2U Veranstaltungen Addon installiert ist.</li>
			<li>Template 00-1: Darstellung der Sprachauswahl auf kleinen Bildschirmen verbessert.</li>
			<li>Template 00-1: Pfeil bei Verwendung des Maschinenaddons statt Grafik durch CSS ersetzt.</li>
			<li>Template 02-2: Pfeil bei Verwendung des Maschinenaddons statt Grafik durch CSS ersetzt.</li>
			<li>Template 02-2: Facebook Link öffnet jetzt in neuem Fenster.</li>
		</ul>
		<p>1.4.6</p>
		<ul>
			<li>Neue Einstellung für Im Multilevel Menü: im Untermenü beim ersten Punkt der Artikelname angezeigen lassen anstatt den Kategorienamen zu wiederholen.</li>
			<li>Dem Mutltilevel Menu wurden bei Hovereffekten für die Darstellung Transitions hinzugefügt.</li>
			<li>Anpassungen an Redaxo 5.6 (Hintergrund: https://github.com/redaxo/redaxo/pull/1827)</li>
			<li>Modul 11-1 eine Zeitsperre als Spamschutz hinzugefügt.</li>
			<li>Module Autoupdate Fehler behoben.</li>
		</ul>
		<p>1.4.5</p>
		<ul>
			<li>Modul 11-1 Kontaktformular: Hinweis zum Datenschutz jetzt optional.</li>
			<li>Modul 05-1 Artikelweiterleitung: Bugfix wenn Artikel auf den weitergeleitet werden soll gelöscht wurde.</li>
			<li>Übersetzung für Modul 11-1 in Französisch, Russisch und Chinesisch hinzugefügt.</li>
			<li>Google Fonts aus Templates entfernt (nachladen von Fonts ohne vorherige Zustimmung wurde abgemahnt).</li>
		</ul>
		<p>1.4.4</p>
		<ul>
			<li>Anpassungen an D2U News Version >= 1.1.0 (Namespace hinzugefügt).</li>
			<li>Modul 11-1 "YForm Kontaktformular (DSGVO kompatibel)" hinzugefügt.</li>
			<li>Bootstrap 4.1.1 upgrade.</li>
		</ul>
		<p>1.4.3</p>
		<ul>
			<li>Übersetzungen für Name und Kategorie aus anderen Addons in dieses Addon verschoben.</li>
			<li>+++LINK_PRIVACY_POLICY+++ wird durch den in den Einstellungen hinterlegten Artikellink per Outputfilter ersetzt.</li>
			<li>+++LINK_IMPRESS+++ wird durch den in den Einstellungen hinterlegten Artikellink per Outputfilter ersetzt.</li>
		</ul>
		<p>1.4.2</p>
		<ul>
			<li>Impressum Link zu Einstellungen hinzugefügt.</li>
		</ul>
		<p>1.4.1</p>
		<ul>
			<li>CSS aus den Templates in die Module verlagert.</li>
			<li>Anpassungen EU DSGVO für andere D2U Addon. Bitte Einstellungen anpassen.</li>
			<li>Tempaltes: Navigation markiert aktuell ausgewähltes Element.</li>
			<li>Bugfix: Falsche Fehlermeldung bei Templateinstallation entfernt.</li>
			<li>Templates: Farbe Links der Überschrift angeglichen.</li>
			<li>Backend: Farbwähler werden besser dargestellt.</li>
			<li>Upgrade Bootstrap 4.1.0.</li>
		</ul>
		<p>1.4.0</p>
		<ul>
			<li>Modul und JS Cache aktiviert.</li>
			<li>Wenn Modul CSS nachgeladen werden soll, wird es nicht nur für
				Module des D2U Helper Addons nachgeladen, sondern von allen D2U Addons.</li>
			<li>Bei Modulinstallation wird in der Zuordnungsliste nur noch Module
				angezeigt, die keinem Modul - auch Zuordnungen aus anderen D2U Addons - zugeordnet sind.</li>
			<li>Paarung von installierten Modulen / Templates kann wieder aufgehoben werden.</li>
			<li>Bugfix: Lieblingseditor nun auch wählbar wenn nur eine Sprache vorhanden ist.</li>
			<li>Module 01-x jetzt mit Lieblingseditor.</li>
			<li>WiredMinds eMetrics Trackingcode kann automatisiert hinzugefügt werden.</li>
		</ul>
		<p>1.3.2</p>
		<ul>
			<li>Automatisches Modulupdate für D2U Addon Module wird ab kommender Version wieder funktionieren.</li>
			<li>Navigation beinhaltet nun auch Maschinen und Kategorien aus D2U Maschinen Addon.</li>
			<li>Header Slider Template hinzugefügt</li>
			<li>JQuery Update 3.3.1.</li>
			<li>Auswahl des Lieblings WYSIWYG Editors.</li>
			<li>Template 03-1 Fehler beim Drucken an Bootstrap 4.0.0 angepasst.</li>
			<li>Template 01-1 Sprachwahl berücksichtigt jetzt auch Kategorien des D2U Maschinen Addons.</li>
			<li>Favicons werden in Templates nur eingebunden wenn sie im Medienpool existieren.</li>
		</ul>
		<p>1.3.1</p>
		<ul>
			<li>Template 00-1 Bugfix falls Maschinen Addon verwendet wird.</li>
			<li>Modul 02-1 (Überschrift) verbessert.</li>
			<li>Modul 03-2 (Ekko Lightbox) verbessert.</li>
			<li>Für Template 02-1 kann die Navigation in den Einstellungen auch oberhalb des Headerbildes gesetzt werden.</li>
			<li>Update bootstrap 4.</li>
			<li>Update Ekko Lightbox to version 5.3.</li>
			<li>Backendsprache Englisch hinzugefügt.</li>
			<li>Module 10-3 Box mit Downloads prüft Dokumentenrechte, falls ycom/media_auth installiert ist.</li>
		</ul>
		<p>1.3.0</p>
		<ul>
			<li>Übersetzungshilfe für Inhalte von D2U Addons hinzugefügt.</li>
			<li>Schwerer Fehler in Backend Helper behoben, wenn versteckte Felder Arrays übermitteln sollen.</li>
			<li>Option für URL Encoding als Schema Option für YRewrite hinzugefügt.</li>
		</ul>
		<p>1.2.4</p>
		<ul>
			<li>Default Lang Einstellung D2U Addon übergreifend gemacht.</li>
			<li>Bugfix wenn Standardsprache gelöscht wird.</li>
		</ul>
		<p>1.2.3</p>
		<ul>
			<li>Bessere Anpassungen Templates an URL Addon Version 1.0.0beta5.</li>
			<li>Mehrsprachige Templates: Icon in Spracheinstellungen konfigurierbar.</li>
		</ul>
		<p>1.2.2</p>
		<ul>
			<li>Update bootstrap 4 beta.</li>
			<li>Update Ekko Lightbox to version 5.2.</li>
		</ul>
		<p>1.2.1</p>
		<ul>
			<li>Modul "Artikelweiterleitung" kann nun zu beliebigen externen URLs und zu Maschinen,
				Branchen und Gebrauchtmaschinen aus dem D2U Maschinen Addon weiterleiten.
				Auch zu Immobilien aus dem D2U Immo Addon.</li>
			<li>Backendfelder durch eine ID ansprechbar um sie ausblenden zu können.</li>
		</ul>
		<p>1.2</p>
		<ul>
			<li>Module "Box mit Überschrift und Bild" hinzugefügt.</li>
			<li>Bugfix: Hintergrundfarbe bei Box wird wieder angewandt.</li>
			<li>Template: "Side Picture" und "Header Pic" Template hinzugefügt.</li>
			<li>Template: "Feed Generator" Template zum generieren von RSS, ATOM und anderen Feeds hinzugefügt.</li>
			<li>Templates: Breadcrumbs in Einstellungen ausblendbar.</li>
			<li>Google Analytics automatisch hinzufügbar.</li>
			<li>Verbesserter Installationsmodus für Templates und Module.</li>
			<li>Bugfix: wenn bei einer neuen Installation noch keine Artikel angelegt wurden.</li>
			<li>Bugfix: Ekko Lightbox bei mehrfach eingesetztem Modul wurde Lightbox mehrfach geöffnet.</li>
			<li>Ekko Lightbox hat jetzt vordefinierten Image Type d2u_helper_gallery_thumb und d2u_helper_gallery_detail.</li>
			<li>Update JQuery to 3.2.1.</li>
			<li>Für vorgefertige Templates können jetzt eigene CSS Dateien eingebunden werden.</li>
		</ul>
		<p>1.1.2</p>
		<ul>
			<li>Methode zum aktualisieren von URL Schemata hinzugefügt.</li>
			<li>Update Bootstrap to alpha-6.</li>
			<li>Update Ekko Lightbox to 5.1.1.</li>
			<li>Update Module und Template während Addonupdate bei aktiviertem Autoupdate.</li>
		</ul>
		<p>1.1.1</p>
		<ul>
			<li>Farbbug bei weißem Menühintergrund behoben</li>
		</ul>
		<p>1.1.0</p>
		<ul>
			<li>Templates hinzugefügt</li>
			<li>Farbeinstellungen erweitert</li>
			<li>Responisive MultiLevel Menü hinzugefügt</li>
		</ul>
		<p>1.0.2</p>
		<ul>
			<li>Bugfix: automatisches Modul Update während Addon Update sollte nun funktionieren.</li>
		</ul>
		<p>1.0.1</p>
		<ul>
			<li>Bugfix: Google Maps Modul</li>
		</ul>
		<p>1.0.0</p>
		<ul>
			<li>Module mit Autoupdate hinzugefügt</li>
		</ul>
	</div>
</div>