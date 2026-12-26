<!-- views/order_list.php -->
<h2><?= $title ?></h2>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Товар</th>
            <th>Количество</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['fio']) ?></td>
                <td><?= htmlspecialchars($order['product_name']) ?></td>
                <td><?= $order['quantity'] ?></td>
                <td>
                    <a href="/orders/<?= $order['id'] ?>/edit">Редактировать</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
