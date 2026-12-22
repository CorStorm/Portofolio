# Portfolio – Cor Storm

**Live bekijken: https://corstorm.github.io/Portofolio/**

![Voorbeeld van de homepage](docs/preview-hero.webp)
![Voorbeeld van de projecten](docs/preview-projects.webp)

Persoonlijke portfolio-website, gebouwd met **PHP, JSON, WebGL en handgeschreven CSS/JS**, zonder framework, database of CDN. Alle inhoud staat in JSON-bestanden en wordt door PHP gerenderd.

## Features
- **Wind in de hero** (`assets/js/wind.js`): een WebGL-simulatie die om de letters van de naam stroomt, gevoed door de actuele wind in Monster via [Open-Meteo](https://open-meteo.com/). Bezoekers kunnen zelf doorschuiven tot windkracht 12. Zonder verbinding start hij op een vaste stand; bij `prefers-reduced-motion` staat het beeld stil
- **Projectpagina's** (`project.php`) met werking, een fragment uit de echte broncode en de live demo in de pagina. Een project krijgt een eigen pagina zodra het `how` en `code` heeft in `data/projects.json`
- Vacature plakken op de homepage en direct vergelijken met de skills
- Tweetalig (NL/EN), donker en licht thema, snelzoeker (Ctrl/Cmd + K), vloeiende overgangen tussen pagina's
- Contactformulier met CSRF-token, honeypot, tijdcheck, rate limit en validatie

## Demo-projecten (`demos/`)
| Demo | Wat het laat zien |
|---|---|
| `kanban/` | Drag & drop taakbord met eigen PHP REST-API (per bezoeker een sessie) |
| `dashboard/` | Dashboard met filters, KPI's, grafieken en sorteerbare tabel op **verzonnen voorbeelddata** |
| `match/` | Vacature-match: vergelijkt een vacaturetekst met `data/skills.json` en toont ook wat ontbreekt |

De demo's zijn gemaakt met AI-assisted coding.

## Online via GitHub Pages (aanbevolen, geen PHP-host nodig)
De site wordt bij elke push automatisch gegenereerd (`build/build.php` rendert de PHP-pagina's naar statische HTML) en gepubliceerd.
1. Repo op **Public** zetten (voor gratis Pages).
2. Settings, Pages, Source: **GitHub Actions**.
3. Push naar `main` (of start de workflow "Deploy to GitHub Pages" handmatig). De link staat daarna bij Settings, Pages.

Op Pages is er geen PHP-backend. Daarom draaien de demo's volledig in de browser (kanban bewaart in localStorage). Het contactformulier verstuurt via [FormSubmit](https://formsubmit.co) (`contact_endpoint` in `data/profile.json`) een e-mail naar het adres in `profile.json`. Bij de allereerste verzending stuurt FormSubmit een bevestigingsmail; klik daarin op activeren, daarna komen alle berichten binnen. Lukt versturen niet, dan opent het mailprogramma van de bezoeker als terugval. Wissel naar Formspree door een andere URL in `contact_endpoint` te zetten, of laat hem leeg voor alleen de mail-terugval.

## Lokaal starten (met PHP)
Vereist PHP 8.1+. CSS, JS, iconen en lettertype staan in de repo; alleen de actuele wind komt van internet.
```bash
php -S localhost:8000 router.php
```
Open http://localhost:8000. `router.php` blokkeert `data/`, `storage/`, `includes/` en `partials/` (op Apache doet `.htaccess` dat).

## Aanpassen
Alles zit in `data/`: `profile.json`, `skills.json`, `experience.json`, `education.json`, `projects.json` en `ui.json` (teksten NL/EN). Zet je CV als `assets/cv.pdf` (staat in `.gitignore`, dus komt niet in git); de downloadknop verschijnt vanzelf. Telefoonnummer is optioneel via `phone` in `profile.json`.

## Structuur
```
index.php        homepage
project.php      projectpagina
partials/        secties (hero, projects, about, ...)
includes/        helpers, gedeelde layout
api/             projects.php, contact.php
demos/           kanban, dashboard, match
data/            alle content als JSON
assets/          css, js, fonts, img, cv.pdf
build/           statische build voor GitHub Pages
storage/         ontvangen berichten (niet in git)
```

## Eigen PHP-host (optioneel)
Op een PHP-host draaien de echte PHP-API's (contactformulier met opslag, kanban, dashboard, vacature-match). Zorg dat `storage/` schrijfbaar is. E-mailnotificaties via `mail()` werken alleen met een mailserver.
