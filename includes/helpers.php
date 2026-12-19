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

/**
 * Tailwind config (Play CDN). Preflight is off and classes that Bootstrap also defines
 * (collapse, container, table, mb-3, ...) are blocklisted so Bootstrap keeps its meaning.
 */
function tailwind_config(): string
{
    $blocklist = json_encode(["align-middle", "border", "border-0", "bottom-0", "collapse", "container", "flex-shrink-0", "flex-wrap", "gap-2", "gap-3", "gap-4", "m-auto", "mb-0", "mb-1", "mb-2", "mb-3", "mb-4", "mb-5", "me-1", "me-2", "ms-1", "ms-auto", "mt-1", "mt-2", "mt-3", "mt-4", "my-3", "opacity-75", "p-2", "p-3", "pb-5", "ps-3", "pt-0", "pt-5", "px-3", "px-4", "py-3", "py-5", "table", "text-center", "text-end"]);
    return "tailwind.config = { darkMode: 'class', corePlugins: { preflight: false }, blocklist: $blocklist, "
        . "theme: { extend: { fontFamily: { sans: ['DM Sans', 'system-ui', 'sans-serif'], heading: ['Space Grotesk', 'system-ui', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] } } } };";
}

/** Prefix to reach the site root from the current page ('' or '../' in a static build). */
function root(): string
{
    return STATIC_BUILD ? ($GLOBALS['STATIC_ROOT'] ?? '') : '';
}

/** URL that switches the language: ?lang=xx on a PHP host, /en/ or ../ in a static build. */
function lang_url(string $to): string
{
    if (!STATIC_BUILD) {
        return '?lang=' . $to;
    }
    return $to === 'nl' ? (root() ?: './') : root() . 'en/';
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
