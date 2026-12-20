<!-- views/user_item.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Информация о пользователе</title>
</head>
<body>
    <h1>Информация о пользователе</h1>

    <p>ID: <?= $user['iduser'] ?></p>
    <p>ФИО: <?= htmlspecialchars($user['fio']) ?></p>
    <p>Телефон: <?= htmlspecialchars($user['tel']) ?></p>

</body>
</html>
