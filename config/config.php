<?php
define('DB_HOST', 'db');
define('DB_USER', 'student');
define('DB_PASS', 'student');
define('DB_NAME', 'test');

$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$db) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");
