<?php
    session_start();
?>
<!DOCTYPE html>
<html>
    <head>
    <title>Главная страница</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_styles.css">
    <link rel="preconnect" href="" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
    <link href="" rel="stylesheet">

    <script>
        window.onload = function() {
            const messageDiv = document.createElement('div');
            <?php
            $message = '';
            $class = '';
            $admin_buttons = ''; // Добавляем переменную для кнопок администратора

            if (isset($_SESSION['login_success'])) {
                if ($_SESSION['login_success'] === true) {
                    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                        $message = "Вход от специалиста!";
                        $class = 'message';
                        $admin_buttons = '<li><a href="add_product.php">Добавить товар</a></li><li><a href="view_clients.php">Просмотр клиентов</a></li><li><a href="view_orders.php">Просмотр заказов</a></li>'; // HTML-код для кнопок
                    } else {
                        $message = "Вход успешен!";
                        $class = 'message';
                    }
                } else {
                    $message = "Неверный логин или пароль.";
                    $class = 'error';
                }
            }

            if($message !== ''){
                echo "messageDiv.className = '" . $class . "';";
                echo "messageDiv.textContent = '" . $message . "';";
                echo "document.body.appendChild(messageDiv);";
            }
            // НЕ УДАЛЯЕМ $_SESSION['login_success'] и $_SESSION['role'] ЗДЕСЬ!
            ?>
        };
    </script>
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
                <a href="likes.php"><img src="photo/like.png" alt="Иконка 1"></a>
                <a href="bag.php"><img src="photo/bag.png" alt="Иконка 2"></a>
                <a href="human.php"><img src="photo/human.png" alt="Иконка 3"></a>
            </div>
    </header>
    <main class="text">
        Rent the Runway
    </main>
    <div class="image-container">
        <img src="photo/модель5.jpg" alt="кофта">
        <img src="photo/модель.jpg" alt="Юбка2">
        <img src="photo/модель6.jpg" alt="костюм">
    </div>
    <main class="past_text">
        New collection
    </main>
    <div class="image-container two-images">
        <img src="clothes/Юбка.jpg" alt="Изображение 4">
        <img src="clothes/юбка3.jpg" alt="Изображение 5">
    </div>
</body>
</html>
