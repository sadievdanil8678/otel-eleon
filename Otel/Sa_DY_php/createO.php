<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_ysl = isset($_POST['K_ysl']) ? mysqli_real_escape_string($connect, $_POST['K_ysl']) : '';
$Nom_kom = isset($_POST['Nom_kom']) ? mysqli_real_escape_string($connect, $_POST['Nom_kom']) : '';
$Data_okaz = isset($_POST['Data_okaz']) ? mysqli_real_escape_string($connect, $_POST['Data_okaz']) : '';
$Status = isset($_POST['Status']) ? mysqli_real_escape_string($connect, $_POST['Status']) : 'Активна';

if (empty($K_ysl) || empty($Nom_kom) || empty($Data_okaz)) {
    echo '<script>
        alert("Ошибка: все поля обязательны для заполнения.");
        window.location = "../Sa_Okaz_dy/index3.php";
    </script>';
    exit();
}

$sql = "INSERT INTO Okaz_dy (usluga, Nom_kom, Data_okaz, Status)
          VALUES ('{$K_ysl}', '{$Nom_kom}', '{$Data_okaz}', '{$Status}')";

$result = mysqli_query($connect, $sql);

if (!$result) {
    $error = mysqli_error($connect);
    echo 'Ошибка mysql: ' . $error . '<br>';
    echo '<script>
        setTimeout(function() {
            window.location = "../Sa_Okaz_dy/index3.php";
        }, 3000);
    </script>';
} else {
    echo '<script>
        alert("Данные успешно добавлены.");
        window.location = "../Sa_Okaz_dy/index3.php";
    </script>';
}
?>
