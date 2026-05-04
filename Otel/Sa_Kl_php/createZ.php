<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$Nom_kom = $_POST['Nom_kom'];
$K_post = $_POST['K_post'];
$Data_zas = $_POST['Data_zas'];
$Data_vus = $_POST['Data_vus'];
$komm = $_POST['komm'];

$Nom_kom_escaped = mysqli_real_escape_string($connect, $Nom_kom);
$K_post_escaped = mysqli_real_escape_string($connect, $K_post);
$Data_zas_escaped = mysqli_real_escape_string($connect, $Data_zas);
$Data_vus_escaped = mysqli_real_escape_string($connect, $Data_vus);
$komm_escaped = mysqli_real_escape_string($connect, $komm);

$check_query = "
    SELECT * FROM Zan_nom
    WHERE Nom_kom = '{$Nom_kom_escaped}'
    AND Data_zas <= '{$Data_vus_escaped}'
    AND Data_vus >= '{$Data_zas_escaped}'
";

$check_result = mysqli_query($connect, $check_query);

if ($check_result && mysqli_num_rows($check_result) > 0) {

    echo '<script>
        alert("Ошибка: номер ' . htmlspecialchars($Nom_kom) . ' уже занят в указанный период!\\n\\n" +
        "Проверьте даты заселения и выселения.");
        window.location = "http://otel/Sa_Zan_Klienti/bron.php";
    </script>';
} else {

    $sql = "INSERT INTO Zan_nom (Nom_kom, K_post, Data_zas, Data_vus, Komm)
            VALUES ('{$Nom_kom_escaped}', '{$K_post_escaped}',
                   '{$Data_zas_escaped}', '{$Data_vus_escaped}', '{$komm_escaped}')";

    $result = mysqli_query($connect, $sql);
    if (!$result) {
        $error = mysqli_error($connect);
        echo 'Ошибка MySQL: ' . $error . '<br>';
    } else {
        echo '<script>
            alert("Данные успешно добавлены.");
            window.location = "http://otel/Sa_Zan_nom/index6.php";
        </script>';
    }
}
?>
