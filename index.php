<?php
$title = "Home";
$page = "home";
include "header.php";
?>

<h1>Wordle</h1>
<p>Guess the secret five-letter word in six tries or less. After each guess the letters change color
    to show how close you are.</p>
<p><a class="button" href="game.php">Play</a></p>

<h2>More</h2>
<ul>
    <li><a href="rules.php">How to play</a></li>
    <li><a href="leaderboard.php">Leaderboard</a></li>
    <li><a href="login.php">Log in or create an account</a> to save your scores</li>
    <li><a href="creator.php">About the creators</a></li>
</ul>

<?php include "footer.php"; ?>
