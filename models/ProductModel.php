<?php
// models/ProductModel.php

function getProductsList() {
    global $db;

    $result = mysqli_query($db, "SELECT id, name FROM products ORDER BY name");

    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($db));
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
