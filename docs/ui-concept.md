# UI-Konzept (Darkmode, „PlayHub“-Brand)

## Designprinzipien
- Farbpalette: Hintergrund #0f0f0f, Karten #1a1a1a, Akzent #ff9900, Text hell (#f5f5f5 / #b3b3b3).
- Typografie: Systemschrift ("Inter", "Segoe UI", sans-serif), große Headings, kompakte Metadatenzeilen.
- Interaktionen: klare CTAs mit Akzentfarbe, Hover-States mit weichen Schatten, Fokusrahmen für Tastaturnavigation.
- Layout: Maximalbreite 1200px, Grid für Cards, Sticky Header mit Suche und Warenkorb, off-canvas Navigation für Mobil.

## Seiten
### Storefront
- Hero-Bereich mit Highlight-Spiel (Titel, kurzer Pitch, CTA „Jetzt entdecken“).
- Grid für „Top-Seller“, „Neuheiten“, „Angebote“. Karten mit Cover-URL, Titel, Preis, Rabatt-Badge.
- Filter-Leiste: Kategorien (Dropdown), Tags (Chips), Sortierung (Beliebtheit, Preis, Release).

### Spiel-Detailseite
- Header mit Cover-URL-Hintergrund, rechts Preiskarte (Preis, Rabatt, Add-to-Cart).
- Tabs: Beschreibung, Systemanforderungen, Reviews.
- Review-Sektion: Sterne-Rating, „Verifizierter Kauf“-Badge, Report-Button.
- Sidebar: Kategorien/Tags, Release-Datum, USK/PEGI, Plattformen.

### Login/Registrierung
- Zentrierte Karte mit Logo und Formular (E-Mail/Passwort, Passwort-Reset-Link).
- Registrierung: Checkbox für AGB/Datenschutz, Passwort-Policy-Hinweis.

### Profil
- Header mit Avatar (URL), Display-Name, Badges.
- Tabs: „Bibliothek“, „Freunde“, „Aktivität“ (letzte Reviews, Spielzeit-Trends).
- Privacy-Schalter (öffentlich/privat), Social-Links (Liste von URLs).

### Warenkorb/Checkout
- Liste der CartItems mit Titel, Preis, Rabatt, Promocode-Feld.
- Zusammenfassung: Zwischensumme, Rabatt, Steuern, Gesamtsumme, Zahlungsmethode (Mock-Auswahl Kreditkarte/PayPal/SEPA).
- Button „Jetzt kaufen“ -> Bestellbestätigung mit OrderNumber.

### Admin-Dashboard
- Kacheln: „Spiele verwalten“, „Kategorien/Tags“, „Preise & Promotions“, „Reviews moderieren“, „Rollen/Nutzer“.
- Tabellen mit sortierbaren Spalten, Inline-Status-Badges, Buttons für Freigabe/Ablehnung.
- Audit-Log-Tabelle mit Timestamp, User, Aktion, Entität.

## Komponenten
- **Header**: Logo links, Suche mittig, Icons rechts (Login/Profil, Warenkorb).
- **Button-Styles**: Primär (Orange), Sekundär (dunkler Umriss), Ghost (Text-only, hellgrau).
- **Formulare**: Dunkle Input-Felder, helle Platzhalter, Validierungsfeedback unterhalb des Felds.
- **Karten**: Abgerundete Ecken (6px), Schlagschatten gering, Hover-Lift.

## Responsive
- Breakpoints: 1200px, 992px, 768px, 576px.
- Mobile: Off-canvas Menü, 2-Spalten-Card-Grid ab 576px, 1-Spalte darunter.
- Tabellen im Admin durch horizontales Scrollen und kompakten Spaltenabstand.

