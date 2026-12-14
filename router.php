<?php
// Router for the PHP built-in server (local development only):
//   php -S localhost:8000 router.php
// It blocks the folders that .htaccess protects on Apache.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
if (preg_match('#^/(data|storage|includes|partials)(/|$)#', $path) || str_ends_with($path, '.md')) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
return false; // serve the requested file / index.php normally
