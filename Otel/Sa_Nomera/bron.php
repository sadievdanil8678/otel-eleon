<?php
require_once '../config/connect.php';

$room_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$room_id) {
    die("Ошибка: не указан номер комнаты. <a href='javascript:history.back()'>Вернуться назад</a>");
}

$room_query = "SELECT * FROM Nomera WHERE Nom_kom = '{$room_id}'";
$room_result = mysqli_query($connect, $room_query);

if (!$room_result || mysqli_num_rows($room_result) == 0) {
    die("Ошибка: номер не найден. <a href='javascript:history.back()'>Вернуться назад</a>");
}

$room = mysqli_fetch_assoc($room_result);

$client_query = "SELECT K_post, CONCAT(Fam, ' ', Im, ' ', Otch) AS fio FROM Klient";
$client_result = mysqli_query($connect, $client_query);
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
        <FORM action="../Sa_Nom_php/createZ.php" method="post">
            <H2>Новая информация о бронировании</H2>
            <SPAN>
                <P>
                    <label>Номер комнаты</label>
                    <input
                        type="text"
                        name="Nom_kom"
                        value="<?= htmlspecialchars($room['Nom_kom']) ?>"
                        readonly
                        style="background-color: #f0f0f0; border: 1px solid #ccc;"
                        required
                    >
                </P>

                <P>
                    <label>Клиент</label>
                    <select name="K_post" required>
                        <option value="">Выберите клиента</option>
                        <?php while ($client = mysqli_fetch_assoc($client_result)): ?>
                            <option value="<?= htmlspecialchars($client['K_post']) ?>">
                                <?= htmlspecialchars($client['fio']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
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
