// game.js
// All of the Wordle game logic. It runs in the browser.

// ----- game variables -----
let answers = [];        // words that can be the secret word
let allowed = [];        // every word the player is allowed to guess
let secret = "";         // the secret word (never shown until the game is over)
let row = 0;             // which guess we are on (0 to 5)
let guess = "";          // the letters typed in the current row
let invalidGuesses = 0;  // guesses that were not in the word list (-32 points each)
let gameOver = true;     // true when there is no game running
let waiting = false;     // true while we wait for the server, keys are ignored then
let seconds = 0;         // timer
let timer = null;
let gameId = null;       // id of this game in the database (only when logged in)

// true when a player is logged in (set at the bottom of this file after asking the server)
let loggedIn = false;


// ----- building the board and keyboard -----

// makes the 6 x 5 grid of tiles
function makeBoard() {
    const board = document.getElementById("board");
    for (let r = 0; r < 6; r++) {
        for (let c = 0; c < 5; c++) {
            const tile = document.createElement("div");
            tile.className = "tile";
            tile.id = "tile-" + r + "-" + c;
            board.appendChild(tile);
        }
    }
}

// makes the on-screen keyboard
function makeKeyboard() {
    const keyboard = document.getElementById("keyboard");
    const rows = ["qwertyuiop", "asdfghjkl", "zxcvbnm"];
    for (let i = 0; i < rows.length; i++) {
        const rowDiv = document.createElement("div");
        if (i == 2) rowDiv.appendChild(makeKey("Enter"));
        for (const letter of rows[i]) {
            rowDiv.appendChild(makeKey(letter));
        }
        if (i == 2) rowDiv.appendChild(makeKey("Backspace"));
        keyboard.appendChild(rowDiv);
    }
}

// makes one key button
function makeKey(key) {
    const button = document.createElement("button");
    button.className = "key";
    button.id = "key-" + key;
    button.textContent = key == "Backspace" ? "⌫" : key.toUpperCase();
    button.setAttribute("aria-label", key);
    button.onclick = function () {
        this.blur();     // so pressing Enter on the real keyboard later doesn't click this key again
        handleKey(key);
    };
    return button;
}


// ----- keyboard input -----

// the real keyboard
document.addEventListener("keydown", function (event) {
    // if a button or link is selected (like New Game or a menu link), let Enter use that instead
    if (event.key == "Enter" && (event.target.tagName == "BUTTON" || event.target.tagName == "A")) return;
    // don't block shortcuts like Ctrl+R
    if (event.ctrlKey || event.metaKey || event.altKey) return;
    handleKey(event.key);
});

// both keyboards end up here
function handleKey(key) {
    if (gameOver || waiting) return;

    if (key == "Enter") {
        submitGuess();
    } else if (key == "Backspace") {
        deleteLetter();
    } else if (/^[a-zA-Z]$/.test(key)) {
        addLetter(key.toLowerCase());
    }
}

function addLetter(letter) {
    if (guess.length == 5) return;   // the row is full
    document.getElementById("tile-" + row + "-" + guess.length).textContent = letter;
    guess = guess + letter;
}

function deleteLetter() {
    if (guess.length == 0) return;
    guess = guess.slice(0, -1);
    document.getElementById("tile-" + row + "-" + guess.length).textContent = "";
}


// ----- checking a guess -----

function submitGuess() {
    if (guess.length < 5) {
        showMessage("Not enough letters");
        return;
    }
    if (!allowed.includes(guess)) {
        invalidGuesses++;
        showMessage(guess.toUpperCase() + " is not in the word list (-32 points)");
        showPossibleScore();
        return;
    }

    // color the tiles and the keys
    const result = checkGuess(guess, secret);
    for (let i = 0; i < 5; i++) {
        document.getElementById("tile-" + row + "-" + i).classList.add(result[i]);
        colorKey(guess[i], result[i]);
    }
    showMessage("");
    announceResult(guess, result);
    row++;

    if (guess == secret) {
        endGame(true);
    } else if (row == 6) {
        endGame(false);
    } else {
        showPossibleScore();
    }
    guess = "";
}

// compares the guess to the secret word.
// returns something like ["correct", "absent", "present", "absent", "correct"]
function checkGuess(guess, secret) {
    const result = ["absent", "absent", "absent", "absent", "absent"];
    const lettersLeft = secret.split("");   // letters of the secret word that haven't been matched yet

    // 1st pass: right letter in the right spot
    for (let i = 0; i < 5; i++) {
        if (guess[i] == secret[i]) {
            result[i] = "correct";
            lettersLeft[i] = null;   // this letter is used up
        }
    }

    // 2nd pass: right letter in the wrong spot, but only if that letter is still left over
    // (so a letter is never counted more times than it is in the secret word)
    for (let i = 0; i < 5; i++) {
        if (result[i] == "correct") continue;
        const index = lettersLeft.indexOf(guess[i]);
        if (index != -1) {
            result[i] = "present";
            lettersLeft[index] = null;
        }
    }
    return result;
}

// reads the result of a guess out to screen reader users, for example
// "Guess 1, CRANE: C not in word, R wrong spot, A correct, N not in word, E not in word"
function announceResult(guess, result) {
    const names = { correct: "correct", present: "wrong spot", absent: "not in word" };
    const parts = [];
    for (let i = 0; i < 5; i++) {
        parts.push(guess[i].toUpperCase() + " " + names[result[i]]);
    }
    document.getElementById("guess-result").textContent =
        "Guess " + (row + 1) + ", " + guess.toUpperCase() + ": " + parts.join(", ");
}

