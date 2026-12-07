<?php
// complete.php
// POST api/complete.php?id=GAME_ID
// body: {"won": true, "attempts_used": 3, "invalid_guesses": 0, "duration_seconds": 75}
// Saves the result of a finished game. A game can only be saved once.

require "db.php";

$user_id = require_login();
$game_id = $_GET["id"] ?? "";
$input = get_input();

$won = $input["won"] ?? null;
$attempts = $input["attempts_used"] ?? null;
$invalid = $input["invalid_guesses"] ?? 0;
$seconds = $input["duration_seconds"] ?? null;

// check everything the browser sent
if (!is_string($game_id) || !ctype_digit($game_id)) {
    send(["error" => "Invalid game id"], 400);
}
if (!is_bool($won)) {
    send(["error" => "won must be true or false"], 400);
}
if (!is_int($attempts) || $attempts < 1 || $attempts > 6) {
    send(["error" => "attempts_used must be 1 to 6"], 400);
}
if (!$won && $attempts != 6) {
    send(["error" => "A lost game must use all 6 attempts"], 400);
}
if (!is_int($invalid) || $invalid < 0 || $invalid > 1000) {
    send(["error" => "invalid_guesses must be 0 to 1000"], 400);
}
if (!is_int($seconds) || $seconds < 0 || $seconds > 86400) {
    send(["error" => "duration_seconds must be 0 to 86400"], 400);
}

// find the game
$stmt = $conn->prepare("SELECT user_id, status FROM games WHERE game_id = ?");
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

if (!$game) {
    send(["error" => "Game not found"], 404);
}
if ($game["user_id"] != $user_id) {
    send(["error" => "This is not your game"], 403);
}
if ($game["status"] != "in_progress") {
    send(["error" => "This game was already saved"], 409);
}

// the server calculates the score itself (we never trust a score sent by the browser)
// win on guess n = 1024 / 2^(n-1), minus 32 for each word that wasn't in the list, never below 0
$score = 0;
if ($won) {
    $score = 1024 / pow(2, $attempts - 1) - 32 * $invalid;
    if ($score < 0) {
        $score = 0;
    }
}
$status = $won ? "won" : "lost";

// save it, but only if the game is still in progress (so it can't be saved twice)
$stmt = $conn->prepare("UPDATE games
    SET status = ?, attempts_used = ?, invalid_guesses = ?, score = ?, duration_seconds = ?, completed_at = NOW()
    WHERE game_id = ? AND status = 'in_progress'");
$stmt->bind_param("siiiii", $status, $attempts, $invalid, $score, $seconds, $game_id);
$stmt->execute();

if ($stmt->affected_rows != 1) {
    send(["error" => "This game was already saved"], 409);
}

send(["status" => $status, "score" => $score]);
