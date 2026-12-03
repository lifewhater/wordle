# Wordle Project – Progress Checklist

CSci 130 Fall 2026 · Status as of 2026-12-02

The project is partway through Milestone 2 (client game). The row-skip and partial-row bugs are fixed, invalid words are rejected, and the on-screen keyboard works. The server, database and other pages have not been started.

## Done

**Game board and input**
- [x] 6×5 board generated in JavaScript
- [x] Physical keyboard input: letters, Backspace, Enter
- [x] Two-pass letter evaluation with letter counts (exact matches first, then misplaced), so repeated letters are handled correctly (6.2)
- [x] Green / yellow / gray colors for correct / present / absent
- [x] Game ends on a correct guess (`gameOver = true`)
- [x] Answer is shown after the last row is used
- [x] Word list exists; target is picked randomly without bias
- [x] Separate `guessList` used for checking guesses
- [x] On-screen keyboard (QWERTY rows, Enter, ⌫) wired to the same `processInput()` as the physical keyboard
- [x] Keyboard keys turn green / yellow; a green key is not downgraded to yellow

**Styling**
- [x] Dark theme and tile styling
- [x] On-screen keyboard styling

## Partly done or broken

- [x] **Row-skip bug:** `row += 1` runs twice (in `update()` and in the Enter handler). Remove one.
- [x] **Enter on an unfilled row:** add `if (col < width) return;` before `update()`
- [x] **Words not in the list:** now rejected with "Word doesn't exist" and the row is not used up (6.1 #4)
- [ ] **Optional −32 penalty for an invalid word** (6.1 #5): not implemented; needs the score system first
- [ ] **Word list is hardcoded in `js/game.js`:** it must be fetched from the server and "may not be embedded directly in the JavaScript source" (section 5). There are now two embedded copies (`wordList` and `guessList`), which makes `js/game.js` about 270 KB.
- [ ] **Answer list and guess list are the same words:** the target is picked from the full allowed-guess list, so answers can be obscure words like "aahed". Use a smaller list of common words for targets and keep the big list for guesses (section 5).
- [ ] **`console.log(word)` still reveals the answer:** it's still in `js/game.js` line 14. Remove it, and the `console.log(e.code)` in `processInput()` (section 13).
- [ ] **No win message:** on a win, `gameOver` is set but nothing is shown (the message area is just cleared)
- [ ] **Absent letters aren't shown on the keyboard:** keys get `correct` / `present` but never `absent`, so wrong letters stay unmarked
- [ ] **Blank key in the second keyboard row:** the `" "` entry after `L` makes an empty, unclickable tile

## Not started

### Client game (Milestone 2, 25 pts)
- [ ] Timer that starts when the board is ready and stops at win/loss
- [ ] Score: `1024 / 2^(n−1)` for a win, 0 for a loss, plus a "current possible score" display
- [ ] End-of-game summary: target word, result, points, time
- [ ] New Game button (no page reload)
- [ ] Separate status-message area (`aria-live`)
- [ ] Non-color cues for letter state (icon, label or aria text)
- [ ] Block input while a completion request is still sending
- [ ] Error message if the word list fails to load or is malformed

### Pages (10 pts)
- [ ] Home page
- [ ] Rules page (objective, 6 guesses, valid-guess rule, colors, repeated letters, scoring table, end conditions)
- [ ] Creator page (both group members, bio, roles, contributions)
- [ ] Game page with the shared layout (right now the game is the only page)
- [ ] Login / Registration page
- [ ] Leaderboard page
- [ ] Shared header, nav (current page highlighted) and footer on every page
- [ ] Layout that works on phones: fixed `width: 500px` / `350px` and `initial-scale=0, user-scalable=no` will cause trouble
- [ ] Semantic HTML: `<!DOCTYPE html>`, `lang`, `<header>` / `<nav>` / `<main>` / `<footer>`, visible focus, contrast
- [ ] On-screen keyboard keys are `<div>`s: make them `<button>`s so they can be reached with Tab and announced by screen readers (section 13)

### Server – PHP, no frameworks (10 + 15 pts)
- [ ] `GET /api/words`: cleans the list (one case, no duplicates, exactly 5 letters) and returns JSON
- [ ] `POST /api/auth/register`: unique username, `password_hash()`
- [ ] `POST /api/auth/login`: `password_verify()`, PHP session
- [ ] `POST /api/auth/logout`
- [ ] `GET /api/me`: current user and stats
- [ ] `POST /api/games/start`: creates a game row and returns its id
- [ ] `POST /api/games/:id/complete`: checks ownership, recomputes score from attempts, validates duration, rejects a second completion
- [ ] `GET /api/leaderboard`: sort field and direction checked against a whitelist
- [ ] Prepared statements everywhere, proper HTTP status codes, JSON responses
- [ ] Database credentials kept only on the server

### Database (15 pts) (Prabhjot)
- [ ] `users` table: `user_id`, `username` UNIQUE, `password_hash`, `created_at`
- [ ] `games` table: `game_id`, `user_id` FK, `started_at`, `completed_at`, `status` (in_progress / won / lost / abandoned), `attempts_used`, `score`, `duration_seconds`
- [ ] SQL script that creates the tables
- [ ] Seed / import script for the word list

### Logged-in features
- [ ] Game page shows cumulative score, games played, games won, total time
- [ ] Results saved through start / complete (guests can play without saving)

### Leaderboard (10 pts)
- [ ] One row per player: Player, Score, Games played, Total time (HH:MM:SS), Completed games
- [ ] Sort each column both ways (keyboard-accessible), with active column and direction shown
- [ ] Default order: score desc, then completed games desc, time asc, username asc

### Testing and docs (5 + 5 pts)
- [ ] Test plan and evidence (screenshots) for every row in the section 14 table
- [ ] README: prerequisites, install, database setup, how to run, how to test
- [ ] ER diagram or schema description
- [ ] API documentation
- [ ] Dataset citation (where the word list came from)
- [ ] Prepare demo for the last week's lab

## Suggested order

1. Fix the bugs in "Partly done or broken"
2. Finish the client game: timer, score, on-screen keyboard, New Game, summary
3. Move the word list to PHP and `GET /api/words`
4. Database schema, then register / login / logout
5. Game start / complete and stats
6. Leaderboard
7. Remaining pages, shared layout and accessibility
8. Tests, README and docs
