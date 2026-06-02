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

    // Получаем список клиентов и их заказов
    $stmt = $pdo->prepare("
        SELECT c.id AS klient_id, c.name AS login, o.id AS order_id
        FROM klient c
        LEFT JOIN orders o ON c.id = o.klient_id
        ORDER BY c.name
    ");
    $stmt->execute();
    $clientsOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Проверяем, есть ли данные
    if ($clientsOrders) {
        echo "<h2>Список клиентов и их заказы</h2>";
        echo "<table class='stats-table' border='1'>"; // Добавлен класс 'stats-table'
        echo "<tr><th>ID Клиента</th><th>Логин</th><th>Номер Заказа</th></tr>";
    
        foreach ($clientsOrders as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['klient_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['login']) . "</td>";
            echo "<td>" . htmlspecialchars($row['order_id'] ?? 'Нет заказа') . "</td>"; 
            echo "</tr>";
        }
    
        echo "</table>";
    } else {
        echo "Нет данных о клиентах и заказах.";
    }
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>Ошибка: " . $e->getMessage() . "</p>";
}
?>
<!DOCTYPE html>
<html lang="ru"> <!-- Добавлен атрибут lang для указания языка страницы -->
<head>
    <meta charset="UTF-8"> <!-- Установлен правильный набор символов -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Добавлен мета-тег для адаптивности -->
    <title>Понравившиеся</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="stylviewklient.css">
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