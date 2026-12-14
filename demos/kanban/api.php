<?php
declare(strict_types=1);
// Mini REST API for the Kanban demo. State lives in the visitor's own session (resets, no shared writes).
require __DIR__ . '/../../includes/helpers.php';

const COLS = ['todo', 'doing', 'done'];
const MAX_CARDS = 40;

if (!isset($_SESSION['kanban'])) {
    $_SESSION['kanban'] = load_json('demo_kanban');
}
$board = &$_SESSION['kanban'];

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    json_response(['ok' => true, 'board' => $board]);
}
if ($method !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
    json_response(['ok' => false, 'error' => 'bad_request'], 400);
}

$in = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($in)) {
    json_response(['ok' => false, 'error' => 'bad_json'], 400);
}

$find = static function (int $id) use (&$board): ?array {
    foreach (COLS as $c) {
        foreach ($board[$c] as $i => $card) {
            if ($card['id'] === $id) {
                return [$c, $i];
            }
        }
    }
    return null;
};
$col = $in['column'] ?? '';

switch ($in['action'] ?? '') {
    case 'add':
        $text = trim((string) ($in['text'] ?? ''));
        $count = array_sum(array_map('count', $board));
        if (!in_array($col, COLS, true) || $text === '' || mb_strlen($text) > 120 || $count >= MAX_CARDS) {
            json_response(['ok' => false, 'error' => 'invalid'], 422);
        }
        $id = 1 + max([0, ...array_column(array_merge(...array_values($board)), 'id')]);
        $board[$col][] = ['id' => $id, 'text' => $text];
        break;

    case 'move':
        $pos = $find((int) ($in['id'] ?? 0));
        $index = max(0, (int) ($in['index'] ?? 0));
        if (!$pos || !in_array($col, COLS, true)) {
            json_response(['ok' => false, 'error' => 'invalid'], 422);
        }
        [$from, $i] = $pos;
        $card = array_splice($board[$from], $i, 1)[0];
        array_splice($board[$col], min($index, count($board[$col])), 0, [$card]);
        break;

    case 'delete':
        $pos = $find((int) ($in['id'] ?? 0));
        if (!$pos) {
            json_response(['ok' => false, 'error' => 'not_found'], 404);
        }
        array_splice($board[$pos[0]], $pos[1], 1);
        break;

    case 'reset':
        $board = load_json('demo_kanban');
        break;

    default:
        json_response(['ok' => false, 'error' => 'unknown_action'], 400);
}
json_response(['ok' => true, 'board' => $board]);
