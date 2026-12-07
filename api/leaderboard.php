<?php
// leaderboard.php
// GET api/leaderboard.php?sort=score&dir=desc
// Sends one row per player, sorted by the column the user clicked.
// sort can be: player, score, played, time, completed     dir can be: asc, desc

require "db.php";

// the only columns we allow sorting by. The user's choice is looked up here,
// so their text is never put straight into the SQL (prevents SQL injection)
$columns = [
    "player" => "username",
    "score" => "score",
    "played" => "games_played",
    "time" => "total_time",
    "completed" => "completed_games"
];

$sort = $_GET["sort"] ?? "score";
$dir = $_GET["dir"] ?? "desc";

if (!is_string($sort) || !isset($columns[$sort])) {
    send(["error" => "Invalid sort column"], 400);
}
if ($dir != "asc" && $dir != "desc") {
    send(["error" => "Invalid sort direction"], 400);
}

// LEFT JOIN so players with no games still show up (IFNULL turns their empty totals into 0)
// ties are broken by: completed games (high first), total time (low first), username (A-Z)
$sql = "SELECT u.username,
            IFNULL(SUM(IF(g.status IN ('won', 'lost'), g.score, 0)), 0) AS score,
            COUNT(g.game_id) AS games_played,
            IFNULL(SUM(g.status IN ('won', 'lost')), 0) AS completed_games,
            IFNULL(SUM(IF(g.status IN ('won', 'lost'), g.duration_seconds, 0)), 0) AS total_time
        FROM users u
        LEFT JOIN games g ON g.user_id = u.user_id
        GROUP BY u.user_id, u.username
        ORDER BY " . $columns[$sort] . " " . $dir . ", completed_games DESC, total_time ASC, username ASC";

$result = $conn->query($sql);

$players = [];
while ($row = $result->fetch_assoc()) {
    $players[] = [
        "username" => $row["username"],
        "score" => (int) $row["score"],
        "games_played" => (int) $row["games_played"],
        "completed_games" => (int) $row["completed_games"],
        "total_time" => (int) $row["total_time"]
    ];
}

send(["players" => $players]);
