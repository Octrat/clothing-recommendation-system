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

    // Получение идентификатора товара
    if (isset($_POST['product_id'])) {
        $productId = $_POST['product_id'];
        $klientId = $_SESSION['klient_id'];

        // Проверяем, существует ли товар
        $stmt = $pdo->prepare("SELECT price FROM product WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            $totalPrice = $product['price']; // Получаем цену товара

            // Добавляем товар в корзину
            $stmt = $pdo->prepare("
                INSERT INTO cart (klient_id, product_id, created_at, status, total_price, quantity) 
                VALUES (?, ?, CURRENT_TIMESTAMP, 'в процессе', ?, 1) 
                ON CONFLICT (klient_id, product_id) 
                DO UPDATE SET quantity = cart.quantity + 1, total_price = (cart.quantity + 1) * ?
            ");
            // Убедитесь, что передаете цену как число (например, не как строку)
            $stmt->execute([$klientId, $productId, floatval($totalPrice), floatval($totalPrice)]);
            echo "Товар добавлен в корзину!";
        } else {
            echo "Товар не найден.";
        }
    } else {
        echo "Идентификатор товара не передан.";
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
// Отображение товаров в корзине
if (isset($_SESSION['klient_id'])) {
    $klientId = $_SESSION['klient_id'];
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.price FROM cart c JOIN product p ON c.product_id = p.id WHERE c.klient_id = ?");
    $stmt->execute([$klientId]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($cartItems) {
        echo "<h2>Корзина</h2>";
        foreach ($cartItems as $item) {
            echo '<div class="cart-item">';
            echo '<h3>' . htmlspecialchars($item['name']) . '</h3>';
            echo '<p>Цена: ' . htmlspecialchars($item['price']) . ' руб.</p>';
            echo '<p>Количество: ' . htmlspecialchars($item['quantity']) . '</p>';
            echo '</div>';
        }

        // Кнопка для оформления заказа
        echo '<form action="checkout.php" method="POST">';
        echo '<input type="submit" value="Оформить заказ">';
        echo '</form>';
    } else {
        echo "Ваша корзина пуста.";
    }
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