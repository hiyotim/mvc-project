<!-- views/order_list.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Список заказов</title>
</head>
<body>
    <h1>Заказы</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Товар</th>
            <th>Количество</th>
            <th>Дата создания</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['fio']) ?></td>
                <td><?= htmlspecialchars($order['product_name']) ?></td>
                <td><?= $order['quantity'] ?></td>
                <td><?= htmlspecialchars($order['created_at']) ?></td>
                <td><a href="/mvc-project/orders/<?= $order['id'] ?>/edit">Редактировать</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
