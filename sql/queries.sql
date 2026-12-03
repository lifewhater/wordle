CREATE TABLE users (
    user_id         INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(30) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE games (
    game_id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    started_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status          ENUM('in_progress','won', 'lost', 'abandoned') NOT NULL DEFAULT 'in_progress',
    score           INT NOT NULL DEFAULT 0,
    duration_sec    INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)