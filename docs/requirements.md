# PlayHub Anforderungskatalog

## Rahmenbedingungen
- Technologie-Stack: Plain HTML/CSS/JavaScript + PHP (kein Framework), T-SQL auf MS SQL Server.
- Sprache: Deutsch in UI und Dokumentation.
- Frontend: Web-only, responsive Darkmode im Stil von „PlayHub“ mit Pornhub-inspiriertem Schwarz/Orange-Kontrast.
- Keine REST-API, serverseitiges Rendering in PHP.
- Keine Asset-Verwaltung; Medien-Links werden als URLs verwaltet.

## Kernfunktionen
### Authentifizierung & Nutzerverwaltung
- E-Mail/Passwort-Login und Registrierung mit E-Mail-Bestätigung.
- Rollenmodell (Admin, Support, Content-Manager, Standard-User).
- 2FA optional vorgesehen, aber nicht Pflicht.
- Passwort-Reset per Token-E-Mail.

### User-Profile
- Profilseite mit Avatar-URL, Bio, Sichtbarkeits-Optionen (öffentlich/privat) und Social-Links.
- Freundschaftssystem (Anfragen, Status angenommen/abgelehnt/ausstehend).
- Gamification: Badges, Spielzeit-Tracking pro Nutzer und Spielbibliothek (gekaufte Spiele).

### Spielekatalog
- Spiele mit Metadaten: Titel, Beschreibung (Deutsch), Publisher/Developer-Infos, Erscheinungsdatum, USK/PEGI, Plattformen (Windows/Linux/macOS), Sprachen (nur Deutsch), Systemanforderungen als Text.
- Kategorisierung: Kategorien und Tags (als einfache Zuordnungstabellen).
- Preise: Standardpreis, Rabattpreis, zeitlich begrenzte Promotions.

### Community-Features
- Reviews mit 1–5 Sterne-Rating, Text, „Verifizierter Kauf“-Flag, Moderationsstatus (offen, genehmigt, abgelehnt, gemeldet).
- Abuse-Reporting für Reviews.

### Shop & Checkout
- Warenkorb mit Rabatten/Promocodes und Bundles.
- Zahlungsmethoden: Platzhalter für Kreditkarte, PayPal, SEPA (keine Live-Integration, Mock-Statusfelder).
- Bestellhistorie mit Rechnungsnummer, Steuerbetrag, Währung EUR, regionale Preise optional je Region-Code.
- Rückerstattungen/Chargebacks als Status auf Zahlungs- und Bestellungsebene.

### Admin/Backoffice
- CRUD für Spiele, Kategorien, Tags, Preise, Promotions und Nutzer.
- Review-Moderation, Abuse-Report-Übersicht.
- Rollen-/Rechtemanagement (Zuweisung von Rollen an Nutzer).
- Audit-Logging für Änderungen an Katalogdaten und Preisen.

## Nicht-funktionale Anforderungen
- Keine expliziten Skalierungs- oder SLA-Vorgaben; Code strukturiert für spätere horizontale Skalierung.
- Logging/Tracing minimal: Request- und Fehler-Logging als Basis.
- Sicherheit: Prepared Statements, serverseitige Validierung, Passwort-Hashing (bcrypt), CSRF-Token in Formularen.

## UI/UX
- Darkmode: Hintergrund #0f0f0f, Primärakzent #ff9900, Sekundärakzent #ffffff/#cccccc.
- Layout ohne Framework, mit semantischem HTML und moderatem CSS.
- Seiten: Landing/Storefront, Spiel-Detail, Login/Registrierung, Profil, Warenkorb/Checkout, Admin-Dashboard.

