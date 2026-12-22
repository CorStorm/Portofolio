<?php
declare(strict_types=1);

// STATIC_BUILD = true when build/build.php renders the site to plain HTML (GitHub Pages).
if (!defined('STATIC_BUILD')) {
    define('STATIC_BUILD', false);
}

if (!STATIC_BUILD && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const BASE_DIR = __DIR__ . '/..';

/** Load a JSON file from /data. Returns [] on failure. */
function load_json(string $name): array
{
    $file = BASE_DIR . '/data/' . basename($name) . '.json';
    if (!is_file($file)) {
        return [];
    }
    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

/** HTML-escape. */
function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Current language (nl default, en via ?lang=en, remembered in cookie). */
function lang(): string
{
    if (STATIC_BUILD) {
        return $GLOBALS['STATIC_LANG'] ?? 'nl';
    }
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }
    $allowed = ['nl', 'en'];
    $lang = 'nl';
    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        $lang = $_GET['lang'];
        if (!headers_sent()) {
            setcookie('lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
        }
    } elseif (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], $allowed, true)) {
        $lang = $_COOKIE['lang'];
    }
    return $lang;
}

/** Pick the current language from a {nl,en} array; plain strings pass through. */
function t(mixed $v): mixed
{
    if (is_array($v) && (isset($v['nl']) || isset($v['en']))) {
        return $v[lang()] ?? $v['nl'] ?? reset($v);
    }
    return $v;
}

/** UI string by key. */
function ui(string $key): string
{
    static $ui = null;
    $ui ??= load_json('ui');
    return (string) ($ui[lang()][$key] ?? $ui['nl'][$key] ?? $key);
}

/** CSRF token for the contact form. */
function csrf_token(): string
{
    if (STATIC_BUILD) {
        return '';
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Send a JSON response and stop. */
function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Only allow http(s) URLs, so JSON data can't inject javascript: links. */
function safe_url(string $url): string
{
    return preg_match('#^https?://#i', $url) === 1 ? $url : '';
}

/** Local demo path like demos/kanban/ (no external or odd URLs). */
function safe_demo(string $p): string
{
    return preg_match('#^demos/[a-z0-9-]+/$#', $p) === 1 ? $p : '';
}

/** Prefix to reach the site root from the current page ('' or '../' in a static build). */
function root(): string
{
    return STATIC_BUILD ? ($GLOBALS['STATIC_ROOT'] ?? '') : '';
}

/** Homepage of the current language, relative to the current page. */
function home_url(): string
{
    return STATIC_BUILD ? ((root() . (lang() === 'en' ? 'en/' : '')) ?: './') : 'index.php';
}

/** Project page: project.php?id=x on a PHP host, projects/x/ in a static build. */
function project_url(string $id): string
{
    return STATIC_BUILD ? home_url() . 'projects/' . $id . '/' : 'project.php?id=' . rawurlencode($id);
}

/** The current page in the other language: ?lang=xx on a PHP host, with or without en/ in a static build. */
function lang_url(string $to): string
{
    if (!STATIC_BUILD) {
        return '?' . http_build_query(['lang' => $to] + $_GET);
    }
    return (root() . ($to === 'en' ? 'en/' : '') . ($GLOBALS['STATIC_PATH'] ?? '')) ?: './';
}

/** Lines of a repository file from the first one containing $from up to the next one containing $to, without shared indentation. */
function code_excerpt(string $file, string $from, string $to): string
{
    $out = [];
    foreach (file(BASE_DIR . '/' . $file, FILE_IGNORE_NEW_LINES) as $line) {
        if (!$out && !str_contains($line, $from)) { continue; }
        $out[] = $line;
        if (str_contains($line, $to)) {
            $indent = min(array_map(static fn($l) => trim($l) === '' ? PHP_INT_MAX : strspn($l, ' '), $out));
            return implode("\n", array_map(static fn($l) => substr($l, $indent), $out));
        }
    }
    // Fail the build instead of publishing a page without its code
    throw new RuntimeException("Code excerpt not found in $file");
}

/** Project data as the API returns it (also embedded in the page so no request is needed). */
function project_public(array $p): array
{
    return [
        'id' => $p['id'], 'category' => $p['category'], 'year' => $p['year'],
        'title' => t($p['title']), 'summary' => t($p['summary']), 'description' => t($p['description']),
        'tags' => $p['tags'] ?? [], 'icon' => $p['icon'] ?? 'bi-code-slash',
        'link' => safe_url((string) ($p['link'] ?? '')), 'demo' => safe_demo((string) ($p['demo'] ?? '')),
        'ai' => !empty($p['ai']), 'repo' => safe_url((string) ($p['repo'] ?? '')),
    ];
}

/** Inline SVG icon from the sprite in index.php (stroke icons, inherits currentColor). */
function icon(string $name): string
{
    return '<svg class="i" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"/></svg>';
}

/** Inline SVG icon sprite (Lucide-style strokes); print once per page, icons are used via icon(). */
function icon_sprite(): string
{
    return <<<'SVG'
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></symbol>
    <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a2 2 0 0 1-2.06 0L2 7"/></symbol>
    <symbol id="i-linkedin" viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></symbol>
    <symbol id="i-github" viewBox="0 0 24 24"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4M9 18c-4.51 2-5-2-7-2"/></symbol>
    <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.900 4.900l1.400 1.400m11.400 11.400 1.400 1.400M2 12h2m16 0h2M6.300 17.700l-1.400 1.400M19.100 4.900l-1.400 1.400"/></symbol>
    <symbol id="i-moon" viewBox="0 0 24 24"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 17h16"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.300-4.300"/></symbol>
    <symbol id="i-arrow-left" viewBox="0 0 24 24"><path d="m12 19-7-7 7-7M19 12H5"/></symbol>
    <symbol id="i-rotate-ccw" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8M3 3v5h5"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M5 12h14M12 5v14"/></symbol>
    <symbol id="i-chevron-left" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-chevron-right" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></symbol>
</svg>
SVG;
}
