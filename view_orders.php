<?php
session_start(); // Запуск сессии

// Подключение к базе данных PostgreSQL
$host = 'postgres';
$dbname = 'maria';
$user = 'postgres';
$password = '1234';
$port = 5432;

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $dateFilter = null; // Переменная для хранения выбранной даты
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_date'])) {
        $dateFilter = $_POST['order_date'];
    }

    // 1. Общее количество заказов по каждому клиенту за выбранную дату
    $stmt = $pdo->prepare("
        SELECT k.name AS client_name, COUNT(o.id) AS total_orders
        FROM klient k
        LEFT JOIN orders o ON k.id = o.klient_id
        WHERE o.created_at::DATE = ?
        GROUP BY k.id
        ORDER BY total_orders DESC
    ");
    $stmt->execute([$dateFilter]);
    $clientOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Средняя стоимость заказов по каждому клиенту за выбранную дату
    $stmt = $pdo->prepare("
        SELECT k.name AS client_name, AVG(o.total_price) AS average_order_value
        FROM klient k
        JOIN orders o ON k.id = o.klient_id
        WHERE o.created_at::DATE = ?
        GROUP BY k.id
    ");
    $stmt->execute([$dateFilter]);
    $averageOrderValues = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Количество товаров на складе
    $stmt = $pdo->query("
        SELECT COUNT(*) AS total_products
        FROM product
    ");
    $totalProducts = $stmt->fetchColumn();

    // 4. Список товаров, заказанных каждым клиентом за выбранную дату
    $stmt = $pdo->prepare("
        SELECT k.name AS client_name, p.name AS product_name, oi.quantity
        FROM klient k
        JOIN orders o ON k.id = o.klient_id
        JOIN order_items oi ON o.id = oi.order_id
        JOIN product p ON oi.product_id = p.id
        WHERE o.created_at::DATE = ?
        ORDER BY k.name, p.name
    ");
    $stmt->execute([$dateFilter]);
    $orderedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 5. Процент попадания товаров в заказ
    $stmt = $pdo->prepare("
        SELECT p.name AS product_name, COUNT(oi.id) AS times_ordered,
               (COUNT(oi.id) * 100.0 / (SELECT COUNT(*) FROM orders WHERE created_at::DATE = ?)) AS order_percentage
        FROM product p
        LEFT JOIN order_items oi ON p.id = oi.product_id
        LEFT JOIN orders o ON oi.order_id = o.id
        WHERE o.created_at::DATE = ?
        GROUP BY p.id
    ");
    $stmt->execute([$dateFilter, $dateFilter]);
    $productOrderPercentages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "<p style='color:red;'>Ошибка: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отчет о заказах</title>
    <link rel="stylesheet" href="style.css"> <!-- Подключите ваш CSS файл -->
</head>
<body>
    <h1>Отчет о заказах за выбранную дату</h1>

    <form method="post">
        <label for="order_date">Выберите дату:</label>
        <input type="date" id="order_date" name="order_date" required>
        <button type="submit">Показать заказы</button>
    </form>

    <!-- Общее количество заказов по каждому клиенту -->
    <h3>Общее количество заказов по каждому клиенту</h3>
    <table border="1">
        <tr>
            <th>Имя клиента</th>
            <th>Количество заказов</th>
        </tr>
        <?php foreach ($clientOrders as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['client_name']) ?></td>
                <td><?= htmlspecialchars($row['total_orders']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Средняя стоимость заказов по каждому клиенту -->
    <h3>Средняя стоимость заказов по каждому клиенту</h3>
    <table border="1">
        <tr>
            <th>Имя клиента</th>
            <th>Средняя стоимость заказа</th>
        </tr>
        <?php foreach ($averageOrderValues as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['client_name']) ?></td>
                <td><?= htmlspecialchars(number_format($row['average_order_value'], 2)) ?> руб.</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Количество товаров на складе -->
    <h3>Количество товаров на складе</h3>
    <p>Всего товаров на складе: <?= htmlspecialchars($totalProducts) ?></p>

    <!-- Список товаров, заказанных каждым клиентом за выбранную дату -->
    <h3>Список товаров, заказанных каждым клиентом:</h3>
    <table border="1">
        <tr>
            <th>Имя клиента</th>
            <th>Название товара</th>
            <th>Количество</th>
        </tr>
        <?php foreach ($orderedProducts as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['client_name']) ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= htmlspecialchars($row['quantity']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Процент попадания товаров в заказ -->
    <h3>Процент попадания товаров в заказ:</h3>
    <table border="1">
        <tr>
            <th>Название товара</th>
            <th>Количество раз заказано</th>
            <th>Процент попадания в заказы</th>
        </tr>
        <?php foreach ($productOrderPercentages as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= htmlspecialchars($row['times_ordered']) ?></td>
                <td><?= htmlspecialchars(number_format($row['order_percentage'], 2)) ?>%</td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
