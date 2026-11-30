<?php

require_once __DIR__ . '/../db.php';

function material_find_by_id(int $id): ?array
{
    $query = db()->prepare('SELECT id, course_id, title, body, file_path FROM materials WHERE id = ?');
    $query->execute([$id]);
    $material = $query->fetch();

    return $material ?: null;
}

function material_list_by_course(int $course_id): array
{
    $query = db()->prepare('SELECT id, course_id, title, body, file_path FROM materials WHERE course_id = ? ORDER BY created_at DESC');
    $query->execute([$course_id]);

    return $query->fetchAll();
}

function material_create(int $course_id, string $title, string $body, ?string $file_path): void
{
    $query = db()->prepare('INSERT INTO materials (course_id, title, body, file_path) VALUES (?, ?, ?, ?)');
    $query->execute([$course_id, $title, $body, $file_path]);
}

function material_update(int $id, string $title, string $body, ?string $file_path): void
{
    $query = db()->prepare('UPDATE materials SET title = ?, body = ?, file_path = ? WHERE id = ?');
    $query->execute([$title, $body, $file_path, $id]);
}

function material_delete(int $id): void
{
    $query = db()->prepare('DELETE FROM materials WHERE id = ?');
    $query->execute([$id]);
}
