<?php
// login.php
// POST api/login.php   body: {"username": "...", "password": "..."}
// Checks the username and password and logs the player in.

require "db.php";

$input = get_input();
$username = $input["username"] ?? "";
$password = $input["password"] ?? "";

if (!is_string($username) || !is_string($password) || $username == "" || $password == "") {
    send(["error" => "Please enter a username and password"], 400);
}

// find the user
$stmt = $conn->prepare("SELECT user_id, username, password_hash FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// same message for a wrong username or a wrong password, so we don't tell which usernames exist
if (!$user || !password_verify($password, $user["password_hash"])) {
    send(["error" => "Wrong username or password"], 401);
}

// save the user in the session
session_regenerate_id(true);
$_SESSION["user_id"] = $user["user_id"];
$_SESSION["username"] = $user["username"];

send(["username" => $user["username"]]);
