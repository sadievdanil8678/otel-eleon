<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';


$Fam = $_POST['Fam'];
$Im = $_POST['Im'];
$Otch = $_POST['Otch'];
$Nom_ydost = $_POST['Nom_ydost'];
$data_r = $_POST['data_r'];
$telef = $_POST['telef'];
$e_mail = $_POST['e_mail'];

$sql = "INSERT INTO Klient (Fam, Im, Otch, Nom_ydost, data_r, telef, e_mail)" .
"VALUES ('{$Fam}', '{$Im}', '{$Otch}', '{$Nom_ydost}', '{$data_r}', '{$telef}','{$e_mail}')";

    $result=mysqli_query($connect,$sql);
    if(!$result){
        $error = mysqli_error($connect);
        echo('Ошибка mysql: '. $error."</br>");
       }else {
        echo '<script>alert("Данные успешно добавлены.")
        window.location = "http://otel/Sa_Klienti/index1.php";
        </script>';
       }
