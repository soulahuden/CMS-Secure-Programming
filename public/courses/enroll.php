<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/courses/doenroll.php';
}

header('Location: /courses/index.php');
exit;
