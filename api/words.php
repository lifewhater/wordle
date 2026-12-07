<?php
// words.php
// GET api/words.php
// Sends the two word lists to the browser:
//   answers = words that can be picked as the secret word
//   allowed = every word the player is allowed to guess
// (This file doesn't need the database, so it doesn't include db.php)

header("Content-Type: application/json");

// reads a word file and cleans it: lowercase, exactly 5 letters, no duplicates
function load_words($file) {
    if (!file_exists($file)) {
        return [];
    }
    $words = [];
    foreach (file($file) as $line) {
        $word = strtolower(trim($line));
        if (preg_match("/^[a-z]{5}$/", $word)) {
            $words[] = $word;
        }
    }
    return array_values(array_unique($words));
}

$answers = load_words(__DIR__ . "/../data/answers.txt");
$allowed = load_words(__DIR__ . "/../data/allowed.txt");

// if a list is missing or empty, send an error so the game can show a message
if (count($answers) == 0 || count($allowed) == 0) {
    http_response_code(500);
    echo json_encode(["error" => "The word list is missing or empty"]);
    exit;
}

// make sure every answer can also be typed as a guess
$allowed = array_values(array_unique(array_merge($allowed, $answers)));

echo json_encode(["answers" => $answers, "allowed" => $allowed]);
