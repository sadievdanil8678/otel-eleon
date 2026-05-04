<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Nom_kom = $_POST['Nom_kom'];
$Klass = $_POST['Klass'];
$Kolvo_mest = $_POST['Kolvo_mest'];
$Stoimost = $_POST['Stoimost'];
$Opisanie = $_POST['Opisanie'];


mysqli_query($connect, "UPDATE `Nomera` SET
    `Nom_kom` = '$Nom_kom',
    `Klass` = '$Klass',
    `Kolvo_mest` = '$Kolvo_mest',
    `Stoimost` = '$Stoimost',
    `Opisanie` = '$Opisanie'
    WHERE `Nom_kom` = $Nom_kom");

echo '<script>
    alert("Данные успешно обновлены.");
    window.location.href = "../Ad_Nomera/index5.php";
</script>';
?>
