<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_sot= $_POST['K_sot'];
$Im= $_POST['Im'];
$Fam = $_POST['Fam'];
$Otech = $_POST['Otech'];
$Login = $_POST['Login'];
$Pass = $_POST['Pass'];

mysqli_query($connect, "UPDATE `Sotrudniki` SET `K_sot` = '$K_sot', `Im` = '$Im', `Fam` = '$Fam', `Otech` = '$Otech', `Login` = '$Login', `Pass` = '$Pass' WHERE `Sotrudniki`.`K_sot` = $K_sot");

echo '<script>alert("Данные успешно обновленны.")
 window.location = "http://otel/Sa_Sotrudniki/index4.php";
 </script>';