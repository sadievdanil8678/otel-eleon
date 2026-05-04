<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Nom = $_GET['id'];

mysqli_query($connect, "DELETE FROM `Zan_nom` WHERE `Zan_nom`.`Nom` = $Nom");

        echo '<script>alert("Данные удалены!")
        window.location = "http://otel/Sa_Zan_nom/index6.php";
       </script>';