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

    // Объединенный запрос для получения общей статистики по каждому клиенту
    $stmt = $pdo->prepare("
        SELECT k.name AS client_name, 
               COUNT(DISTINCT o.id) AS total_orders,
               SUM(oi.quantity) AS total_products_ordered,
               AVG(o.total_price) AS average_order_value,
               SUM(o.total_price) AS total_spent,
               p.name AS product_name,
               oi.quantity,
               p.gender,
               p.size,
               o.created_at::DATE AS order_date,
               o.status AS order_status,
               (COUNT(oi.id) * 100.0 / NULLIF((SELECT COUNT(*) FROM orders WHERE created_at::DATE = ?), 0)) AS order_percentage
        FROM klient k
        LEFT JOIN orders o ON k.id = o.klient_id AND o.created_at::DATE = ?
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN product p ON oi.product_id = p.id
        WHERE o.created_at::DATE = ? OR o.created_at::DATE IS NULL
        GROUP BY k.id, p.id, oi.quantity, p.gender, p.size, o.created_at, o.status
        ORDER BY k.name, o.created_at
    ");
    $stmt->execute([$dateFilter, $dateFilter, $dateFilter]);
    $clientOrderDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отчет по заказам</title>
</head>
<body>
    <h1>Отчет по заказам</h1>

    <form method="post">
        <label for="order_date">Выберите дату:</label>
        <input type="date" id="order_date" name="order_date" required>
        <input type="submit" value="Показать отчет">
    </form>

    <?php if ($dateFilter): ?>
        <h2>Отчет за <?= htmlspecialchars($dateFilter) ?></h2>

        <table border="1">
            <tr>
                <th>Имя клиента</th>
                <th>Всего заказов</th>
                <th>Общее количество заказанных товаров</th>
                <th>Средняя стоимость заказов</th>
                <th>Общие затраты клиента</th>
                <th>Название товара</th>
                <th>Количество</th>
                <th>Пол (gender)</th>
                <th>Размер (size)</th>
                <th>Дата заказа</th>
                <th>Статус заказа</th>
                <th>Процент попадания в заказы</th>
            </tr>
            <?php foreach ($clientOrderDetails as $row): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['client_name'] ?? '') ?>
                        <?php if ($row['total_orders'] == 0): ?>
                            <span style="color: red;">(Позвонить клиенту)</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['total_orders'] ?? 0) ?></td>
                    <td><?= htmlspecialchars($row['total_products_ordered'] ?? 0) ?></td>
                    <td><?= htmlspecialchars(number_format($row['average_order_value'] ?? 0, 2)) ?> ₽</td>
                    <td><?= htmlspecialchars(number_format($row['total_spent'] ?? 0, 2)) ?> ₽</td>
                    <td><?= htmlspecialchars($row['product_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['quantity'] ?? 0) ?></td>
                    <td><?= htmlspecialchars($row['gender'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['size'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['order_date'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['order_status'] ?? '') ?></td>
                    <td><?= htmlspecialchars(number_format($row['order_percentage'] ?? 0, 2)) ?>%</td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
