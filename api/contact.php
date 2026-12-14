<?php
declare(strict_types=1);
require __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'error' => 'method'], 405);
}

// 1. CSRF
$token = (string) ($_POST['csrf'] ?? '');
if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    json_response(['ok' => false, 'error' => 'csrf'], 419);
}

// 2. Honeypot (bots fill the hidden field) + time trap (humans need > 3s)
$rendered = (int) ($_SESSION['form_time'] ?? 0);
if (($_POST['website'] ?? '') !== '' || ($rendered && time() - $rendered < 3)) {
    json_response(['ok' => true]); // pretend success, store nothing
}

// 3. Validate
$name    = trim((string) ($_POST['name'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$errors  = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
    $errors['name'] = true;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
    $errors['email'] = true;
}
if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
    $errors['message'] = true;
}
if ($errors) {
    json_response(['ok' => false, 'error' => 'validation', 'fields' => array_keys($errors)], 422);
}

// 4. Rate limit: max 3 messages per 10 minutes per IP
$dir = BASE_DIR . '/storage';
if (!is_dir($dir)) {
    mkdir($dir, 0750, true);
}
$ip      = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
$rlFile  = $dir . '/ratelimit.json';
$fh      = fopen($rlFile, 'c+');
if ($fh === false) {
    json_response(['ok' => false, 'error' => 'server'], 500);
}
flock($fh, LOCK_EX);
$raw  = stream_get_contents($fh);
$rl   = json_decode($raw ?: '[]', true) ?: [];
$now  = time();
foreach ($rl as $k => $times) {
    $rl[$k] = array_values(array_filter($times, static fn($t) => $now - $t < 600));
    if (!$rl[$k]) {
        unset($rl[$k]);
    }
}
if (count($rl[$ip] ?? []) >= 3) {
    flock($fh, LOCK_UN);
    fclose($fh);
    json_response(['ok' => false, 'error' => 'rate_limit'], 429);
}
$rl[$ip][] = $now;
ftruncate($fh, 0);
rewind($fh);
fwrite($fh, json_encode($rl));
flock($fh, LOCK_UN);
fclose($fh);

// 5. Store message in storage/messages.json
$msgFile = $dir . '/messages.json';
$mh = fopen($msgFile, 'c+');
if ($mh === false) {
    json_response(['ok' => false, 'error' => 'server'], 500);
}
flock($mh, LOCK_EX);
$all = json_decode(stream_get_contents($mh) ?: '[]', true) ?: [];
$all[] = [
    'id'      => bin2hex(random_bytes(6)),
    'date'    => date('c'),
    'name'    => $name,
    'email'   => $email,
    'message' => $message,
];
ftruncate($mh, 0);
rewind($mh);
fwrite($mh, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
flock($mh, LOCK_UN);
fclose($mh);

// 6. Optional e-mail notification (only if an address is set in profile.json)
$profile = load_json('profile');
if (!empty($profile['email']) && filter_var($profile['email'], FILTER_VALIDATE_EMAIL)) {
    $clean = static fn(string $s): string => str_replace(["\r", "\n"], ' ', $s); // header injection guard
    @mail(
        $profile['email'],
        '=?UTF-8?B?' . base64_encode('Portfolio: bericht van ' . $clean($name)) . '?=',
        $message . "\n\n— " . $clean($name) . ' <' . $clean($email) . '>',
        "Reply-To: " . $clean($email) . "\r\nContent-Type: text/plain; charset=UTF-8"
    );
}

// Rotate the token and restart the time trap for a possible next message
unset($_SESSION['csrf']);
$_SESSION['form_time'] = time();
json_response(['ok' => true, 'csrf' => csrf_token()]);
