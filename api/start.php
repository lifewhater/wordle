<?php
// start.php
// POST api/start.php
// Creates a new game in the database for the logged in player and sends back its id.

require "db.php";

$user_id = require_login();

// if the player left a game unfinished, mark it as abandoned
// (it still counts as played, but adds no score or time)
$stmt = $conn->prepare("UPDATE games SET status = 'abandoned', completed_at = NOW()
                        WHERE user_id = ? AND status = 'in_progress'");
$stmt->bind_param("i", $user_id);
$stmt->execute();

// create the new game
$stmt = $conn->prepare("INSERT INTO games (user_id) VALUES (?)");
$stmt->bind_param("i", $user_id);
$stmt->execute();

send(["game_id" => $conn->insert_id], 201);
