<?php
// controllers/UsersController.php

require_once 'views/layouts/render.php';
require_once 'models/UserModel.php';

function action_list() {
    // 1. Получаем данные из модели
    $users = getUsersList();

    // 2. Передаем данные в представление
    render('user_list', ['title' => 'Список пользователей', 'users' => $users]);
}


function action_show($id = null) {
    $user = getUserById($id);

    if (!$user) {
        http_response_code(404);
        echo "Пользователь с ID $id не найден";
        return;
    }

    render('user_item', ['title' => 'Пользователь', 'user' => $user]);
}


// GET /users/add — показать форму
function action_add() {
    render('user_add', ['title' => 'Добавить пользователя']);
}


// POST /users — сохранить
function action_create() {

    // 1. Получаем данные из формы
    $fio = $_POST['fio'] ?? '';
    $tel = $_POST['tel'] ?? '';

    // 2. Валидация
    if (empty($fio) || empty($tel)) {
        http_response_code(400);
        echo "Заполните все поля";
        return;
    }

    // 3. Сохраняем в БД
    createUser($fio, $tel);

    // 4. Редирект на список
    header("Location: /mvc-project/users");
    exit;
}

// GET /users/5/edit
function action_edit($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /mvc-project/users");
        exit;
    }

    // 2. Получаем пользователя
    $user = getUserById($id);

    // 3. Если не найден — 404
    if (!$user) {
        http_response_code(404);
        echo "Пользователь с ID $id не найден";
        return;
    }

    // 4. Показываем форму
    render('user_edit', ['title' => 'Редактировать пользователя', 'user' => $user]);
}

// POST /users/5
function action_update($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /mvc-project/users");
        exit;
    }

    // 2. Получаем данные из формы
    $fio = $_POST['fio'] ?? '';
    $tel = $_POST['tel'] ?? '';

    // 3. Валидация
    if (empty($fio) || empty($tel)) {
        http_response_code(400);
        echo "Заполните все поля";
        return;
    }

    // 4. Обновляем
    updateUser($id, $fio, $tel);

    // 5. Редирект на список
    header("Location: /mvc-project/users");
    exit;
}

// POST /users/5/delete
function action_delete($id = null) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        return;
    }

    if ($id === null) {
        header("Location: /mvc-project/users");
        exit;
    }

    try {
        deleteUser($id);
    } catch (mysqli_sql_exception $error) {
        if ($error->getCode() !== 1451) {
            throw $error;
        }
        http_response_code(409);
        echo "Нельзя удалить пользователя, пока у него есть заказы";
        return;
    }

    header("Location: /mvc-project/users");
    exit;
}
