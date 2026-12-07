<?php
// POST /api/auth/register.php   body: {"username": "...", "password": "..."}
// Creates an account and logs the new user in.

require __DIR__ . '/../bootstrap.php';
require_method('POST');

$body     = read_json_body();
$username = trim((string) ($body['username'] ?? ''));
$password = (string) ($body['password'] ?? '');

// ---- Server-side validation (the browser checks too, but is never trusted) ----
if (!preg_match(USERNAME_PATTERN, $username)) {
    json_response(422, ['error' => 'Username must be 3–20 characters: letters, numbers or underscore.']);
}
if (strlen($password) < PASSWORD_MIN || strlen($password) > PASSWORD_MAX) {
    json_response(422, ['error' => 'Password must be ' . PASSWORD_MIN . '–' . PASSWORD_MAX . ' characters.']);
}

$hash = password_hash($password, PASSWORD_DEFAULT); // bcrypt

try {
    $stmt = db()->prepare(
        'INSERT INTO users (username, password_hash, last_login_at) VALUES (?, ?, NOW())'
    );
    $stmt->execute([$username, $hash]);
} catch (PDOException $e) {
    // 23000 = integrity constraint violation (the UNIQUE username)
    if ($e->getCode() === '23000') {
        json_response(409, ['error' => 'That username is already taken.']);
    }
    throw $e;
}

$userId = (int) db()->lastInsertId();

// Log the new user in straight away.
session_regenerate_id(true);
$_SESSION['user_id']  = $userId;
$_SESSION['username'] = $username;

json_response(201, [
    'message' => 'Account created. Welcome, ' . $username . '!',
    'user'    => ['user_id' => $userId, 'username' => $username],
]);
