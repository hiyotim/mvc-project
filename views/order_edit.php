<!-- views/order_edit.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Редактировать заказ</title>
</head>
<body>
    <h1>Редактировать заказ #<?= $order['id'] ?></h1>

    <form action="/mvc-project/orders/<?= $order['id'] ?>" method="POST">
        <p>
            <label>Пользователь:</label><br>
            <select name="user_id" required>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['iduser'] ?>" <?= $u['iduser'] == $order['user_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['fio']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label>Товар:</label><br>
            <select name="product_id" required>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $order['product_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label>Количество:</label><br>
            <input type="number" name="quantity" min="1" value="<?= $order['quantity'] ?>" required>
        </p>
        <p>
            <button type="submit">Сохранить</button>
            <a href="/mvc-project/orders">Отмена</a>
        </p>
    </form>
</body>
</html>
