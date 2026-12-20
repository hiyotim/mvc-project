<?php
// index.php

require_once getenv('DB_HOST') ? 'config/docker.php' : 'config/config.php';

// Получаем route из URL (или по умолчанию 'users')
$route = $_GET['route'] ?? 'users';

// Разбиваем: '/users' -> ['users'], '/users/5' -> ['users', '5']
$parts = explode('/', $route);

// Определяем контроллер (всегда множественное число)
$controllerName = ucfirst($parts[0]) . 'Controller'; // UsersController

// Определяем действие и параметр
$actionName = 'list'; // По умолчанию - список
$param = null;

// Определяем метод HTTP (для POST-запросов)
$httpMethod = $_SERVER['REQUEST_METHOD'];

// Если есть второй элемент
if (isset($parts[1])) {
    if (is_numeric($parts[1])) {
        $param = (int)$parts[1];

        // /users/5/delete → delete
        if (isset($parts[2]) && $parts[2] === 'delete') {
            $actionName = 'delete';
        }
        // /users/5/edit → edit
        elseif (isset($parts[2]) && $parts[2] === 'edit') {
            $actionName = 'edit';
        } else {
            // GET /users/5 → show
            // POST /users/5 → update
            $actionName = ($httpMethod === 'POST') ? 'update' : 'show';
        }
    } else {
        // /users/add, /users/edit, /users/delete
        $actionName = $parts[1];
    }
}

// Если POST и нет 'add' в URL - это создание
if ($httpMethod === 'POST' && $actionName === 'list') {
    $actionName = 'create';
}

// Подключаем контроллер
$controllerFile = 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $functionName = 'action_' . $actionName;

    if (function_exists($functionName)) {
        $functionName($param);
    } else {
        die("Метод $functionName не найден");
    }
} else {
    die("Контроллер $controllerName не найден");
}