<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Kod = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Okaz_dy` WHERE `Okaz_dy`.`Kod` = $Kod");

echo '<script>alert("Данные удалены!")
 window.location = "http://otel/Sa_Okaz_dy/index3.php";
 </script>';
