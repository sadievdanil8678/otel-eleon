<?php
require_once '../config/connect.php';

$client_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$client_id) {
    die("Ошибка: не указан ID клиента. <a href='javascript:history.back()'>Вернуться назад</a>");
}

$client_query = "SELECT K_post, CONCAT(Fam, ' ', Im, ' ', Otch) AS fio FROM Klient WHERE K_post = '{$client_id}'";
$client_result = mysqli_query($connect, $client_query);

if (!$client_result || mysqli_num_rows($client_result) == 0) {
    die("Ошибка: клиент не найден. <a href='javascript:history.back()'>Вернуться назад</a>");
}

$client = mysqli_fetch_assoc($client_result);

$query = "SELECT * FROM Nomera";
$query1 = "SELECT K_post, CONCAT(Fam, ' ', Im, ' ', Otch) AS fio FROM Klient";
?>
<!DOCTYPE HTML>
<HTML lang="ru">
<HEAD>
    <TITLE>Элеон — Бронирование номера</TITLE>
    <META charset="utf-8">
    <LINK href="../css/style2.css" type="text/css" rel="stylesheet">
    <LINK rel="shortcut icon" href="../pic/logo1.ico" type="image/x-icon">
    <LINK rel="preconnect" href="https://fonts.googleapis.com">
    <LINK rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <LINK href="https://fonts.googleapis.com/css2?family=Cormorant+Unicase&family=Libre+Franklin:wght@100&display=swap" rel="stylesheet">
</HEAD>
<BODY>
    <HEADER>
        <A href="../GlavnayaAD.htm"><IMG src="../pic/form.png" alt="Логотип"></A>
        <NAV>
            <A href="../GlavnayaAD.htm">Главная</A>
            <A href="../Sa_Klienti/index1.php">Клиенты</A>
            <A href="../Sa_Dop_ys/index2.php">Доп. услуги</A>
            <A href="../Sa_Okaz_dy/index3.php">Заявки на доп. услуги</A>
            <A href="../Sa_Nomera/index5.php">Свободные номера</A>
            <A href="../Sa_Zan_nom/index6.php">Занятые номера</A>
        </NAV>
        <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
    <MAIN>
        <FORM action="../Sa_Kl_php/createZ.php" method="post">
            <H2>Новая информация о бронировании</H2>
            <SPAN>
                <P><label>Номер комнаты</label>
                    <select name="Nom_kom" required>
                        <option value="">Выберите номер</option>
                        <?php
                        if ($result = mysqli_query($connect, $query)) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='" . htmlspecialchars($row['Nom_kom']) . "'>" . htmlspecialchars($row['Nom_kom']) . "</option>";
                            }
                            mysqli_free_result($result);
                        }
                        ?>
                    </select>
                </P>
                <P>
                    <label>ФИО клиента</label>
                    <input
                type="text"
                name="fio_client"
                value="<?= htmlspecialchars($client['fio']) ?>"
                readonly
                style="background-color: #f0f0f0; border: 1px solid #ccc;"
                required
            >
            <input type="hidden" name="K_post" value="<?= htmlspecialchars($client['K_post']) ?>">
                </P>

                <P><label>Дата заезда</label> <input type="date" name="Data_zas" required></P>
                <P><label>Дата выезда</label> <input type="date" name="Data_vus" required></P>
                <P><label>Комментарий</label> <input type="text" name="komm"></P>
            </SPAN>
            <input type="submit" value="Добавить информацию">
        </FORM>
    </MAIN>
    <FOOTER>
        <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
</BODY>
</HTML>
