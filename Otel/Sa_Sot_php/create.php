<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Im= $_POST['Im'];
$Fam = $_POST['Fam'];
$Otech = $_POST['Otech'];
$Login = $_POST['Login'];
$Pass = $_POST['Pass'];


$sql = "INSERT INTO Sotrudniki (Im, Fam, Otech, Login, Pass)" .
"VALUES ('{$Im}', '{$Fam}', '{$Otech}', '{$Login}', '{$Pass}')";

    $result=mysqli_query($connect,$sql);
    if(!$result){
        $error = mysqli_error($connect);
        echo('Ошибка mysql: '. $error."</br>");
       }else {
        echo '<script>alert("Данные успешно добавлены.")
        window.location = "http://otel/Sa_Sotrudniki/index4.php";
        </script>';
       }
