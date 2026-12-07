# Wordle - CSci 130 Final Project (Fall 2026)

A Wordle game made with **HTML, CSS, JavaScript, AJAX (fetch), JSON, PHP and MySQL**, with no frameworks.
Anyone can play as a guest. Players who make an account get their games saved, their stats shown,
and a spot on the leaderboard.

## Contents
1. [How to run it](#1-how-to-run-it)
2. [Files](#2-files)
3. [Database](#3-database)
4. [API](#4-api)
5. [Word lists](#5-word-lists)
6. [Testing](#6-testing)
7. [Notes / open questions](#7-notes--open-questions)

---

## 1. How to run it

**You need:** XAMPP (it has Apache, PHP and MySQL): https://www.apachefriends.org

1. Copy the `wordle` folder into XAMPP's `htdocs` folder
   (Windows: `C:\xampp\htdocs\wordle`, Mac: `/Applications/XAMPP/htdocs/wordle`).
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Go to http://localhost/phpmyadmin, click the **SQL** tab, paste everything from `sql/schema.sql` and click **Go**.
   This creates the `wordle` database with the `users` and `games` tables.
4. Go to **http://localhost/wordle/**

**Database settings:** they are at the top of `api/db.php`. They use the XAMPP defaults
(user `root`, no password). If your MySQL has a password, change `$db_pass` there.
The database settings are only in PHP on the server, never in the JavaScript.

**Problems?**

| Problem | Fix |
|---|---|
| "Server error, please try again later" | MySQL is not running, step 3 wasn't done, or the password in `api/db.php` is wrong |
| Apache won't start | Another program uses port 80. Close it or change Apache's port in XAMPP |
| You see PHP code instead of the page | Open the site with `http://localhost/...`, not by double-clicking the file |
| "Not Found" | The folder must be `htdocs/wordle` |

---

## 2. Files

```
wordle/
├── index.php          Home page
├── rules.php          Rules page
├── creator.php        Creators page
├── game.php           Game page
├── login.php          Login / Register page
├── leaderboard.php    Leaderboard page
├── header.php         Header and menu shared by every page
├── footer.php         Footer + JavaScript used on every page (callApi, formatTime, logout)
├── css/style.css      All the styles
├── js/game.js         The game: board, keyboard, checking guesses, score, timer
├── js/login.js        Login and register forms
├── js/leaderboard.js  Loading and sorting the leaderboard
├── api/db.php         Database connection, session and helper functions (included by the API files)
├── api/*.php          The API (see section 4)
├── data/answers.txt   Words that can be the secret word
├── data/allowed.txt   Words that are allowed as guesses
└── sql/schema.sql     Creates the database tables
```

**How it works:** the PHP pages build the HTML. The game runs in the browser in `js/game.js`.
JavaScript talks to the PHP files in `api/` with `fetch()` and JSON (AJAX), and those PHP files read and write MySQL.

---

## 3. Database

Two tables. One user can have many games.

```
users                              games
-----------------                  ----------------------------
user_id (PK)  <──────────────┐     game_id (PK)
username (UNIQUE)            └──── user_id (FK -> users.user_id)
password_hash                      started_at
created_at                         completed_at
                                   status (in_progress / won / lost / abandoned)
                                   attempts_used
                                   invalid_guesses
                                   score
                                   duration_seconds
```

- Passwords are saved with `password_hash()` (bcrypt), never as plain text.
- A game starts as `in_progress`. When it ends it becomes `won` or `lost`.
  If the player starts a new game without finishing, the old one becomes `abandoned`.
- A game can only be saved once: the update only works while the game is still `in_progress`.
- All queries use prepared statements (`prepare` + `bind_param`).

**Stats** are calculated from the games table:

| Stat | How it is calculated |
|---|---|
| Score | sum of `score` of won and lost games |
| Games played | number of games (all of them, also unfinished ones) |
| Completed games | number of won + lost games |
| Games won | number of won games |
| Total time | sum of `duration_seconds` of won and lost games |

The script that creates the tables is `sql/schema.sql`.

---

## 4. API

All API files are in the `api` folder. They send back JSON. If something goes wrong they send `{"error": "message"}`
with an error status code (400 bad input, 401 not logged in, 403 not your game, 404 not found,
409 already exists / already saved, 500 server error).

| Method | URL | What it does | Needs login? |
|---|---|---|---|
| GET | `api/words.php` | Sends the word lists | No |
| POST | `api/register.php` | Creates an account and logs in | No |
| POST | `api/login.php` | Logs in | No |
| POST | `api/logout.php` | Logs out | Yes |
| GET | `api/me.php` | Sends the player's name and stats | Yes |
| POST | `api/start.php` | Starts a new game, sends its id | Yes |
| POST | `api/complete.php?id=5` | Saves the result of game 5 | Yes (and it must be your game) |
| GET | `api/leaderboard.php?sort=score&dir=desc` | Sends all players sorted | No |

**Examples**

```
GET api/words.php
-> {"answers": ["aback", ...], "allowed": ["aahed", ...]}

POST api/register.php      {"username": "alice", "password": "secret123"}
-> 201 {"username": "alice"}
-> 409 {"error": "That username is already taken"}

POST api/login.php         {"username": "alice", "password": "secret123"}
-> 200 {"username": "alice"}
-> 401 {"error": "Wrong username or password"}

GET api/me.php
-> {"username": "alice", "stats": {"score": 480, "games_played": 2, "completed_games": 1,
                                   "games_won": 1, "total_time": 75}}

POST api/start.php
-> 201 {"game_id": 5}

POST api/complete.php?id=5  {"won": true, "attempts_used": 2, "invalid_guesses": 1, "duration_seconds": 75}
-> 200 {"status": "won", "score": 480}
-> 409 {"error": "This game was already saved"}

GET api/leaderboard.php?sort=time&dir=asc
-> {"players": [{"username": "alice", "score": 480, "games_played": 2,
                 "completed_games": 1, "total_time": 75}, ...]}
```

**Rules for `complete.php`:** `won` must be true/false, `attempts_used` 1-6 (6 if lost),
`invalid_guesses` 0 or more, `duration_seconds` 0-86400. The server calculates the score itself:
`1024 / 2^(attempts_used - 1) - 32 * invalid_guesses` (never below 0), and 0 for a loss.
A score sent by the browser is ignored.

**Leaderboard sorting:** `sort` = `player`, `score`, `played`, `time` or `completed`; `dir` = `asc` or `desc`.
Anything else gives a 400 error. Ties are sorted by completed games (high first), then total time (low first),
then username (A-Z).

---

## 5. Word lists

- `data/allowed.txt`: 14,855 words that can be typed as a guess from Wordle library
- `data/answers.txt`: 2,067 common words that can be the secret word. They were picked from the allowed list
  using word frequency data from *wordfreq* (Robyn Speer, https://github.com/rspeer/wordfreq),
  with names and offensive words removed.

**Changing the lists (import procedure):** replace the text file with a new one that has one word per line,
then reload the page. `api/words.php` cleans the list every time it is loaded: it makes the words lowercase,
keeps only words with exactly 5 letters (a-z) and removes duplicates.

---

## 6. Testing

See [TEST_PLAN.md](TEST_PLAN.md) for all the test cases and results.
