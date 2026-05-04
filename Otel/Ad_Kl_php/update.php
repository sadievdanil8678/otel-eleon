<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$K_post = $_POST['K_post'];
$Fam = $_POST['Fam'];
$Im = $_POST['Im'];
$Otch = $_POST['Otch'];
$Nom_ydost = $_POST['Nom_ydost'];
$data_r = $_POST['data_r'];
$telef = $_POST['telef'];
$e_mail = $_POST['e_mail'];


mysqli_query($connect, "UPDATE `Klient` SET
    `Fam` = '$Fam',
    `Im` = '$Im',
    `Otch` = '$Otch',
    `Nom_ydost` = '$Nom_ydost',
    `data_r` = '$data_r',
    `telef` = '$telef',
    `e_mail` = '$e_mail'
    WHERE `K_post` = $K_post");

echo '<script>
    alert("Данные успешно обновлены.");
    window.location.href = "../Ad_Klienti/index1.php";
</script>';
?>
