<?php
// models/OrderModel.php

function getOrdersList() {
    global $db;

    $sql = "SELECT o.id, o.quantity, o.created_at,
                   u.fio, p.name AS product_name
            FROM orders o
            JOIN users u ON o.user_id = u.iduser
            JOIN products p ON o.product_id = p.id
            ORDER BY o.created_at DESC";

    $result = mysqli_query($db, $sql);

    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($db));
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getOrderById($id) {
    global $db;

    $sql = "SELECT o.id, o.user_id, o.product_id, o.quantity,
                   u.fio, p.name AS product_name
            FROM orders o
            JOIN users u ON o.user_id = u.iduser
            JOIN products p ON o.product_id = p.id
            WHERE o.id = ?";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Ошибка подготовки: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $order;
}

function updateOrder($id, $user_id, $product_id, $quantity) {
    global $db;

    $sql = "UPDATE orders SET user_id = ?, product_id = ?, quantity = ? WHERE id = ?";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Ошибка подготовки: " . mysqli_error($db));
    }

    // Типы: i (user_id), i (product_id), i (quantity), i (id)
    mysqli_stmt_bind_param($stmt, "iiii", $user_id, $product_id, $quantity, $id);

    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $result;
}
