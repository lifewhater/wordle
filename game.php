<?php
$title = "Play";
$page = "game";
$script = "js/game.js";
include "header.php";
?>

<h1>Play Wordle</h1>

<p class="game-info">
    Time: <b id="timer">00:00:00</b> &nbsp; | &nbsp; Possible score: <b id="possible">1024</b>
</p>

<!-- messages like "Not in word list" (aria-live makes screen readers read them out) -->
<p id="message" aria-live="polite"></p>

<!-- game.js fills these in -->
<div id="board"></div>
<div id="keyboard"></div>

<p><button id="new-game">New Game</button></p>

<!-- shown when the game ends -->
<div id="summary" class="box" hidden>
    <h2>Game Over</h2>
    <p id="summary-text"></p>
</div>

<?php if ($logged_in) { ?>
    <div id="stats" class="box">
        <h2>Your Stats</h2>
        <p>Score: <b id="stat-score">0</b></p>
        <p>Games played: <b id="stat-played">0</b></p>
        <p>Games won: <b id="stat-won">0</b></p>
        <p>Completed games: <b id="stat-completed">0</b></p>
        <p>Total time: <b id="stat-time">00:00:00</b></p>
    </div>
<?php } else { ?>
    <p class="box">You are playing as a guest, so your games are not saved.
        <a href="login.php">Log in</a> to save your score.</p>
<?php } ?>

<?php include "footer.php"; ?>
