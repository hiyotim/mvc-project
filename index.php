<?php
// index.php

require_once 'config/config.php';

$route = $_GET['route'] ?? 'users';
$parts = explode('/', $route);

$controllerName = ucfirst($parts[0]) . 'Controller';
$actionName = 'list';
$param = null;

$httpMethod = $_SERVER['REQUEST_METHOD'];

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
        }
        else {
            // GET /users/5 → show
            // POST /users/5 → update
            $actionName = ($httpMethod === 'POST') ? 'update' : 'show';
        }
    } else {
        $actionName = $parts[1];
    }
}

// POST /users (без ID) → create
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
