<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_sot = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Sotrudniki` WHERE `Sotrudniki`.`K_sot` = $K_sot");

echo '<script>alert("Данные удалены!")
 window.location = "http://otel/Sa_Sotrudniki/index4.php";
 </script>';
