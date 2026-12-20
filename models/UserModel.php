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
