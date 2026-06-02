<?php
// Подключение к базе данных PostgreSQL
$host = 'postgres';
$dbname = 'maria';
$user = 'postgres';
$password = '1234';
$port = 5432;

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Обработка формы добавления товара
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = $_POST["name"];
    $composition = $_POST["composition"];
    $price = (float)$_POST["price"];
    $gender = $_POST["gender"];
    $quantity = (int)$_POST["quantity"];
    $size = $_POST["size"];
    $image = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'gif', 'png'];
        $filename = $_FILES['image']['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if (!in_array(strtolower($ext), $allowed)) {
            $errorMessage = "Недопустимый тип файла изображения.";
        } else {
            $image_name = uniqid() . '.' . $ext;
            $target_dir = "uploads/";
            $target_file = $target_dir . $image_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image = $target_file;
            } else {
                $errorMessage = "Ошибка загрузки изображения.";
            }
        }
    }

    if (!isset($errorMessage)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO product (name, composition, price, gender, quantity, size, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $composition, $price, $gender, $quantity, $size, $image]);
            $successMessage = "Товар успешно добавлен!";
        } catch (PDOException $e) {
            $errorMessage = "Ошибка добавления товара: " . $e->getMessage();
        }
    }
}

// Обработка формы редактирования товара
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = (int)$_POST["id"];
    $name = $_POST["name"];
    $composition = $_POST["composition"];
    $price = (float)$_POST["price"];
    $gender = $_POST["gender"];
    $quantity = (int)$_POST["quantity"];
    $size = $_POST["size"];
    $image = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'gif', 'png'];
        $filename = $_FILES['image']['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if (!in_array(strtolower($ext), $allowed)) {
            $errorMessage = "Недопустимый тип файла изображения.";
        } else {
            $image_name = uniqid() . '.' . $ext;
            $target_dir = "uploads/";
            $target_file = $target_dir . $image_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image = $target_file;

                // Удаление старого изображения, если оно было
                $oldImage = $pdo->query("SELECT image FROM product WHERE id = $id")->fetchColumn();
                if ($oldImage && file_exists($oldImage)) {
                    unlink($oldImage);
                }
            } else {
                $errorMessage = "Ошибка загрузки изображения.";
            }
        }
    } else {
        // Если изображение не загружалось, берем старое из базы
        $oldImage = $pdo->query("SELECT image FROM product WHERE id = $id")->fetchColumn();
        $image = $oldImage;
    }

    if (!isset($errorMessage)) {
        try {
            $stmt = $pdo->prepare("UPDATE product SET name = ?, composition = ?, price = ?, gender = ?, quantity = ?, size = ?, image = ? WHERE id = ?");
            $stmt->execute([$name, $composition, $price, $gender, $quantity, $size, $image, $id]);
            $successMessage = "Товар успешно изменен!";
        } catch (PDOException $e) {
            $errorMessage = "Ошибка редактирования товара: " . $e->getMessage();
        }
    }
}


// Обработка формы удаления товара
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST["id"];
    try {
        // Получаем путь к изображению перед удалением товара
        $oldImage = $pdo->query("SELECT image FROM product WHERE id = $id")->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM product WHERE id = ?");
        $stmt->execute([$id]);
        // Удаляем изображение с сервера
        if ($oldImage && file_exists($oldImage)) {
            unlink($oldImage);
        }
        $successMessage = "Товар успешно удален!";
    } catch (PDOException $e) {
        $errorMessage = "Ошибка удаления товара: " . $e->getMessage();
    }
}

// Получение товаров из базы данных
try {
    $stmt = $pdo->query("SELECT * FROM product");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка получения товаров: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_product.css">
    <link rel="stylesheet" href="admin_styles.css">
    <link rel="preconnect" href="" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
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
                <li><a hhref="unisex.php">unisexual</a></li>
            </ul>
            <div class="admin-buttons">  <!-- Кнопки администратора -->
                 <ul><li><a href="add_product.php">Добавить товар</a></li><li><a href="view_clients.php">Просмотр клиентов</a></li><li><a href="view_orders.php">Просмотр заказов</a></li></ul>
            
            </div>
            <div class="icons">
                <a href="likes.php"><img src="photo/like.png" alt="Иконка 1"></a>
                <a href="bag.php"><img src="photo/bag.png" alt="Иконка 2"></a>
                <a href="human.php"><img src="photo/human.png" alt="Иконка 3"></a>
            </div>
    </header>
    <main>
        <div class="container">
            <h1>Товары</h1>
            <?php if (isset($successMessage)): ?>
                <p style="color: green; text-align: center;"><?= $successMessage ?></p>
            <?php endif; ?>
            <?php if (isset($errorMessage)): ?>
                <p style="color: red; text-align: center;"><?= $errorMessage ?></p>
            <?php endif; ?>

            <div class="add-product-form">
                <h2>Добавить товар</h2>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <label for="name">Название:</label>
                    <input type="text" name="name" id="name" required><br>
                    <label for="composition">Состав:</label>
                    <textarea name="composition" id="composition" required></textarea><br>
                    <label for="price">Цена:</label>
                    <input type="number" name="price" id="price" step="0.01" required><br>
                    <label for="gender">Пол:</label>
                    <select name="gender" id="gender" required>
                        <option value="жен">Женский</option>
                        <option value="муж">Мужской</option>
                        <option value="ун">Унисекс</option>
                    </select><br>
                    <label for="quantity">Количество:</label>
                    <input type="number" name="quantity" id="quantity" required><br>
                    <label for="size">Размер:</label>
                    <input type="text" name="size" id="size" required><br>
                    <label for="image">Изображение:</label>
                    <input type="file" name="image" id="image" accept="image/*"><br>
                    <input type="submit" value="Добавить">
                </form>
            </div>


            <h2>Список товаров</h2>
            <table class="product-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Состав</th>
                        <th>Цена</th>
                        <th>Пол</th>
                        <th>Количество</th>
                        <th>Размер</th>
                        <th>Изображение</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="action" value="edit">
                            <tr>
                                <td><?= $product['id'] ?></td>
                                <td><input type="text" name="name" value="<?= $product['name'] ?>" required></td>
                                <td><textarea name="composition" required><?= $product['composition'] ?></textarea></td>
                                <td><input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required></td>
                                <td>
                                    <select name="gender" required>
                                        <option value="жен" <?= ($product['gender'] === 'жен') ? 'selected' : '' ?>>Женский</option>
                                        <option value="муж" <?= ($product['gender'] === 'муж') ? 'selected' : '' ?>>Мужской</option>
                                        <option value="ун" <?= ($product['gender'] === 'ун') ? 'selected' : '' ?>>Унисекс</option>
                                    </select>
                                </td>
                                <td><input type="number" name="quantity" value="<?= $product['quantity'] ?>" required></td>
                                <td><input type="text" name="size" value="<?= $product['size'] ?>" required></td>
                                <td>
                                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" style="max-width: 100px;"><br>
                                    <input type="file" name="image" accept="image/*">
                                </td>
                                <td>
                                    <input type="submit" value="Сохранить">
                                </td>
                            </tr>
                        </form>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h2>Удалить товар</h2>
            <form method="post">
                <label for="delete_id">Введите ID товара:</label>
                <input type="number" name="id" id="delete_id" required>
                <input type="hidden" name="action" value="delete">
                <input type="submit" value="Удалить">
            </form>
        </div>
    </main>
</body>
</html>