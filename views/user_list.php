<!-- views/user_list.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Список пользователей</title>
</head>
<body>
    <h1>Пользователи</h1>

    <?php if (empty($users)): ?>
        <p>Нет данных</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Телефон</th>
                <th>Действия</th>
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['iduser'] ?></td>
                    <td><?= htmlspecialchars($user['fio']) ?></td>
                    <td><?= htmlspecialchars($user['tel']) ?></td>
                    <td>
                        <a href="/mvc-project/users/<?= $user['iduser'] ?>/edit">Редактировать</a>
                        <form action="/mvc-project/users/<?= $user['iduser'] ?>/delete"
                              method="POST" style="display:inline;">
                            <button type="submit" onclick="return confirm('Удалить пользователя?')">
                                Удалить
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

<a href="/mvc-project/users/add">Добавить пользователя</a>
</body>
</html>