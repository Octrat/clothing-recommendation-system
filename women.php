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

    $stmt = $pdo->query("SELECT * FROM product WHERE gender = 'жен'");
    $womenProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка получения товаров: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    // Логируем содержимое сессии, если необходимо
    error_log(print_r($_SESSION, true)); // Записываем в лог

    if (!isset($_SESSION['klient_id'])) {
        echo json_encode(['error' => 'Вы не авторизованы.']);
        exit;
    }

    $userId = $_SESSION['klient_id']; // Получаем ID пользователя из сессии
    $productId = $_POST['product_id']; // Получаем ID продукта из POST-запроса

    try {
        // Проверяем, есть ли продукт в избранном
        $stmt = $pdo->prepare("SELECT 1 FROM liked_products WHERE klient_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        
        if ($stmt->fetchColumn() > 0) {
            // Если продукт уже в избранном, удаляем его
            $stmt = $pdo->prepare("DELETE FROM liked_products WHERE klient_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            $message = "Товар удален из избранного!";
        } else {
            // Если продукта нет в избранном, добавляем его
            $stmt = $pdo->prepare("INSERT INTO liked_products (klient_id, product_id) VALUES (?, ?)");
            $stmt->execute([$userId, $productId]);
            $message = "Товар добавлен в избранное!";
        }
        // Возвращаем JSON-ответ для AJAX
        echo json_encode(['message' => $message]);
        exit; // Важно завершить выполнение скрипта после отправки JSON
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="ru"> <!-- Добавлен атрибут lang для указания языка страницы -->
<head>
    <meta charset="UTF-8"> <!-- Установлен правильный набор символов -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Добавлен мета-тег для адаптивности -->
    <title>Товары для женщин</title>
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
            <a href="human.php"><img src="photo/human.png" alt="Иконка 3"></a>
        </div>
    </header>
    <main class="product-catalog">
        <div class="product-grid">
            <?php foreach ($womenProducts as $product): ?>
                <div class="product-item">
                    <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES) ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>">
                    <h3><?= htmlspecialchars($product['name'], ENT_QUOTES) ?></h3>
                    <p>Состав: <?= htmlspecialchars($product['composition'], ENT_QUOTES) ?></p>
                    <p>Размер: <?= htmlspecialchars($product['size'], ENT_QUOTES) ?></p>
                    <p>Цена: <?= htmlspecialchars($product['price'], ENT_QUOTES) ?></p>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id'], ENT_QUOTES) ?>">
                        <button type="submit"><img src="photo/like.png" alt="Like" class="like-icon" style="width: 30px; height: 30px;"></button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <script>
    $(document).ready(function() {
        $('.product-item form').submit(function(event) {
            event.preventDefault(); // Предотвращаем стандартную отправку формы
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: 'women.php',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.message) {
                        alert(response.message);
                        // Обновляем likes.php через AJAX (нужно реализовать функцию updateLikes)
                        updateLikes();
                    } else if (response.error) {
                        alert('Ошибка: ' + response.error);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Ошибка AJAX: ' + error);
                }
            });
        });
    });

    function updateLikes() {
        $.ajax({
            url: 'likes.php',
            success: function(data) {
                // Обновляем содержимое блока с избранными товарами
                $('#liked-products').html(data);
            }
        });
    }
    </script>
</body>
</html>
