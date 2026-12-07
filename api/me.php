<?php
// me.php
// GET api/me.php
// Sends the logged in player's name and statistics.
//   score           = points from finished games (won or lost)
//   games_played    = every game started (also unfinished ones)
//   completed_games = games that were won or lost
//   games_won       = games that were won
//   total_time      = seconds spent in finished games

require "db.php";

$user_id = require_login();

$stmt = $conn->prepare("SELECT
        SUM(IF(status IN ('won', 'lost'), score, 0)) AS score,
        COUNT(*) AS games_played,
        SUM(status IN ('won', 'lost')) AS completed_games,
        SUM(status = 'won') AS games_won,
        SUM(IF(status IN ('won', 'lost'), duration_seconds, 0)) AS total_time
    FROM games WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

// (int) turns the numbers from MySQL into real numbers, and NULL (no games yet) into 0
send([
    "username" => $_SESSION["username"],
    "stats" => [
        "score" => (int) $row["score"],
        "games_played" => (int) $row["games_played"],
        "completed_games" => (int) $row["completed_games"],
        "games_won" => (int) $row["games_won"],
        "total_time" => (int) $row["total_time"]
    ]
]);
