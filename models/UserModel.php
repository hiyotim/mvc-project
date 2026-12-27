<?php
// models/UserModel.php

// Список пользователей для <select> (заказ) либо страница списка с поиском
function getUsersList($limit = null, $offset = 0, $search = '') {
    global $db;

    // Без аргументов — список для выпадающего списка в форме заказа
    if ($limit === null) {
        $result = mysqli_query($db, "SELECT iduser, fio FROM users ORDER BY fio");

        if (!$result) {
            die("Ошибка запроса: " . mysqli_error($db));
        }

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // LIMIT и OFFSET — числа, подставляем напрямую (не через prepare)
    $limit = (int)$limit;
    $offset = (int)$offset;

    // Если есть поиск — добавляем WHERE
    if ($search !== '') {
        $sql = "SELECT iduser, fio, tel FROM users 
                WHERE fio LIKE ? OR tel LIKE ? 
                ORDER BY iduser 
                LIMIT $limit OFFSET $offset";

        $stmt = mysqli_prepare($db, $sql);

        if (!$stmt) {
            die("Ошибка подготовки: " . mysqli_error($db));
        }

        $searchPattern = '%' . $search . '%';
        mysqli_stmt_bind_param($stmt, "ss", $searchPattern, $searchPattern);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
    } else {
        // Без поиска — все
        $sql = "SELECT iduser, fio, tel FROM users 
                ORDER BY iduser 
                LIMIT $limit OFFSET $offset";

        $result = mysqli_query($db, $sql);

        if (!$result) {
            die("Ошибка запроса: " . mysqli_error($db));
        }

        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    return $users;
}

// Возвращает одного пользователя по ID
function getUserById($id) {
    global $db;

    $sql = "SELECT iduser, fio, tel FROM users WHERE iduser = ?";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Ошибка подготовки: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $user;
}

// Создать пользователя
function createUser($fio, $tel) {
    global $db;

    $stmt = mysqli_prepare($db, "INSERT INTO users (fio, tel) VALUES (?, ?)");

    if (!$stmt) {
        die("Ошибка подготовки: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param($stmt, "ss", $fio, $tel);
    mysqli_stmt_execute($stmt);

    $newId = mysqli_insert_id($db);

    mysqli_stmt_close($stmt);

    return $newId;
}

function updateUser($id, $fio, $tel) {
    global $db;

    $sql = "UPDATE users SET fio = ?, tel = ? WHERE iduser = ?";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Ошибка подготовки: " . mysqli_error($db));
    }

    // Типы: s (fio), s (tel), i (id)
    mysqli_stmt_bind_param($stmt, "ssi", $fio, $tel, $id);

    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $result;
}

function deleteUser($id) {
    global $db;

    $stmt = mysqli_prepare($db, "DELETE FROM users WHERE iduser = ?");

    if (!$stmt) {
        die("Ошибка подготовки: " . mysqli_error($db));
    }

    // Тип: i (integer)
    mysqli_stmt_bind_param($stmt, "i", $id);

    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $result; // true или false
}

// Возвращает количество записей либо с учетом поиска, либо без
function getUsersCount($search = '') {
    global $db;

    if ($search !== '') {
        $sql = "SELECT COUNT(*) AS total FROM users 
                WHERE fio LIKE ? OR tel LIKE ?";

        $stmt = mysqli_prepare($db, $sql);

        if (!$stmt) {
            die("Ошибка подготовки: " . mysqli_error($db));
        }

        $searchPattern = '%' . $search . '%';
        mysqli_stmt_bind_param($stmt, "ss", $searchPattern, $searchPattern);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    } else {
        $result = mysqli_query($db, "SELECT COUNT(*) AS total FROM users");

        if (!$result) {
            die("Ошибка запроса: " . mysqli_error($db));
        }

        $row = mysqli_fetch_assoc($result);
    }

    return (int)$row['total'];
}
