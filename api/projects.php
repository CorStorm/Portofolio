<?php
declare(strict_types=1);
require __DIR__ . '/../includes/helpers.php';

header('Cache-Control: public, max-age=60');

$projects = load_json('projects');
$id = $_GET['id'] ?? null;

$map = static fn(array $p): array => [
    'id'          => $p['id'],
    'category'    => $p['category'],
    'year'        => $p['year'],
    'title'       => t($p['title']),
    'summary'     => t($p['summary']),
    'description' => t($p['description']),
    'tags'        => $p['tags'] ?? [],
    'icon'        => $p['icon'] ?? 'bi-code-slash',
    'link'        => safe_url((string) ($p['link'] ?? '')),
    'demo'        => safe_demo((string) ($p['demo'] ?? '')),
    'ai'          => !empty($p['ai']),
    'repo'        => safe_url((string) ($p['repo'] ?? '')),
];

if ($id !== null) {
    foreach ($projects as $p) {
        if ($p['id'] === $id) {
            json_response(['ok' => true, 'project' => $map($p)]);
        }
    }
    json_response(['ok' => false, 'error' => 'not_found'], 404);
}

json_response(['ok' => true, 'projects' => array_map($map, $projects)]);
