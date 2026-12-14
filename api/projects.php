<?php
declare(strict_types=1);
require __DIR__ . '/../includes/helpers.php';

header('Cache-Control: public, max-age=60');

$projects = load_json('projects');
$id = $_GET['id'] ?? null;

$map = 'project_public';

if ($id !== null) {
    foreach ($projects as $p) {
        if ($p['id'] === $id) {
            json_response(['ok' => true, 'project' => $map($p)]);
        }
    }
    json_response(['ok' => false, 'error' => 'not_found'], 404);
}

json_response(['ok' => true, 'projects' => array_map($map, $projects)]);
