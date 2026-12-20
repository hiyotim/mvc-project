<?php
// controllers/OrdersController.php

require_once 'views/layouts/render.php';
require_once 'models/OrderModel.php';
require_once 'models/UserModel.php';
require_once 'models/ProductModel.php';

function action_list() {
    $orders = getOrdersList();
    render('order_list', ['title' => 'Список заказов', 'orders' => $orders]);
}

function action_edit($id = null) {
    if ($id === null) {
        header("Location: /mvc-project/orders");
        exit;
    }

    $order = getOrderById($id);
    if (!$order) {
        http_response_code(404);
        echo "Заказ с ID $id не найден";
        return;
    }

    $users = getUsersList();
    $products = getProductsList();
    render('order_edit', ['title' => 'Редактировать заказ', 'order' => $order, 'users' => $users, 'products' => $products]);
}

function action_update($id = null) {
    if ($id === null) {
        header("Location: /mvc-project/orders");
        exit;
    }

    $user_id = (int)($_POST['user_id'] ?? 0);
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);

    if ($user_id < 1 || $product_id < 1 || $quantity < 1) {
        http_response_code(400);
        echo "Заполните все поля";
        return;
    }

    updateOrder($id, $user_id, $product_id, $quantity);
    header("Location: /mvc-project/orders");
    exit;
}
