-- Database schema for Online Exam project
-- Generated from PHP file analysis

CREATE DATABASE IF NOT EXISTS `online_exam` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `online_exam`;

DROP TABLE IF EXISTS `results`;
DROP TABLE IF EXISTS `questions`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `exam`;
DROP TABLE IF EXISTS `admin`;

CREATE TABLE `admin` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `exam` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `exam_name` VARCHAR(255) NOT NULL,
    `exam_time` INT UNSIGNED NOT NULL,
    `exam_code` VARCHAR(10) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `exam_code_unique` (`exam_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `settings` (
    `id` INT UNSIGNED NOT NULL,
    `exam_time` INT UNSIGNED NOT NULL DEFAULT 30,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `students` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `questions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `exam_id` INT UNSIGNED NOT NULL,
    `question` TEXT NOT NULL,
    `option1` TEXT NOT NULL,
    `option2` TEXT NOT NULL,
    `option3` TEXT NOT NULL,
    `option4` TEXT NOT NULL,
    `correct_option` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `exam_id_idx` (`exam_id`),
    CONSTRAINT `questions_exam_fk` FOREIGN KEY (`exam_id`) REFERENCES `exam` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `results` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED NOT NULL,
    `exam_id` INT UNSIGNED NOT NULL,
    `score` INT UNSIGNED NOT NULL DEFAULT 0,
    `total` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `student_id_idx` (`student_id`),
    KEY `exam_id_idx` (`exam_id`),
    CONSTRAINT `results_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `results_exam_fk` FOREIGN KEY (`exam_id`) REFERENCES `exam` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Initial data for application startup
INSERT INTO `settings` (`id`, `exam_time`) VALUES (1, 30);
INSERT INTO `admin` (`username`, `password`) VALUES ('admin', 'admin123');
