<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Nom= $_POST['Nom'];
$Nom_kom= $_POST['Nom_kom'];
$K_post = $_POST['K_post'];
$Data_zas = $_POST['Data_zas'];
$Data_vus = $_POST['Data_vus'];
$Komm = $_POST['Komm'];

mysqli_query($connect, "UPDATE `Zan_nom` SET `Nom` = '$Nom', `Nom_kom` = '$Nom_kom', `K_post` = '$K_post', `Data_zas` = '$Data_zas', `Data_vus` = '$Data_vus', `Komm` = '$Komm' WHERE `Zan_nom`.`Nom` = $Nom");

echo '<script>alert("Данные успешно обновленны.")
 window.location = "http://otel/Sa_Zan_nom/index6.php";
 </script>';