<?php
// controllers/UsersController.php

require_once 'models/UserModel.php';

function action_list() {
    // 1. Получаем данные из модели
    $users = getUsersList();

    // 2. Передаем данные в представление
    include 'views/user_list.php';
}


function action_show($id = null) {
    $user = getUserById($id);

    if (!$user) {
        http_response_code(404);
        echo "Пользователь с ID $id не найден";
        return;
    }

    include 'views/user_item.php';
}


// GET /users/add — показать форму
function action_add() {
    include 'views/user_add.php';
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