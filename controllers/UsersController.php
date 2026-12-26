<?php
// controllers/UsersController.php

require_once 'models/UserModel.php';

// Функция для рендеринга
function render($view, $data = []) {
    // 1. Извлекаем переменные из массива
    extract($data);

    // 2. Получаем контент
    ob_start();
    include "views/$view.php";
    $content = ob_get_clean();

    // 3. Подключаем layout
    include 'views/layouts/header.php';
    echo $content;
    include 'views/layouts/footer.php';
}

// GET /users — список
function action_list() {
    // 1. Настройки пагинации
    $perPage = 10;

    // 2. Номер страницы
    $page = (int)($_GET['page'] ?? 1);
    if ($page < 1) {
        $page = 1;
    }

    // 3. Поисковый запрос
    $search = trim($_GET['q'] ?? '');

    // 4. Вычисляем OFFSET
    $offset = ($page - 1) * $perPage;

    // 5. Получаем данные
    $users = getUsersList($perPage, $offset, $search);
    $total = getUsersCount($search);

    // 6. Сколько всего страниц
    $totalPages = ceil($total / $perPage);

    // 7. Показываем
    render('user_list', [
        'users' => $users,
        'total' => $total,
        'page' => $page,
        'totalPages' => $totalPages,
        'search' => $search,
        'title' => 'Список пользователей'
    ]);
}

// GET /users/5 — один
function action_show($id = null) {
    if ($id === null) {
        header("Location: /users");
        exit;
    }

    $user = getUserById($id);

    if (!$user) {
        http_response_code(404);
        render('404', ['title' => 'Не найдено']);
        return;
    }

    render('user_item', [
        'user' => $user,
        'title' => "Пользователь #$id"
    ]);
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
    header("Location: /users");
    exit;
}

// GET /users/5/edit
function action_edit($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /users");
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
    render('user_edit', [
        'user' => $user,
        'title' => 'Редактировать пользователя'
    ]);
}

// POST /users/5
function action_update($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /users");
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
    header("Location: /users");
    exit;
}

// POST /users/5/delete
function action_delete($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /users");
        exit;
    }

    // 2. Удаляем
    deleteUser($id);

    // 3. Редирект на список
    header("Location: /users");
    exit;
}
