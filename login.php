<?php
session_start(); // Запуск сессии

// Подключение к базе данных
$host = 'postgres';
$dbname = 'maria';
$user = 'postgres';
$password = '1234';
$port = 5432;

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $password = $_POST["password"];
    
        try {
            $stmt = $conn->prepare("SELECT * FROM KLIENT WHERE name = ?");
            $stmt->execute([$name]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
            if ($user && password_verify($password, $user["password"])) {
                $_SESSION['login_success'] = true;
                $_SESSION['klient_id'] = $user['id']; // Устанавливаем клиентский ID в сессии
                $_SESSION['role'] = $user['role']; // Добавлено: сохраняем роль пользователя в сессии
                header("Location: home.php");
                exit();
            } else {
                $_SESSION['login_error'] = "Неверный логин или пароль.";
                header("Location: login.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Ошибка подключения к базе данных: " . $e->getMessage();
            header("Location: login.php");
            exit();
        }
    }
} catch (PDOException $e) {
    echo "<p style='color:red; text-align: center;'>Ошибка подключения к базе данных: " . $e->getMessage() . "</p>";
} catch (Error $e) {
    echo "<p style='color:red; text-align: center;'>Ошибка: " . $e->getMessage() . "</p>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Моя страница</title>
    <link rel="stylesheet" href="styleopen.css">  <!-- Подключение файла стилей -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
    </head>
<body>

<form method="post">
    <h1 style="color:black;"> Вход </h1>
    Имя: <input type="text" name="name" required><br>
    Пароль: <input type="password" name="password" required><br>
    <input type="submit" value="Войти">
</form>

</body>
</html>
