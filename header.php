<?php
// header.php
// The top part of every page: the header, the login status and the menu.
// Each page sets $title (page name) and $page (which menu link to highlight) before including this.

ini_set("session.cookie_httponly", 1);
ini_set("session.cookie_samesite", "Strict");
session_start();

$logged_in = isset($_SESSION["username"]);

// prints the extra attributes for the menu link of the page we are on
function active($name, $page) {
    if ($name == $page) {
        echo 'class="active" aria-current="page"';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?> - Wordle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <a class="logo" href="index.php">WORDLE</a>
    <p class="user-status">
        <?php if ($logged_in) { ?>
            Logged in as <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>
            <button onclick="logout()">Log out</button>
        <?php } else { ?>
            Playing as guest
        <?php } ?>
    </p>
    <nav>
        <a href="index.php" <?php active("home", $page); ?>>Home</a>
        <a href="rules.php" <?php active("rules", $page); ?>>Rules</a>
        <a href="game.php" <?php active("game", $page); ?>>Play</a>
        <a href="leaderboard.php" <?php active("leaderboard", $page); ?>>Leaderboard</a>
        <a href="creator.php" <?php active("creator", $page); ?>>Creators</a>
        <a href="login.php" <?php active("login", $page); ?>><?php echo $logged_in ? "Account" : "Login / Register"; ?></a>
    </nav>
</header>
<main>
