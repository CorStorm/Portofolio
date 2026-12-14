<?php
declare(strict_types=1);
// Aggregates the sample listings (data/demo_listings.json) server-side, like a real dashboard backend would.
require __DIR__ . '/../../includes/helpers.php';

$all = load_json('demo_listings');

$platform = (string) ($_GET['platform'] ?? '');
$city     = (string) ($_GET['city'] ?? '');
$user     = (string) ($_GET['user'] ?? '');
$maxPrice = (int) ($_GET['max_price'] ?? 0);
$sortKeys = ['price', 'm2', 'days_ago', 'city', 'platform'];
$sort     = in_array($_GET['sort'] ?? '', $sortKeys, true) ? $_GET['sort'] : 'days_ago';
$dir      = ($_GET['dir'] ?? 'asc') === 'desc' ? -1 : 1;

$filtered = array_values(array_filter($all, static fn($l) =>
    ($platform === '' || $l['platform'] === $platform)
    && ($city === '' || $l['city'] === $city)
    && ($user === '' || $l['user'] === $user)
    && ($maxPrice <= 0 || $l['price'] <= $maxPrice)
));

usort($filtered, static fn($a, $b) => $dir * ($a[$sort] <=> $b[$sort]));

$group = static function (array $rows, string $key): array {
    $out = [];
    foreach ($rows as $r) {
        $out[$r[$key]] = ($out[$r[$key]] ?? 0) + 1;
    }
    arsort($out);
    return $out;
};

$n = count($filtered);
json_response([
    'ok' => true,
    'options' => [
        'platform' => array_values(array_unique(array_column($all, 'platform'))),
        'city'     => array_values(array_unique(array_column($all, 'city'))),
        'user'     => array_values(array_unique(array_column($all, 'user'))),
    ],
    'kpi' => [
        'total'     => $n,
        'avg_price' => $n ? (int) round(array_sum(array_column($filtered, 'price')) / $n) : 0,
        'avg_m2'    => $n ? (int) round(array_sum(array_column($filtered, 'm2')) / $n) : 0,
        'new_week'  => count(array_filter($filtered, static fn($l) => $l['days_ago'] <= 7)),
    ],
    'by_platform' => $group($filtered, 'platform'),
    'by_user'     => $group($filtered, 'user'),
    'listings'    => array_slice($filtered, 0, 25),
]);
