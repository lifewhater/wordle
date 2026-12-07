-- schema.sql
-- Creates the database and the two tables for the Wordle project.
-- Run it in phpMyAdmin (SQL tab) or with:  mysql -u root -p < sql/schema.sql
-- WARNING: running it again deletes all users and games.

CREATE DATABASE IF NOT EXISTS wordle;
USE wordle;

DROP TABLE IF EXISTS games;
DROP TABLE IF EXISTS users;

-- one row for each player account
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,         -- no two players can have the same name
    password_hash VARCHAR(255) NOT NULL,          -- hashed with password_hash(), never the real password
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- one row for each game a logged in player starts
CREATE TABLE games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,                   -- filled in when the game ends
    status ENUM('in_progress', 'won', 'lost', 'abandoned') NOT NULL DEFAULT 'in_progress',
    attempts_used INT NULL,                       -- 1 to 6
    invalid_guesses INT NOT NULL DEFAULT 0,       -- words that were not in the list (-32 points each)
    score INT NOT NULL DEFAULT 0,                 -- calculated by the server
    duration_seconds INT NULL,                    -- how long the game took
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);
