# Test Plan and Results

Tested on PHP 8 + MySQL (MariaDB) in Chrome, on 2026-12-06.
Put screenshots for the tests marked 📷 in a `screenshots` folder.

## Scoring
| # | Test | Expected | Result |
|---|---|---|---|
| 1 | Win on guess 1, 2, 3, 4, 5, 6 | 1024, 512, 256, 128, 64, 32 points | Pass |
| 2 | Lose after 6 guesses | 0 points, the word is shown | Pass |
| 3 | Type a word that is not in the list (ZZZZZ) | Message "-32 points", possible score goes 1024 → 992 | Pass |
| 4 | 1 invalid word, then win on guess 2 | 512 - 32 = 480 points 📷 | Pass |
| 5 | Score can't go negative | win on guess 6 with 1 invalid word = 0 | Pass |
| 6 | Total score adds up | win 480 + loss 0 → stats score 480 | Pass |
| 7 | Browser sends a fake score (`"score": 9999`) to complete.php | Server ignores it, saves 224 for 3 guesses + 1 invalid | Pass |

## Letter colors
| # | Guess / Secret | Expected | Result |
|---|---|---|---|
| 8 | CRANE / CRANE | all green | Pass |
| 9 | FIZZY / CRANE | all gray | Pass |
| 10 | NACRE / CRANE | N A C R yellow, E green | Pass |
| 11 | Repeated letter in guess: EERIE / CRANE | only the last E is green, other E's gray, R yellow | Pass |
| 12 | Repeated letter in secret: FLOOR / ROBOT | 2nd O green, 1st O yellow, R yellow | Pass |
| 13 | OOOOO / ROBOT | only positions 2 and 4 green | Pass |
| 14 | Keyboard key that was green stays green after a later guess | stays green | Pass |

## Input
| # | Test | Expected | Result |
|---|---|---|---|
| 15 | Press Enter with 2 letters | "Not enough letters", row not used | Pass |
| 16 | Type a 6th letter | ignored | Pass |
| 17 | Type numbers or symbols | ignored | Pass |
| 18 | Word not in list | rejected, row not used, -32 | Pass |
| 19 | Physical keyboard (letters, Backspace, Enter) | works | Pass |
| 20 | On-screen keyboard | works | Pass |
| 21 | Typing after the game is over | ignored | Pass |

## Accounts
| # | Test | Expected | Result |
|---|---|---|---|
| 22 | Register a new user | logged in, goes to the game page, "Logged in as ..." 📷 | Pass |
| 23 | Register a username that is taken | 409 "That username is already taken" | Pass |
| 24 | Register with a short password | error message | Pass |
| 25 | Login with a wrong password | 401 "Wrong username or password" | Pass |
| 26 | Logout | back to home page as guest | Pass |
| 27 | Open api/me.php or api/start.php without logging in | 401 | Pass |
| 28 | Password in the database | starts with `$2y$` (hashed) | Pass |

## Saving games
| # | Test | Expected | Result |
|---|---|---|---|
| 29 | Refresh the page after a game | stats are still there | Pass |
| 30 | Log out and log back in | stats are still there | Pass |
| 31 | Save the same game twice | second time 409 "already saved" | Pass |
| 32 | Save another player's game | 403 "This is not your game" | Pass |
| 33 | Start a new game before finishing | old game counts as played, not completed | Pass |
| 34 | Bad values (attempts 7, lost with 3 attempts, time as text, negative or over 1000 invalid count) | 400 | Pass |

## Leaderboard
| # | Test | Expected | Result |
|---|---|---|---|
| 35 | Sort by each column, both directions | correct order, ▲/▼ shown 📷 | Pass |
| 36 | Total time sorts by seconds, shown as HH:MM:SS | correct | Pass |
| 37 | Players with the same score | sorted by completed games, then time, then name | Pass |
| 38 | Sort with the keyboard (Tab + Enter) | works | Pass |
| 39 | `?sort=password_hash` or other bad values | 400 | Pass |

## Errors
| # | Test | Expected | Result |
|---|---|---|---|
| 40 | Word list can't be loaded (server down) | "Can't reach the server", New Game tries again | Pass |
| 41 | Word list is broken (not JSON) | "The server sent a bad response" | Pass |
| 42 | Database is down | `{"error": "Server error, please try again later"}`, guests can still play | Pass |
| 43 | Request body is not JSON | 400 "Invalid JSON" | Pass |

## Layout and accessibility
| # | Test | Expected | Result |
|---|---|---|---|
| 44 | Every page has the same header, menu and footer, current page underlined | yes | Pass |
| 45 | Phone width (375px) | board and keyboard fit, no sideways scrolling 📷 | Pass |
| 46 | Tiles and keys don't rely only on color | ✓ on green, • on yellow, gray keys crossed out | Pass |
| 47 | Messages are read by screen readers | `aria-live` on the message area | Pass |
