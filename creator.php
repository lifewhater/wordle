<?php
$title = "Creators";
$page = "creator";
include "header.php";
?>

<h1>Creators</h1>
<p>We made this Wordle game for our CSci 130 Web Programming final project using HTML, CSS, JavaScript,
    AJAX, JSON, PHP and MySQL, without any frameworks.</p>

<h2>Prabhjot Singh</h2>
<p><b>Role:</b> front end, game logic, sql schema</p>
<p>Prabhjot built the game itself: the six-row board, physical and on-screen keyboard input, and the
    letter checking that handles repeated letters correctly by marking exact matches first, then misplaced
    letters only while unused copies remain in the secret word. He also designed the first version of the
    database tables for users and games, and built the login and registration page that connects to the
    PHP server so players can create an account and see who is logged in.</p>

<h2>Pawanjit Sakaria</h2>
<p><b>Role:</b> back end, database</p>
<p>Pawanjit built the server side of the project in PHP. He wrote the API that serves the word lists,
    handles registration, login and logout, and saves each finished game, with the server working out the
    score itself and refusing to save the same game twice or someone else's game. He also built the
    leaderboard with sorting on every column, the shared header and menu used by every page, the answer and
    guess word lists, and the README and test plan.</p>

<h2>Credits</h2>
<ul>
    <li>Wordle was created by Josh Wardle.</li>
    <li>Allowed guesses list from https://www.nytimes.com/games/wordle</li>
    <li>Answers list (2,067 common words): picked from the allowed list using the wordfreq word frequency
        data (Robyn Speer, github.com/rspeer/wordfreq).</li>
    <li>All of the game code was written by us.</li>
</ul>

<?php include "footer.php"; ?>
