<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/materials/dodelete.php';
}

header('Location: /courses/index.php');
exit;
