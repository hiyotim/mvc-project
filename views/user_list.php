<!-- views/user_list.php -->
<h1>Пользователи</h1>

<form method="GET" action="/mvc-project/users" class="mb-3">
    <input type="search" name="q" placeholder="Имя или телефон" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Найти</button>
    <?php if ($search !== ''): ?>
        <a href="/mvc-project/users">Сбросить</a>
    <?php endif; ?>
</form>

<?php if (empty($users)): ?>
    <p><?= $search !== '' ? 'Ничего не найдено' : 'Нет данных' ?></p>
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

<?php if ($totalPages > 1): ?>
    <?php $query = $search !== '' ? '&amp;q=' . urlencode($search) : ''; ?>
    <nav aria-label="Страницы пользователей">
        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?><?= $query ?>">Назад</a></li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= $query ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?><?= $query ?>">Вперёд</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<a href="/mvc-project/users/add">Добавить пользователя</a>
