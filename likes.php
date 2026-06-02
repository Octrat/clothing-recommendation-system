<?php
session_start(); // Запуск сессии

// Подключение к базе данных
$host = 'postgres';
$dbname = 'maria';
$user = 'postgres';
$password = '1234';
$port = 5432;

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if (!isset($_SESSION['klient_id'])) {
        echo json_encode(['error' => 'Вы не авторизованы.']);
        exit;
    }

    $klientId = $_SESSION['klient_id'];
    
    $stmt = $pdo->prepare("SELECT p.* FROM product p JOIN liked_products lp ON p.id = lp.product_id WHERE lp.klient_id = ?");
    $stmt->execute([$klientId]);
    $likedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($likedProducts as $product) {
        echo '<div class="liked-product">';
        echo '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
        echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
        echo '<p>Состав: ' . htmlspecialchars($product['composition']) . '</p>';
        echo '<p>Размер: ' . htmlspecialchars($product['size']) . '</p>';
        echo '<p>Цена: ' . htmlspecialchars($product['price']) . '</p>';
        echo '<form action="bag.php" method="POST">';
        echo '<input type="hidden" name="product_id" value="' . htmlspecialchars($product['id']) . '">';
        echo '<input type="submit" value="Добавить в корзину">';
        echo '</form>';
        echo '</div>';
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru"> <!-- Добавлен атрибут lang для указания языка страницы -->
<head>
    <meta charset="UTF-8"> <!-- Установлен правильный набор символов -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Добавлен мета-тег для адаптивности -->
    <title>Понравившиеся</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_clothes.css">
    <link rel="stylesheet" href="admin_styles.css">
    
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <!-- Исправлено на правильный URL -->
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet"> <!-- Исправлен на правильный URL -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Подключение jQuery -->
</head>
<body>
<header>
        <div class="top">
            <img src="icon.png" class="icon">
        </div>
        <ul class="main-nav">
            <li><a href="women.php">women</a></li>
            <li><a href="men.php">men</a></li>
            <li><a href="unisex.php">unisexual</a></li>
        </ul>
        <div class="admin-buttons">
            <?php 
            if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                echo '<ul><li><a href="add_product.php">Добавить товар</a></li><li><a href="view_clients.php">Просмотр клиентов</a></li><li><a href="view_orders.php">Просмотр заказов</a></li></ul>';
            }
            ?>
        </div>
        <div class="icons">
            <a href="likes.php"><img src="photo/like.png" alt="Иконка 1"></a>
            <a href="bag.php"><img src="photo/bag.png" alt="Иконка 2"></a>
            <a href="human.html"><img src="photo/human.png" alt="Иконка 3"></a>
        </div>
    </header>
    
    </body>
</html>