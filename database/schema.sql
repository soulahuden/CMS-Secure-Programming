-- ============================================================
--  Kuli Ah! (Course Management System) — Database Schema
--  Engine : InnoDB (required for foreign keys)
--  Charset: utf8mb4 (full Unicode support)
--
--  Run this file first, then seed.sql for sample data.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS secprog_group_8;
use secprog_group_8;

-- ------------------------------------------------------------
--  users
--  Roles: admin, lecturer, student.
--  "guest" is NOT stored here — a guest is simply a visitor
--  with no session/row.
-- ------------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,                 -- from PHP password_hash() (bcrypt)
    role          ENUM('admin','lecturer','student') NOT NULL DEFAULT 'student',
    bio           TEXT NULL,
    avatar_path   VARCHAR(255) NULL,                     -- filename inside uploads/avatars/
    security_answer_1_hash VARCHAR(255) NULL,
    security_answer_2_hash VARCHAR(255) NULL,
    security_answer_3_hash VARCHAR(255) NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,         -- admin can deactivate an account
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  courses
--  Each course is owned by one lecturer (lecturer_id).
--  Ownership drives the edit/delete permission checks.
-- ------------------------------------------------------------
CREATE TABLE courses (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    lecturer_id INT UNSIGNED NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_courses_lecturer (lecturer_id),
    CONSTRAINT fk_courses_lecturer
        FOREIGN KEY (lecturer_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  enrollments  (student <-> course link)
--  UNIQUE(student_id, course_id) prevents double enrollment.
-- ------------------------------------------------------------
CREATE TABLE enrollments (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    course_id  INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_enrollment (student_id, course_id),
    KEY idx_enrollments_course (course_id),
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_id) REFERENCES courses (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  materials  (learning content inside a course)
--  body       = optional text content
--  file_path  = optional uploaded file inside uploads/materials/
-- ------------------------------------------------------------
CREATE TABLE materials (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    course_id  INT UNSIGNED NOT NULL,
    title      VARCHAR(150) NOT NULL,
    body       TEXT NULL,
    file_path  VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_materials_course (course_id),
    CONSTRAINT fk_materials_course
        FOREIGN KEY (course_id) REFERENCES courses (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  password_resets
--  Stores a HASH of the reset token (never the raw token),
--  so a leaked database row can't be used to reset a password.
-- ------------------------------------------------------------
CREATE TABLE password_resets (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_password_resets_user (user_id),
    CONSTRAINT fk_password_resets_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  login_attempts  (brute-force rate limiting)
--  Count recent rows per email / ip to decide on a lockout.
-- ------------------------------------------------------------
CREATE TABLE login_attempts (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email        VARCHAR(190) NOT NULL,
    ip_address   VARCHAR(45) NOT NULL,                   -- VARCHAR(45) fits IPv6
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_login_attempts_email (email),
    KEY idx_login_attempts_time (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