// colors a key on the on-screen keyboard. A key never goes from green back to yellow or gray.
function colorKey(letter, state) {
    const key = document.getElementById("key-" + letter);
    if (key.classList.contains("correct")) return;
    if (state == "absent" && key.classList.contains("present")) return;
    key.classList.remove("present", "absent");
    key.classList.add(state);
}


// ----- score and timer -----

// points for solving on guess number n: 1024 / 2^(n-1), minus 32 for each invalid word, at least 0
function getScore(n) {
    let score = 1024 / Math.pow(2, n - 1) - 32 * invalidGuesses;
    if (score < 0) score = 0;
    return score;
}

// shows what the player would get by solving on the next guess
function showPossibleScore() {
    document.getElementById("possible").textContent = getScore(row + 1);
}

function startTimer() {
    clearInterval(timer);
    seconds = 0;
    document.getElementById("timer").textContent = formatTime(0);
    timer = setInterval(function () {
        seconds++;
        document.getElementById("timer").textContent = formatTime(seconds);
    }, 1000);
}


// ----- starting and ending a game -----

async function newGame() {
    if (waiting) return;
    gameOver = true;

    // if the word list didn't load before, try again
    if (answers.length == 0) {
        const ok = await loadWords();
        if (!ok) return;
    }

    // clear the board and the keyboard colors
    document.querySelectorAll(".tile").forEach(function (tile) {
        tile.textContent = "";
        tile.className = "tile";
    });
    document.querySelectorAll(".key").forEach(function (key) {
        key.classList.remove("correct", "present", "absent");
    });
    document.getElementById("summary").hidden = true;
    showMessage("");
    document.getElementById("guess-result").textContent = "";

    // reset the game variables and pick a random secret word
    row = 0;
    guess = "";
    invalidGuesses = 0;
    gameId = null;
    secret = answers[Math.floor(Math.random() * answers.length)];
    showPossibleScore();

    // if logged in, tell the server a new game started
    if (loggedIn) {
        waiting = true;
        try {
            const data = await callApi("api/start.php", {});
            gameId = data.game_id;
            loadStats();
        } catch (error) {
            showMessage("This game won't be saved: " + error.message);
        }
        waiting = false;
    }

    startTimer();
    gameOver = false;
}

async function endGame(won) {
    gameOver = true;
    clearInterval(timer);

    const points = won ? getScore(row) : 0;
    let text = won ? "You won in " + row + " guesses! " : "You lost. ";
    text += "The word was " + secret.toUpperCase() + ". Points: " + points + ". Time: " + formatTime(seconds) + ".";
    document.getElementById("summary-text").textContent = text;
    document.getElementById("summary").hidden = false;
    showMessage(won ? "You won!" : "Game over! The word was " + secret.toUpperCase());

    // save the result if logged in (the server works out the score again by itself)
    if (loggedIn && gameId != null) {
        waiting = true;
        try {
            await callApi("api/complete.php?id=" + gameId, {
                won: won,
                attempts_used: row,
                invalid_guesses: invalidGuesses,
                duration_seconds: seconds
            });
            loadStats();
        } catch (error) {
            showMessage("Your game could not be saved: " + error.message);
        }
        waiting = false;
    }
}


// ----- talking to the server -----

// gets the word lists from the server
async function loadWords() {
    showMessage("Loading words...");
    try {
        const data = await callApi("api/words.php");
        if (!Array.isArray(data.answers) || !Array.isArray(data.allowed)) {
            throw new Error("the word list is broken");
        }
        // only keep words that are exactly 5 lowercase letters
        answers = data.answers.filter(word => /^[a-z]{5}$/.test(word));
        allowed = data.allowed.filter(word => /^[a-z]{5}$/.test(word));
        if (answers.length == 0) {
            throw new Error("the word list is empty");
        }
        showMessage("");
        return true;
    } catch (error) {
        showMessage("Could not load the word list: " + error.message + ". Click New Game to try again.");
        return false;
    }
}

// shows the stats we got from api/me.php in the stats box
function showStats(stats) {
    document.getElementById("stat-score").textContent = stats.score;
    document.getElementById("stat-played").textContent = stats.games_played;
    document.getElementById("stat-won").textContent = stats.games_won;
    document.getElementById("stat-completed").textContent = stats.completed_games;
    document.getElementById("stat-time").textContent = formatTime(stats.total_time);
}

// gets the player's stats from the server and shows them
async function loadStats() {
    try {
        const data = await callApi("api/me.php");
        showStats(data.stats);
    } catch (error) {
        showMessage("Could not load your stats: " + error.message);
    }
}

function showMessage(text) {
    document.getElementById("message").textContent = text;
}


// ----- start everything when the page loads -----
makeBoard();
makeKeyboard();
document.getElementById("new-game").onclick = function () {
    this.blur();
    newGame();
};

// currentUser comes from common.js: it is the player's data, or null for a guest.
// we wait for it so we know whether games should be saved before the first game starts.
currentUser.then(function (user) {
    loggedIn = user != null;
    if (loggedIn) {
        showStats(user.stats);
        document.getElementById("stats").hidden = false;
    } else {
        document.getElementById("guest-box").hidden = false;
    }
    newGame();
});
