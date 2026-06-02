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

    // Перемещение товаров из корзины в заказы
    $stmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.price FROM cart c JOIN product p ON c.product_id = p.id WHERE c.klient_id = ?");
    $stmt->execute([$klientId]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($cartItems) {
        // Рассчитываем общую стоимость заказа
        $totalPrice = 0;

        foreach ($cartItems as $item) {
            // Считаем общую цену для всех товаров в заказе
            $totalPrice += $item['price'] * $item['quantity'];
        }

        // Добавляем заказ в таблицу orders
        $stmt = $pdo->prepare("INSERT INTO orders (klient_id, total_price, status) VALUES (?, ?, 'в процессе')");
        $stmt->execute([$klientId, $totalPrice]);

        // Получаем ID последнего вставленного заказа
        $orderId = $pdo->lastInsertId();

        // Добавляем товары в таблицу order_items
        foreach ($cartItems as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$orderId, $item['product_id'], $item['quantity']]);
        }

        // Очищаем корзину после оформления заказа
        $stmt = $pdo->prepare("DELETE FROM cart WHERE klient_id = ?");
        $stmt->execute([$klientId]);

        // Выводим сообщение об успешном оформлении заказа
        echo "Заказ успешно оформлен и статус обновлен на 'выполнен'!";
        
        // Кнопка для возвращения на главный экран
        echo '<br><br>';
        echo '<form action="home.php" method="get">';
        echo '<input type="submit" value="Вернуться на главный экран">';
        echo '</form>';
    } else {
        echo "Ваша корзина пуста, ничего не оформлено.";
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
?>
