<?php
declare(strict_types=1);
// Vacature-match: compares pasted vacancy text with the skills in data/skills.json. Honest: lists gaps too.
require __DIR__ . '/../../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
    json_response(['ok' => false, 'error' => 'bad_request'], 400);
}
$in = json_decode((string) file_get_contents('php://input'), true);
$text = is_array($in) ? trim((string) ($in['text'] ?? '')) : '';
if (mb_strlen($text) < 20 || mb_strlen($text) > 8000) {
    json_response(['ok' => false, 'error' => 'length'], 422);
}
$text = mb_strtolower($text);

$rules = load_json('match_rules');
$aliases = $rules['aliases'];
$gaps = $rules['gaps'];

$has = static function (string $needle) use ($text): bool {
    $q = preg_quote($needle, '/');
    return preg_match('/(?<![\p{L}\p{N}])' . $q . '(?![\p{L}\p{N}])/u', $text) === 1;
};

$matched = [];
foreach ($aliases as $skill => $list) {
    foreach ($list as $a) {
        if ($has($a)) { $matched[] = $skill; break; }
    }
}
$missing = array_values(array_filter($gaps, static fn($g) => $has(mb_strtolower($g))));

$mentioned = count($matched) + count($missing);
json_response([
    'ok'      => true,
    'matched' => $matched,
    'missing' => $missing,
    'score'   => $mentioned ? (int) round(count($matched) / $mentioned * 100) : null,
]);
