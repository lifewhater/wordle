<?php
// Shared setup for every API endpoint: session, database connection,
// JSON helpers, and the login guard. Each endpoint does `require` on this.

declare(strict_types=1);

// ---- Session: server-managed, cookie not readable from JavaScript ----
session_set_cookie_params([
    'lifetime' => 0,                       // until the browser closes
    'path'     => '/',
    'httponly' => true,                    // JS cannot read the session cookie
    'secure'   => !empty($_SERVER['HTTPS']), // HTTPS-only when served over HTTPS
    'samesite' => 'Lax',                   // blocks cross-site POSTs (basic CSRF protection)
]);
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

/** Send a JSON response with an HTTP status code and stop. */
function json_response(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

/** Stop with 405 unless the request uses the expected HTTP method. */
function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        json_response(405, ['error' => 'Method not allowed.']);
    }
}

/** Decode the JSON request body into an array (400 if malformed). */
function read_json_body(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        json_response(400, ['error' => 'Request body must be a JSON object.']);
    }
    return $data;
}

/** Return the logged-in user's id, or stop with 401. */
function require_login(): int
{
    if (empty($_SESSION['user_id'])) {
        json_response(401, ['error' => 'You must be logged in.']);
    }
    return (int) $_SESSION['user_id'];
}

/** Shared PDO connection. Real errors go to the PHP error log, never to the client. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $configFile = __DIR__ . '/config.php';
    if (!is_file($configFile)) {
        error_log('Wordle: api/config.php is missing; copy api/config.example.php.');
        json_response(500, ['error' => 'Server is not configured.']);
    }
    $cfg = require $configFile;

    try {
        $pdo = new PDO(
            "mysql:host={$cfg['db_host']};dbname={$cfg['db_name']};charset=utf8mb4",
            $cfg['db_user'],
            $cfg['db_pass'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements
            ]
        );
    } catch (PDOException $e) {
        error_log('Wordle DB connection failed: ' . $e->getMessage());
        json_response(503, ['error' => 'Database is unavailable. Please try again later.']);
    }
    return $pdo;
}

// Any uncaught database error becomes a generic 500 instead of leaking details.
set_exception_handler(function (Throwable $e) {
    error_log('Wordle API error: ' . $e->getMessage());
    json_response(500, ['error' => 'Something went wrong on the server.']);
});

// Validation rules shared by register and login.
const USERNAME_PATTERN = '/^[A-Za-z0-9_]{3,20}$/';
const PASSWORD_MIN     = 8;
const PASSWORD_MAX     = 72;   // bcrypt ignores bytes past 72
