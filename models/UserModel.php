<?php
// models/UserModel.php

// Возвращает массив всех пользователей
function getUsersList() {
    global $db; // Используем глобальную переменную $db из config.php

    // Выполняем запрос процедурно
    $result = mysqli_query($db, "SELECT iduser, fio, tel FROM users ORDER BY fio");

    // Проверяем, не возникла ли ошибка
    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($db));
    }

    // Возвращаем массив ассоциативных массивов
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


// Возвращает одного пользователя по ID
function getUserById($id) {
    global $db;

    $stmt = mysqli_prepare($db, "SELECT iduser, fio, tel FROM users WHERE iduser = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("Ошибка запроса: " . mysqli_error($db));
    }

    return mysqli_fetch_assoc($result);
}


// Создать 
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

    $stmt = mysqli_prepare($db, "UPDATE users SET fio = ?, tel = ? WHERE iduser = ?");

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

    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function getUsersPaginated($limit, $offset, $search = '') {
    global $db;

    $limit = (int)$limit;
    $offset = (int)$offset;
    $sql = "SELECT iduser, fio, tel FROM users";

    if ($search !== '') {
        $sql .= " WHERE fio LIKE ? OR tel LIKE ?";
    }
    $sql .= " ORDER BY iduser LIMIT $limit OFFSET $offset";

    if ($search !== '') {
        $stmt = mysqli_prepare($db, $sql);
        $pattern = '%' . $search . '%';
        mysqli_stmt_bind_param($stmt, "ss", $pattern, $pattern);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
        return $users;
    }

    $result = mysqli_query($db, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getUsersCount($search = '') {
    global $db;

    if ($search !== '') {
        $stmt = mysqli_prepare($db, "SELECT COUNT(*) AS total FROM users WHERE fio LIKE ? OR tel LIKE ?");
        $pattern = '%' . $search . '%';
        mysqli_stmt_bind_param($stmt, "ss", $pattern, $pattern);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    } else {
        $result = mysqli_query($db, "SELECT COUNT(*) AS total FROM users");
        $row = mysqli_fetch_assoc($result);
    }

    return (int)$row['total'];
}
