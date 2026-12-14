# Portfolio – Cor Storm

Persoonlijke portfolio-website, gebouwd met **PHP, JSON, Tailwind CSS en Bootstrap 5**. Alle inhoud staat in JSON-bestanden en wordt door PHP gerenderd, zonder framework of database.

## Features
- Tweetalig (NL/EN), dark/light mode, responsive, toegankelijkheidslink en `prefers-reduced-motion`
- Projectfilter, projectvenster dat zijn data ophaalt uit een JSON-API (`api/projects.php`)
- Contactformulier met CSRF-token, honeypot, tijdcheck, rate limit en validatie
- Snelzoeker (Ctrl/Cmd + K), tech-marquee, SEO-gegevens (Open Graph, JSON-LD)
- Drie demo-projecten (zie hieronder)

## Demo-projecten (`demos/`)
| Demo | Wat het laat zien |
|---|---|
| `kanban/` | Drag & drop taakbord met eigen PHP REST-API (per bezoeker een sessie) |
| `dashboard/` | Dashboard met filters, KPI's, grafieken en sorteerbare tabel op **verzonnen voorbeelddata** |
| `match/` | Vacature-match: vergelijkt een vacaturetekst met `data/skills.json` en toont ook wat ontbreekt |

De demo's zijn gemaakt met AI-assisted coding.

## Lokaal starten
Vereist PHP 8.1+ en internet (Tailwind, Bootstrap en lettertypen komen via CDN).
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
storage/         ontvangen berichten (niet in git)
```

## Hosting
Heeft een PHP-host nodig (GitHub Pages kan geen PHP draaien). Zorg dat `storage/` schrijfbaar is. E-mailnotificaties via `mail()` werken alleen met een mailserver.
