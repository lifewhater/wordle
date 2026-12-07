<?php
// register.php
// POST api/register.php   body: {"username": "...", "password": "..."}
// Creates a new account and logs the player in.

require "db.php";

$input = get_input();
$username = $input["username"] ?? "";
$password = $input["password"] ?? "";

// check the input on the server too (never trust only the browser)
if (!is_string($username) || !preg_match("/^[A-Za-z0-9_]{3,30}$/", $username)) {
    send(["error" => "Username must be 3-30 letters, numbers or _"], 400);
}
if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
    send(["error" => "Password must be 8-72 characters"], 400);
}

// is the username already taken?
$stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    send(["error" => "That username is already taken"], 409);
}

// hash the password (bcrypt) and save the new user
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);
try {
    $stmt->execute();
} catch (mysqli_sql_exception $e) {
    // 1062 = duplicate key: someone took the name between our check above and this insert
    if ($e->getCode() == 1062) {
        send(["error" => "That username is already taken"], 409);
    }
    throw $e;   // any other database error goes to the error handler in db.php
}

// log the new user in
session_regenerate_id(true);
$_SESSION["user_id"] = $conn->insert_id;
$_SESSION["username"] = $username;

send(["username" => $username], 201);
