<!-- views/user_add.php -->
<h1>Добавить пользователя</h1>

<form action="/mvc-project/users" method="POST">
    <p>
        <label>ФИО:</label><br>
        <input type="text" name="fio" required>
    </p>
    <p>
        <label>Телефон:</label><br>
        <input type="text" name="tel" required>
    </p>
    <p>
        <button type="submit">Сохранить</button>
        <a href="/mvc-project/users">Отмена</a>
    </p>
</form>
