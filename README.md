# Portfolio – Cor Storm

**Live bekijken: https://corstorm.github.io/Portofolio/**

![Voorbeeld van de homepage](docs/preview-hero.webp)
![Voorbeeld van de projecten](docs/preview-projects.webp)

Persoonlijke portfolio-website, gebouwd met **PHP, JSON en handgeschreven CSS/JS** (geen framework, geen CDN: het lettertype Bricolage Grotesque wordt lokaal geserveerd). Alle inhoud staat in JSON-bestanden en wordt door PHP gerenderd, zonder database.

## Features
- Tweetalig (NL/EN), donker/licht thema, responsive (telefoon en desktop), skip-link, zichtbare focus en `prefers-reduced-motion`
- Projectfilter, projectkaarten die over elkaar stapelen, detailvenster (native `<dialog>`) met data uit de JSON-API-vorm van `api/projects.php`
- Contactformulier met CSRF-token, honeypot, tijdcheck, rate limit en validatie
- Snelzoeker (Ctrl/Cmd + K), SEO-gegevens (Open Graph, JSON-LD)
- Drie demo-projecten (zie hieronder)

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
Vereist PHP 8.1+. De hoofdpagina heeft geen internet nodig; alleen de demo-pagina's laden Bootstrap/Tailwind via CDN.
```bash
php -S localhost:8000 router.php
```
Open http://localhost:8000. `router.php` blokkeert `data/`, `storage/`, `includes/` en `partials/` (op Apache doet `.htaccess` dat).

## Aanpassen
Alles zit in `data/`: `profile.json`, `skills.json`, `experience.json`, `education.json`, `projects.json` en `ui.json` (teksten NL/EN). Zet je CV als `assets/cv.pdf` (staat in `.gitignore`, dus komt niet in git); de downloadknop verschijnt vanzelf. Telefoonnummer is optioneel via `phone` in `profile.json`.

## Structuur
```
index.php        pagina-opbouw
partials/        secties (hero, about, skills, ...)
includes/        helpers (taal, escaping, CSRF, JSON-responses)
api/             projects.php, contact.php
demos/           kanban, dashboard, match
data/            alle content als JSON
assets/          css, js, img, cv.pdf
build/           statische build voor GitHub Pages
storage/         ontvangen berichten (niet in git)
```

## Eigen PHP-host (optioneel)
Op een PHP-host draaien de echte PHP-API's (contactformulier met opslag, kanban, dashboard, vacature-match). Zorg dat `storage/` schrijfbaar is. E-mailnotificaties via `mail()` werken alleen met een mailserver.
