<?php
$title = "Leaderboard";
$page = "leaderboard";
$script = "js/leaderboard.js";
include "header.php";
?>

<h1>Leaderboard</h1>
<p>Click a column name to sort by it. Click it again to switch the order.</p>
<p id="message"></p>

<!-- the column names are buttons so you can also sort with the keyboard (Tab + Enter) -->
<table>
    <thead>
        <tr>
            <th>#</th>
            <th><button data-sort="player">Player<span></span></button></th>
            <th><button data-sort="score">Score<span></span></button></th>
            <th><button data-sort="played">Games played<span></span></button></th>
            <th><button data-sort="time">Total time<span></span></button></th>
            <th><button data-sort="completed">Completed games<span></span></button></th>
        </tr>
    </thead>
    <tbody id="leaderboard-body"></tbody>
</table>

<?php include "footer.php"; ?>
