<!-- views/user_edit.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Редактировать пользователя</title>
</head>
<body>
    <h1>Редактировать пользователя #<?= $user['iduser'] ?></h1>

    <form action="/mvc-project/users/<?= $user['iduser'] ?>" method="POST">
        <p>
            <label>ФИО:</label><br>
            <input type="text" name="fio"
                   value="<?= htmlspecialchars($user['fio']) ?>" required>
        </p>
        <p>
            <label>Телефон:</label><br>
            <input type="text" name="tel"
                   value="<?= htmlspecialchars($user['tel']) ?>" required>
        </p>
        <p>
            <button type="submit">Сохранить</button>
            <a href="/mvc-project/users">Отмена</a>
        </p>
    </form>
</body>
</html>
