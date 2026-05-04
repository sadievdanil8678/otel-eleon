<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Nom_kom = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Nomera` WHERE `Nomera`.`Nom_kom` = $Nom_kom");

echo '<script>alert("Данные удалены!")
 window.location = "http://otel/Sa_Nomera/index5.php";
 </script>';
