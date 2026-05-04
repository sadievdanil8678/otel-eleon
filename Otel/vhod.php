<?php

$host = 'localhost'; 
$username = 'root';
$password = '';
$dbname = 'otel'; 

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$login = mysqli_real_escape_string($conn, $_POST['login']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$sql = "SELECT * FROM sotrudniki WHERE Login = '$login' AND Pass = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $role = $row['Login']; 

    switch ($role) {
        case 'admin':
            header('Location: http://otel/GlavnayaAd.htm');
            exit();
        case 'menedger':
            header('Location: http://otel/GlavnayaSA.htm');
            exit();
        default:
            echo "Роль не определена. Пожалуйста, обратитесь к администратору.";
            exit();
    }
} else {
    echo "Неверный логин или пароль. Пожалуйста, попробуйте снова.";
    echo "<br><a href='javascript:history.back()'>Вернуться назад</a>";
}

$conn->close();
?>
