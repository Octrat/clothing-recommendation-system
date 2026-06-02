<?php
session_start();

if (!isset($_SESSION['klient_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a href="home.php">Главная</a>
    <a href="likes.php">Избранное</a>
    <a href="bag.php">Корзина</a>
</header>

<main>
    <h1>Личный кабинет</h1>
    <p>Вы вошли в аккаунт.</p>

    <a href="likes.php">Мои понравившиеся товары</a><br>
    <a href="bag.php">Моя корзина</a><br>
    <a href="logout.php">Выйти</a>
</main>
</body>
</html>
