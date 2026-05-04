<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';


$Nom_kom = $_POST['Nom_kom'];
$Klass = $_POST['Klass'];
$Kolvo_mest = $_POST['Kolvo_mest'];
$Stoimost = $_POST['Stoimost'];
$Opisanie = $_POST['Opisanie'];

$sql = "INSERT INTO nomera (Nom_kom, Klass, Kolvo_mest, Stoimost, Opisanie)" .
"VALUES ('{$Nom_kom}', '{$Klass}', '{$Kolvo_mest}', '{$Stoimost}', '{$Opisanie}')";

    $result=mysqli_query($connect,$sql);
    if(!$result){
        $error = mysqli_error($connect);
        echo('Ошибка mysql: '. $error."</br>");
       }else {
        echo '<script>alert("Данные успешно добавлены.")
        window.location = "http://otel/Ad_Nomera/index5.php";
        </script>';
       }
