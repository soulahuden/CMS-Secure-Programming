<?php

require_once __DIR__ . '/../db.php';

function course_list_all(): array
{
    $query = db()->prepare('SELECT courses.id, courses.title, courses.description, courses.lecturer_id, users.name AS lecturer_name FROM courses JOIN users ON users.id = courses.lecturer_id ORDER BY courses.created_at DESC');
    $query->execute();

    return $query->fetchAll();
}

function course_find_by_id(int $id): ?array
{
    $query = db()->prepare('SELECT courses.id, courses.title, courses.description, courses.lecturer_id, users.name AS lecturer_name FROM courses JOIN users ON users.id = courses.lecturer_id WHERE courses.id = ?');
    $query->execute([$id]);
    $course = $query->fetch();

    return $course ?: null;
}

function course_list_by_lecturer(int $lecturer_id): array
{
    $query = db()->prepare('SELECT id, title, description, lecturer_id FROM courses WHERE lecturer_id = ? ORDER BY created_at DESC');
    $query->execute([$lecturer_id]);

    return $query->fetchAll();
}

function course_create(int $lecturer_id, string $title, string $description): void
{
    $query = db()->prepare('INSERT INTO courses (lecturer_id, title, description) VALUES (?, ?, ?)');
    $query->execute([$lecturer_id, $title, $description]);
}

function course_update(int $id, string $title, string $description): void
{
    $query = db()->prepare('UPDATE courses SET title = ?, description = ? WHERE id = ?');
    $query->execute([$title, $description, $id]);
}

function course_delete(int $id): void
{
    $query = db()->prepare('DELETE FROM courses WHERE id = ?');
    $query->execute([$id]);
}
