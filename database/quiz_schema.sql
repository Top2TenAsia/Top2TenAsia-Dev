-- Top2Ten Asia Christmas & Seasonal Quiz Leaderboard Schema (MySQL 5.7+ / MariaDB 10.3+)
-- Import this in Hostinger phpMyAdmin (optional: api/quiz-leaderboard.php also auto-creates tables if missing).

CREATE TABLE IF NOT EXISTS `quiz_players` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username_key` VARCHAR(64) NOT NULL,
    `username` VARCHAR(32) NOT NULL,
    `email` VARCHAR(150) NOT NULL DEFAULT '',
    `token_hash` CHAR(64) NOT NULL,
    `solved_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `correct_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `best_streak` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `first_answer_at` INT UNSIGNED NOT NULL DEFAULT 0,
    `last_answer_at` INT UNSIGNED NOT NULL DEFAULT 0,
    `elapsed_sec` INT UNSIGNED NOT NULL DEFAULT 0,
    `elapsed_sort` INT UNSIGNED NOT NULL DEFAULT 4294967295,
    `completed_decks` TEXT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    `updated_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_username_key` (`username_key`),
    UNIQUE KEY `uniq_token_hash` (`token_hash`),
    KEY `idx_leaderboard_rank` (`solved_count`, `correct_count`, `elapsed_sort`, `best_streak`, `updated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quiz_solves` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `player_id` INT UNSIGNED NOT NULL,
    `question_id` VARCHAR(32) NOT NULL,
    `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
    `solved_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_player_question` (`player_id`, `question_id`),
    CONSTRAINT `fk_quiz_solves_player`
        FOREIGN KEY (`player_id`) REFERENCES `quiz_players` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
