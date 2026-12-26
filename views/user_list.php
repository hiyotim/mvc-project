<!-- views/user_list.php -->
<h2><?= $title ?></h2>

<!-- Форма поиска -->
<form method="GET" action="/users" class="mb-3">
    <div class="input-group">
        <input type="text" 
               name="q" 
               class="form-control" 
               placeholder="Поиск по ФИО или телефону"
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Найти</button>
        <?php if ($search !== ''): ?>
            <a href="/users" class="btn btn-secondary">Сбросить</a>
        <?php endif; ?>
    </div>
</form>

<p>
    <a href="/users/add" class="btn btn-primary">Добавить</a>
    <span class="text-muted">Всего: <?= $total ?></span>
    <?php if ($search !== ''): ?>
        <span class="text-muted">Найдено по запросу: «<?= htmlspecialchars($search) ?>»</span>
    <?php endif; ?>
</p>

<!-- Таблица -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>ФИО</th>
            <th>Телефон</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($users)): ?>
            <tr>
                <td colspan="4" class="text-center">Ничего не найдено</td>
            </tr>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['iduser'] ?></td>
                    <td><?= htmlspecialchars($user['fio']) ?></td>
                    <td><?= htmlspecialchars($user['tel']) ?></td>
                    <td>
                        <a href="/users/<?= $user['iduser'] ?>/edit" class="btn btn-sm btn-warning">Редактировать</a>
                        <form action="/users/<?= $user['iduser'] ?>/delete" method="POST" style="display:inline;">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Пагинация -->
<nav>
    <ul class="pagination">

        <!-- Назад -->
        <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="/users?page=<?= $page - 1 ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">
                    ← Назад
                </a>
            </li>
        <?php endif; ?>

        <!-- Номера -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="/users?page=<?= $i ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>

        <!-- Вперёд -->
        <?php if ($page < $totalPages): ?>
            <li class="page-item">
                <a class="page-link" href="/users?page=<?= $page + 1 ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>">
                    Вперёд →
                </a>
            </li>
        <?php endif; ?>

    </ul>
</nav>
