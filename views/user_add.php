<!-- views/user_add.php -->
<h2>Добавить пользователя</h2>

<form action="/users" method="POST">
    <div class="mb-3">
        <label for="fio" class="form-label">ФИО:</label>
        <input type="text" name="fio" id="fio" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="tel" class="form-label">Телефон:</label>
        <input type="text" name="tel" id="tel" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Сохранить</button>
    <a href="/users" class="btn btn-secondary">Отмена</a>
</form>
