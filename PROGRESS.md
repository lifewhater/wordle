# Wordle Project – Progress Checklist

CSci 130 Fall 2026 · Status as of 2026-12-06

All the features are built. Every page, the game, accounts, saved games, stats and the leaderboard work, and the test plan is written with every case marked Pass. What's left is cleanup and paperwork before submitting. **Nothing has been committed to git yet.**

## Still to do

- [ ] **Commit and push everything.** Only the very first version is in git.
- [ ] **Delete the unused files** from the first version of the login. Nothing links to them any more:
  `login.html`, `game.html`, `js/session.js`, `css/login.css`, `css/game.css`,
  `api/auth/`, `api/bootstrap.php`, `api/config.php`, `api/config.example.php`, `.gitignore`
- [ ] **Word list citation:** `README.md` line 171 still says `[add the website you got the list from]`.
  Use the same source as `creator.php`, and link the actual list if it came from a GitHub repo or gist.
- [ ] **Screenshots:** make a `screenshots/` folder with the tests marked 📷 in `TEST_PLAN.md`:
  #4 (invalid word then win on guess 2 = 480), #22 (register), #35 (leaderboard sorting), #45 (phone width)
- [ ] **Check login against the class code.** The spec says to use the authentication code from class.
  Compare it with `api/login.php` / `api/register.php`, then remove the note in README section 7.
- [ ] **Have Pawanjit read his bio** on `creator.php`.
- [ ] **Re-run `sql/schema.sql`** on every machine used for the demo (the old database has no `invalid_guesses` column).
  Careful: it deletes all users and games each time.
- [ ] **Prepare the demo** for the last week's lab: register, play a game, show the score, refresh to show
  the stats are saved, sort the leaderboard.

## Done

### Client game (25 pts)
- [x] 6×5 board and on-screen keyboard built in JavaScript (keys are real `<button>`s)
- [x] Physical and on-screen keyboard: letters, Backspace, Enter
- [x] Enter on a short row → "Not enough letters", row not used
- [x] Two-pass letter check with letter counts, so repeated letters are right (6.2)
- [x] Word not in the list → rejected, row not used, −32 points (6.1 #4 and #5)
- [x] Keyboard keys turn green / yellow / gray; a green key never goes back to yellow or gray
- [x] Timer starts when the board is ready and stops at the end of the game
- [x] Score `1024 / 2^(n−1)`, 0 for a loss, never below 0; "possible score" shown during the game
- [x] End-of-game summary: word, result, points, time
- [x] New Game button with no page reload
- [x] Status messages in an `aria-live` area
- [x] Input blocked after the game ends and while the server is saving
- [x] Error message if the word list can't load or is broken; New Game tries again
- [x] The secret word is never logged or shown before the game ends

### Word dataset (10 pts)
- [x] `GET api/words.php` serves `data/answers.txt` (2,067 common words) and `data/allowed.txt` (14,855 guesses)
- [x] Lists cleaned on the server: lowercase, exactly 5 letters, no duplicates; error if missing or empty
- [x] Secret word picked at random from the answers list only

### Accounts and security (15 pts)
- [x] `api/register.php`, `api/login.php`, `api/logout.php` with `password_hash` / `password_verify` (bcrypt)
- [x] PHP session; cookie is HttpOnly and SameSite=Strict; session id renewed on login
- [x] Same error for a wrong username or a wrong password
- [x] Server checks all input; prepared statements everywhere
- [x] Protected endpoints return 401 when not logged in
- [x] Database login only in `api/db.php` on the server

### Database and stats (15 pts)
- [x] `sql/schema.sql` creates the `wordle` database with `users` and `games`
- [x] `api/start.php` creates a game; an unfinished game is marked `abandoned`
- [x] `api/complete.php` checks the game belongs to you (403), saves only once (409), checks every value, and works out the score itself
- [x] `api/me.php` stats: score, games played, completed, won, total time
- [x] Game page shows the stats when logged in; guests can play without saving

### Leaderboard (10 pts)
- [x] One row per player: Player, Score, Games played, Total time (HH:MM:SS), Completed games
- [x] Sort on every column both ways with clickable header buttons (works with Tab + Enter), ▲ / ▼ and `aria-sort` shown
- [x] Sort column and direction checked against a fixed list (400 for anything else)
- [x] Default: score high to low; ties by completed games, then time, then username

### Pages, design and accessibility (10 pts)
- [x] Home, Rules, Creators, Play, Login / Register, Leaderboard
- [x] Shared header, menu (current page marked) and footer from `header.php` / `footer.php`
- [x] Works at phone width; `lang`, semantic landmarks, visible focus
- [x] Not only color: ✓ on green, • on yellow, gray keys crossed out
- [x] Rules page: goal, 6 guesses, valid words, colors, repeated letters, scoring table, end of game
- [x] Creators page: both members, roles, bios, credits

### Testing and docs (5 + 5 pts)
- [x] `TEST_PLAN.md`: 47 cases covering every area in section 14, all Pass
- [x] `README.md`: setup, files, database diagram, API with examples, word lists, testing
