<?php
declare(strict_types=1);
/**
 * Static build for GitHub Pages: renders the PHP pages to plain HTML in /dist.
 *   php build/build.php
 * Pages are written relative to each other, so the site works under any URL (e.g. /repo-name/).
 */
define('STATIC_BUILD', true);

$root = dirname(__DIR__);
$dist = $root . '/dist';
chdir($root);

function rrmdir(string $d): void
{
    if (!is_dir($d)) { return; }
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
    rmdir($d);
}

function rcopy(string $from, string $to): void
{
    @mkdir($to, 0777, true);
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST) as $f) {
        $target = $to . '/' . substr($f->getPathname(), strlen($from) + 1);
        $f->isDir() ? @mkdir($target, 0777, true) : copy($f->getPathname(), $target);
    }
}

/** Render a PHP page with a given language and root prefix; returns the HTML. */
function render(string $file, string $lang, string $prefix): string
{
    $GLOBALS['STATIC_LANG'] = $lang;
    $GLOBALS['STATIC_ROOT'] = $prefix;
    ob_start();
    (static function () use ($file) { include $file; })();
    return (string) ob_get_clean();
}

function write(string $path, string $html): void
{
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, $html);
    echo "  " . substr($path, strlen($GLOBALS['dist']) + 1) . "\n";
}

rrmdir($dist);
mkdir($dist);
echo "Building static site:\n";

write($dist . '/index.html', render($root . '/index.php', 'nl', ''));
write($dist . '/en/index.html', render($root . '/index.php', 'en', '../'));
foreach (json_decode(file_get_contents($root . '/data/projects.json'), true) as $p) {
    if (empty($p['how'])) { continue; }
    $_GET = ['id' => $p['id']];
    $GLOBALS['STATIC_PATH'] = 'projects/' . $p['id'] . '/';
    write($dist . '/projects/' . $p['id'] . '/index.html', render($root . '/project.php', 'nl', '../../'));
    write($dist . '/en/projects/' . $p['id'] . '/index.html', render($root . '/project.php', 'en', '../../../'));
}
unset($GLOBALS['STATIC_PATH']);
foreach (['kanban', 'dashboard', 'match'] as $demo) {
    write($dist . "/demos/$demo/index.html", render($root . "/demos/$demo/index.php", 'nl', '../../'));
    foreach (glob($root . "/demos/$demo/*.js") as $js) {
        copy($js, $dist . "/demos/$demo/" . basename($js));
    }
}
rcopy($root . '/assets', $dist . '/assets');
file_put_contents($dist . '/.nojekyll', '');
file_put_contents($dist . '/404.html', '<!DOCTYPE html><meta charset="utf-8"><title>404</title><meta http-equiv="refresh" content="3;url=./"><p style="font-family:sans-serif">Pagina niet gevonden. <a href="./">Naar het portfolio</a></p>');
echo "Done.\n";
