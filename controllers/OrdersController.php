<?php
// controllers/OrdersController.php

require_once 'models/OrderModel.php';
require_once 'models/UserModel.php';
require_once 'models/ProductModel.php';

// Функция для рендеринга (как в UsersController)
function render($view, $data = []) {
    extract($data);

    ob_start();
    include "views/$view.php";
    $content = ob_get_clean();

    include 'views/layouts/header.php';
    echo $content;
    include 'views/layouts/footer.php';
}

// GET /orders — список
function action_list() {
    $orders = getOrdersList();

    render('order_list', [
        'orders' => $orders,
        'title' => 'Список заказов'
    ]);
}

// GET /orders/5/edit
function action_edit($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /orders");
        exit;
    }

    // 2. Получаем заказ
    $order = getOrderById($id);

    // 3. Если не найден — 404
    if (!$order) {
        http_response_code(404);
        echo "Заказ с ID $id не найден";
        return;
    }

    // 4. Получаем списки для <select>
    $users = getUsersList();
    $products = getProductsList();

    // 5. Показываем форму
    render('order_edit', [
        'order' => $order,
        'users' => $users,
        'products' => $products,
        'title' => 'Редактировать заказ'
    ]);
}

// POST /orders/5
function action_update($id = null) {
    // 1. Проверяем ID
    if ($id === null) {
        header("Location: /orders");
        exit;
    }

    // 2. Получаем данные из формы
    $user_id = (int)($_POST['user_id'] ?? 0);
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);

    // 3. Валидация
    if ($user_id <= 0 || $product_id <= 0 || $quantity <= 0) {
        http_response_code(400);
        echo "Заполните все поля";
        return;
    }

    // 4. Обновляем
    updateOrder($id, $user_id, $product_id, $quantity);

    // 5. Редирект на список
    header("Location: /orders");
    exit;
}
