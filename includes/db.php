<?php

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO('mysql:host=127.0.0.1;dbname=secprog_group_8;charset=utf8mb4', 'udin', '123', [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    }

    return $pdo;
}
