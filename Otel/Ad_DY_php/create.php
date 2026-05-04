<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';


$Naim = $_POST['Naim'];
$Cena = $_POST['Cena'];


$sql = "INSERT INTO Dop_ys (Naim, Cena)" .
"VALUES ('{$Naim}', '{$Cena}')";

    $result=mysqli_query($connect,$sql);
    if(!$result){
        $error = mysqli_error($connect);
        echo('Ошибка mysql: '. $error."</br>");
       }else {
        echo '<script>alert("Данные успешно добавлены.")
        window.location = "http://otel/Ad_Dop_ys/index2.php";
        </script>';
       }
