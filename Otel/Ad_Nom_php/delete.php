<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Nom_kom = $_GET['id'];

$check_okaz_dy = mysqli_query($connect, "SELECT COUNT(*) as count FROM `okaz_dy` WHERE `Nom_kom` = $Nom_kom");
$row_okaz_dy = mysqli_fetch_assoc($check_okaz_dy);
$used_in_okaz_dy = $row_okaz_dy['count'] > 0;

$check_zan_nom = mysqli_query($connect, "SELECT COUNT(*) as count FROM `zan_nom` WHERE `Nom_kom` = $Nom_kom");
$row_zan_nom = mysqli_fetch_assoc($check_zan_nom);
$used_in_zan_nom = $row_zan_nom['count'] > 0;

if ($used_in_okaz_dy || $used_in_zan_nom) {
    $error_message = "Удаление невозможно: номер используется в ";
    $tables = [];

    if ($used_in_okaz_dy) {
        $tables[] = "таблице okaz_dy";
    }
    if ($used_in_zan_nom) {
        $tables[] = "таблице zan_nom";
    }

    $error_message .= implode(" и ", $tables) . ".";

    echo '<script>alert("' . htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') . '"); window.location = "http://otel/Ad_Nomera/index5.php";</script>';
    exit;
}

$delete_result = mysqli_query($connect, "DELETE FROM `Nomera` WHERE `Nom_kom` = $Nom_kom");

if ($delete_result) {
    echo '<script>alert("Данные удалены!"); window.location = "http://otel/Ad_Nomera/index5.php";</script>';
} else {
    echo '<script>alert("Ошибка при удалении: ' . htmlspecialchars(mysqli_error($connect), ENT_QUOTES, 'UTF-8') . '"); window.location = "http://otel/Ad_Nomera/index5.php";</script>';
}
?>