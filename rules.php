<?php
$title = "Rules";
$page = "rules";
include "header.php";
?>

<h1>How to Play</h1>

<h2>Goal</h2>
<p>Find the secret five-letter word. You have <b>6 guesses</b>.</p>

<h2>Guesses</h2>
<ul>
    <li>Every guess must have exactly 5 letters.</li>
    <li>The guess must be a word from our word list. If it isn't, the guess is rejected,
        you lose <b>32 points</b>, and you can try again on the same row.</li>
    <li>You can type on your keyboard or click the keys on the screen. Enter submits and Backspace deletes.</li>
</ul>

<h2>Colors</h2>
<ul class="legend">
    <li><span class="tile correct">A</span> Green with ✓: the letter is in the word and in the right spot.</li>
    <li><span class="tile present">B</span> Yellow with •: the letter is in the word but in a different spot.</li>
    <li><span class="tile absent">C</span> Gray: the letter is not in the word.</li>
</ul>

<h2>Repeated letters</h2>
<p>A letter is only marked as many times as it is in the secret word. Exact matches are marked first.
    Example: the word is <b>ROBOT</b> and you guess <b>FLOOR</b>. The second O is green, the first O is yellow
    (ROBOT has two O's) and the R is yellow. If you guess <b>OOOOO</b>, only two O's turn green and the rest are gray.</p>

<h2>Scoring</h2>
<table>
    <tr><th>Solved on guess</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>Not solved</th></tr>
    <tr><th>Points</th><td>1024</td><td>512</td><td>256</td><td>128</td><td>64</td><td>32</td><td>0</td></tr>
</table>
<p>Each guess that is not in the word list takes away 32 points. Your score can't go below 0.</p>

<h2>End of the game</h2>
<p>The game ends when you guess the word or after your 6th wrong guess. Then you see the word, your points and your time.
    If you are logged in, your result is saved to your stats and the leaderboard.</p>

<?php include "footer.php"; ?>
