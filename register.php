<?php
session_start();

// Подключение к базе данных PostgreSQL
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
        $email = $_POST["email"];
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $role = $_POST["role"];
    
        // Просто вставляем данные в таблицу KLIENT
        $stmt = $conn->prepare("INSERT INTO KLIENT (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);
    
        $_SESSION['success_message'] = "Регистрация успешна! Теперь вы можете войти.";
        header("Location: login.php");
        exit();
    }
    
} catch(PDOException $e) {
    // Обработка ошибок подключения к базе данных
    $_SESSION['error_message'] = "Ошибка подключения к базе данных: " . $e->getMessage();
    header("Location: register.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
<title>Регистрация</title>
</head>
<body>

<h1>Регистрация</h1>

<?php
if(isset($_SESSION['error_message'])){
    echo "<p style='color:red;'>".$_SESSION['error_message']."</p>";
    unset($_SESSION['error_message']);
}
?>

<form method="post">
    Имя: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Пароль: <input type="password" name="password" required><br>
    Роль:
    <select name="role">
        <option value="user">Пользователь</option>
        <option value="admin">Администратор</option>
    </select><br>
    <input type="submit" value="Зарегистрироваться">
</form>

</body>
</html>
