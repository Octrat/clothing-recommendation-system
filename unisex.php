<?php
session_start(); // Запуск сессии

// Подключение к базе данных
$host = 'postgres';
$dbname = 'maria';
$user = 'postgres';
$password = '1234';
$port = 5432;

try {
    // Создаем соединение с базой данных
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Устанавливаем режим обработки ошибок

    //Modified Query to include unisex products.  This query should only retrieve unisex products.  The original query included women's products as well.
    $stmt = $pdo->query("SELECT * FROM product WHERE gender = 'unisex'"); // Corrected query
    $unisexProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Ошибка получения товаров: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Товары для всех</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="style_wm.css">
        <link rel="stylesheet" href="admin_styles.css">
        <link rel="preconnect" href="">
        <link rel="preconnect" href="" crossorigin>
        <link href="" rel="stylesheet">
    </head>
<body>
    <header>
        <div class="top">
            <img src="icon.png" class="icon">
            <!-- <a href="info.html" class="head">Shop</a> -->
        </div>
            <ul class="main-nav">  <!-- Основное меню -->
                <li><a href="women.php">women</a></li>
                <li><a href="men.php">men</a></li>
                <li><a href="unisex.php">unisexual</a></li>
            </ul>
            <div class="admin-buttons">  <!-- Кнопки администратора -->
                <?php 
                if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                    echo '<ul><li><a href="add_product.php">Добавить товар</a></li><li><a href="view_clients.php">Просмотр клиентов</a></li><li><a href="view_orders.php">Просмотр заказов</a></li></ul>';
                }
                ?>
            </div>
        <div class="icons">
            <a href="like.html"><img src="photo/like.png" alt="Иконка 1"></a>
            <a href="bag.php"><img src="photo/bag.png" alt="Иконка 2"></a>
            <a href="human.html"><img src="photo/human.png" alt="Иконка 3"></a>
        </div>
    </header>
    <main class="product-catalog">
        <h1>Товары для всех</h1>
        <div class="product-grid">
            <?php foreach ($unisexProducts as $product): ?>  <!-- Corrected variable name -->
                <div class="product-item">
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                    <h3><?= $product['name'] ?></h3>
                    <p>Состав: <?= $product['composition'] ?></p>
                    <p>Размер: <?= $product['size'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
