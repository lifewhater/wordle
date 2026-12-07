<?php
// POST /api/auth/login.php   body: {"username": "...", "password": "..."}
// Verifies the password and stores the user in the PHP session.

require __DIR__ . '/../bootstrap.php';
require_method('POST');

$body     = read_json_body();
$username = trim((string) ($body['username'] ?? ''));
$password = (string) ($body['password'] ?? '');

if ($username === '' || $password === '') {
    json_response(422, ['error' => 'Enter your username and password.']);
}

$stmt = db()->prepare('SELECT user_id, username, password_hash FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

// Same message whether the username or the password is wrong,
// so the response doesn't reveal which usernames exist.
if (!$user || !password_verify($password, $user['password_hash'])) {
    json_response(401, ['error' => 'Incorrect username or password.']);
}

// Upgrade the hash if PHP's default algorithm/cost has changed since it was made.
if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
    db()->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')
        ->execute([password_hash($password, PASSWORD_DEFAULT), $user['user_id']]);
}

db()->prepare('UPDATE users SET last_login_at = NOW() WHERE user_id = ?')
    ->execute([$user['user_id']]);

// New session id on login prevents session fixation.
session_regenerate_id(true);
$_SESSION['user_id']  = (int) $user['user_id'];
$_SESSION['username'] = $user['username'];

json_response(200, [
    'message' => 'Logged in as ' . $user['username'] . '.',
    'user'    => ['user_id' => (int) $user['user_id'], 'username' => $user['username']],
]);
