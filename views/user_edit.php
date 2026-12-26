<!-- views/user_edit.php -->
<h2>Редактировать пользователя #<?= $user['iduser'] ?></h2>

<form action="/users/<?= $user['iduser'] ?>" method="POST">
    <div class="mb-3">
        <label for="fio" class="form-label">ФИО:</label>
        <input type="text" name="fio" id="fio" class="form-control"
               value="<?= htmlspecialchars($user['fio']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="tel" class="form-label">Телефон:</label>
        <input type="text" name="tel" id="tel" class="form-control"
               value="<?= htmlspecialchars($user['tel']) ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Сохранить</button>
    <a href="/users" class="btn btn-secondary">Отмена</a>
</form>
