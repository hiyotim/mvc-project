<?php

$db = mysqli_connect(
    getenv('DB_HOST') ?: 'db',
    getenv('DB_USER'),
    getenv('DB_PASS'),
    getenv('DB_NAME') ?: 'test'
);
mysqli_set_charset($db, 'utf8mb4');
