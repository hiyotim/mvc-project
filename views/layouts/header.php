<!-- views/layouts/header.php -->
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Мой проект') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/mvc-project/users">Мой проект</a>
        <div class="navbar-nav flex-row gap-3">
            <a class="nav-link" href="/mvc-project/users">Пользователи</a>
            <a class="nav-link" href="/mvc-project/orders">Заказы</a>
        </div>
    </div>
</nav>
<main class="container mt-4">
