<!-- views/layouts/header.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'Мой проект' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <header class="bg-dark text-white p-3 mb-4">
        <div class="container">
            <h1><a href="/users" class="text-white">Мой проект</a></h1>
            <nav>
                <a href="/users" class="text-white">Пользователи</a>
            </nav>
        </div>
    </header>
    <main class="container">
