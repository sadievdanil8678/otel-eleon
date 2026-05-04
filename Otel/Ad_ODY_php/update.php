<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Kod = isset($_POST['Kod']) ? mysqli_real_escape_string($connect, $_POST['Kod']) : '';
$K_ysl = isset($_POST['K_ysl']) ? mysqli_real_escape_string($connect, $_POST['K_ysl']) : '';
$Nom_kom = isset($_POST['Nom_kom']) ? mysqli_real_escape_string($connect, $_POST['Nom_kom']) : '';
$Data_okaz = isset($_POST['Data_okaz']) ? mysqli_real_escape_string($connect, $_POST['Data_okaz']) : '';
$Status = isset($_POST['Status']) ? mysqli_real_escape_string($connect, $_POST['Status']) : 'Активна';

// Проверяем, что все обязательные поля заполнены
if (empty($Kod) || empty($K_ysl) || empty($Nom_kom) || empty($Data_okaz)) {
    echo '<script>
        alert("Ошибка: все поля обязательны для заполнения.");
        window.location = "../Ad_Okaz_dy/index3.php";
    </script>';
    exit();
}

$sql = "UPDATE `Okaz_dy`
          SET `usluga` = '$K_ysl',
              `Nom_kom` = '$Nom_kom',
              `Data_okaz` = '$Data_okaz',
              `Status` = '$Status'
          WHERE `Kod` = '$Kod'";

$result = mysqli_query($connect, $sql);

if (!$result) {
    $error = mysqli_error($connect);
    echo 'Ошибка mysql: ' . $error . '<br>';
    echo '<script>
        setTimeout(function() {
            window.location = "../Ad_Okaz_dy/index3.php";
        }, 3000);
    </script>';
} else {
    echo '<script>
        alert("Данные успешно обновлены.");
        window.location = "../Ad_Okaz_dy/index3.php";
    </script>';
}
?>
