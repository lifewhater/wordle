<?php
// POST /api/auth/logout.php
// Ends the session and clears the session cookie.

require __DIR__ . '/../bootstrap.php';
require_method('POST');
require_login();

$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $params['path'],
    'secure'   => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'],
]);
session_destroy();

json_response(200, ['message' => 'You have been logged out.']);
