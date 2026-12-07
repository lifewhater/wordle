// leaderboard.js
// Loads the leaderboard from the server and sorts it when a column name is clicked.

let sortBy = "score";   // default: highest score first
let sortDir = "desc";

async function loadLeaderboard() {
    const message = document.getElementById("message");
    try {
        const data = await callApi("api/leaderboard.php?sort=" + sortBy + "&dir=" + sortDir);

        // put one row in the table for each player
        const body = document.getElementById("leaderboard-body");
        body.innerHTML = "";
        data.players.forEach(function (player, i) {
            const values = [i + 1, player.username, player.score, player.games_played,
                            formatTime(player.total_time), player.completed_games];
            const tr = document.createElement("tr");
            values.forEach(function (value) {
                const td = document.createElement("td");
                td.textContent = value;   // textContent so a username can't add HTML to the page
                tr.appendChild(td);
            });
            body.appendChild(tr);
        });

        message.textContent = data.players.length == 0 ? "No players yet." : "";
        showSortArrows();
    } catch (error) {
        message.textContent = "Could not load the leaderboard: " + error.message;
    }
}

// shows ▲ or ▼ next to the column we are sorting by
function showSortArrows() {
    document.querySelectorAll("th button").forEach(function (button) {
        const th = button.parentElement;
        const arrow = button.querySelector("span");
        if (button.dataset.sort == sortBy) {
            arrow.textContent = sortDir == "asc" ? " ▲" : " ▼";
            th.setAttribute("aria-sort", sortDir == "asc" ? "ascending" : "descending");
        } else {
            arrow.textContent = "";
            th.removeAttribute("aria-sort");
        }
    });
}

// clicking a column name: same column flips the order, a new column starts high to low (names A to Z)
document.querySelectorAll("th button").forEach(function (button) {
    button.onclick = function () {
        const column = button.dataset.sort;
        if (column == sortBy) {
            sortDir = sortDir == "asc" ? "desc" : "asc";
        } else {
            sortBy = column;
            sortDir = column == "player" ? "asc" : "desc";
        }
        loadLeaderboard();
    };
});

loadLeaderboard();
