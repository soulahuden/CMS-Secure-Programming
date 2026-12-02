-- ============================================================
--  Kuli Ah! (Course Management System) — Seed / Sample Data
--
--  Run this AFTER schema.sql.
--
--  Test accounts (one per role) — ALL share the same password:
--      Password:  Password123!
--
--      admin@cms.test     -> role: admin
--      lecturer@cms.test  -> role: lecturer
--      student@cms.test   -> role: student
--
--  The password_hash values below are bcrypt ($2y$) hashes of
--  "Password123!" and work with PHP's password_verify().
--  (Guest is NOT a row — it is simply a visitor with no account.)
-- ============================================================

use secprog_group_8;

SET NAMES utf8mb4;

-- ------------------------------------------------------------
--  Users  (ids 1,2,3 are referenced by the data below)
-- ------------------------------------------------------------
INSERT INTO users (id, name, email, password_hash, role, bio, is_active, security_answer_1_hash, security_answer_2_hash, security_answer_3_hash) VALUES
(1, 'Admin User',    'admin@cms.test',    '$2y$10$zXebBLtodDTfKj15OkCYTOdBBhau8Sb5ZZYUh0zSIh/YV0Q6JIfvq', 'admin',    'System administrator.',          1, '$2y$10$/5IT.pDjlKirVNjqNJrHN.0hbz/w5IimtQ9H4UvuA8YL/Vr1UtMEC', '$2y$10$Axb4d6LOKj4dxLUz5fOEdONmKYsslwnJ9gKR/PAdPy/0Bjr5Y0KsO', '$2y$10$MAcv335oE528t0HtU1BbXuq0YOtm8Kn0yijLwGSLNNjzWCSngdiBa'),
(2, 'Lecturer User', 'lecturer@cms.test', '$2y$10$zXebBLtodDTfKj15OkCYTOdBBhau8Sb5ZZYUh0zSIh/YV0Q6JIfvq', 'lecturer', 'Teaches the sample courses.',    1, '$2y$10$/5IT.pDjlKirVNjqNJrHN.0hbz/w5IimtQ9H4UvuA8YL/Vr1UtMEC', '$2y$10$Axb4d6LOKj4dxLUz5fOEdONmKYsslwnJ9gKR/PAdPy/0Bjr5Y0KsO', '$2y$10$MAcv335oE528t0HtU1BbXuq0YOtm8Kn0yijLwGSLNNjzWCSngdiBa'),
(3, 'Student User',  'student@cms.test',  '$2y$10$zXebBLtodDTfKj15OkCYTOdBBhau8Sb5ZZYUh0zSIh/YV0Q6JIfvq', 'student',  'Enrolled in a sample course.',   1, '$2y$10$/5IT.pDjlKirVNjqNJrHN.0hbz/w5IimtQ9H4UvuA8YL/Vr1UtMEC', '$2y$10$Axb4d6LOKj4dxLUz5fOEdONmKYsslwnJ9gKR/PAdPy/0Bjr5Y0KsO', '$2y$10$MAcv335oE528t0HtU1BbXuq0YOtm8Kn0yijLwGSLNNjzWCSngdiBa');

-- ------------------------------------------------------------
--  Courses  (owned by the lecturer, user id 2)
-- ------------------------------------------------------------
INSERT INTO courses (id, lecturer_id, title, description) VALUES
(1, 2, 'Introduction to Secure Programming', 'Covers common web vulnerabilities and how to defend against them.'),
(2, 2, 'Web Development Basics',             'HTML, CSS, and PHP fundamentals for building web applications.');

-- ------------------------------------------------------------
--  Materials  (one per course)
-- ------------------------------------------------------------
INSERT INTO materials (id, course_id, title, body, file_path) VALUES
(1, 1, 'Course Syllabus',    'Welcome! This document outlines the topics and schedule for the course.', NULL),
(2, 2, 'Lesson 1: HTML Basics', 'An introduction to HTML tags, structure, and semantics.',              NULL);

-- ------------------------------------------------------------
--  Enrollments  (student id 3 enrolled in course id 1)
-- ------------------------------------------------------------
INSERT INTO enrollments (student_id, course_id) VALUES
(3, 1);
