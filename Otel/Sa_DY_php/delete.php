<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_ysl = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Dop_ys` WHERE `Dop_ys`.`K_ysl` = $K_ysl");

echo '<script>alert("Данные удалены!")
 window.location = "http://otel/Sa_Dop_ys/index2.php";
 </script>';
