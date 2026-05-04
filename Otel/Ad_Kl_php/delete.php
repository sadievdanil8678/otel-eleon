<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_post = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Klient` WHERE `Klient`.`K_post` = $K_post");

echo '<script>alert("Данные удалены!")
 window.location = "http://otel/Ad_Klienti/index1.php";
 </script>';
