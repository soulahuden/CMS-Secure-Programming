<?php

require_once __DIR__ . '/../db.php';

function enrollment_exists(int $student_id, int $course_id): bool
{
    $query = db()->prepare('SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?');
    $query->execute([$student_id, $course_id]);

    return (bool) $query->fetch();
}

function enrollment_create(int $student_id, int $course_id): void
{
    $query = db()->prepare('INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)');
    $query->execute([$student_id, $course_id]);
}

function enrollment_delete(int $student_id, int $course_id): void
{
    $query = db()->prepare('DELETE FROM enrollments WHERE student_id = ? AND course_id = ?');
    $query->execute([$student_id, $course_id]);
}

function enrollment_list_by_student(int $student_id): array
{
    $query = db()->prepare('SELECT courses.id, courses.title, courses.description, users.name AS lecturer_name FROM enrollments JOIN courses ON courses.id = enrollments.course_id JOIN users ON users.id = courses.lecturer_id WHERE enrollments.student_id = ? ORDER BY enrollments.created_at DESC');
    $query->execute([$student_id]);

    return $query->fetchAll();
}

function enrollment_list_by_course(int $course_id): array
{
    $query = db()->prepare('SELECT users.id, users.name, users.email FROM enrollments JOIN users ON users.id = enrollments.student_id WHERE enrollments.course_id = ? ORDER BY users.name');
    $query->execute([$course_id]);

    return $query->fetchAll();
}
