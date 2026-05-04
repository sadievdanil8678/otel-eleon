<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_ysl= $_POST['K_ysl'];
$Naim = $_POST['Naim'];
$Cena = $_POST['Cena'];

mysqli_query($connect, "UPDATE `Dop_ys` SET `K_ysl` = '$K_ysl', `Naim` = '$Naim', `Cena` = '$Cena' WHERE `Dop_ys`.`K_ysl` = $K_ysl");

echo '<script>alert("Данные успешно обновленны.")
 window.location = "http://otel/Ad_Dop_ys/index2.php";
 </script>';