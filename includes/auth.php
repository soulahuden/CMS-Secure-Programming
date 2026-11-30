<?php

function require_login(): void
{
    if (empty($_SESSION['loggedin'])) {
        header('Location: /auth/login.php');
        exit;
    }
}

function require_role(string $role): void
{
    require_login();

    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: /errors/403.php');
        exit;
    }
}

function can_access_course(array $course): bool
{
    $role = $_SESSION['role'] ?? '';

    if ($role === 'lecturer' && $course['lecturer_id'] == $_SESSION['id']) {
        return true;
    }

    if ($role === 'student') {
        require_once __DIR__ . '/queries/enrollments.php';
        return enrollment_exists($_SESSION['id'], $course['id']);
    }

    return false;
}
