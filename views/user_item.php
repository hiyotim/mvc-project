<!-- views/user_item.php -->
<h2>Пользователь #<?= $user['iduser'] ?></h2>

<table class="table">
    <tr>
        <th>ID</th>
        <td><?= $user['iduser'] ?></td>
    </tr>
    <tr>
        <th>ФИО</th>
        <td><?= htmlspecialchars($user['fio']) ?></td>
    </tr>
    <tr>
        <th>Телефон</th>
        <td><?= htmlspecialchars($user['tel']) ?></td>
    </tr>
</table>

<p>
    <a href="/users" class="btn btn-secondary">← Назад к списку</a>
    <a href="/users/<?= $user['iduser'] ?>/edit" class="btn btn-warning">Редактировать</a>
</p>
