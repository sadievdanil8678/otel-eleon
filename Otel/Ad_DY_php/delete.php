<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Kod = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Dop_ys` WHERE `K_ysl` = $Kod");

echo '<script>alert("Данные удалены!")
 window.location = "http://otel/Ad_Dop_ys/index2.php";
 </script>';
