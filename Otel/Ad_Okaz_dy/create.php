<?php
require_once '../config/connect.php';

$queryNomera = "SELECT Nom_kom FROM Nomera ORDER BY Nom_kom";
$queryDopYsy = "SELECT K_ysl, Naim FROM Dop_ys ORDER BY Naim";

$resultNomera = mysqli_query($connect, $queryNomera);
$resultDopYsy = mysqli_query($connect, $queryDopYsy);

if (!$resultNomera || !$resultDopYsy) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
?>

<!DOCTYPE HTML>
<HTML lang="ru">
<HEAD>
    <TITLE>Элеон</TITLE>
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
            <A href="../GlavnayaAd.htm">Главная</A>
            <A href="../Ad_Klienti/index1.php">Клиенты</A>
            <A href="../Ad_Dop_ys/index2.php">Услуги</A>
            <A href="../Ad_Okaz_dy/index3.php">Актуальные услуги</A>
            <A href="../Ad_Nomera/index5.php">Номера</A>
            <A href="../Ad_Zan_nom/index6.php">Занятые номера</A>
            <a href="../Sa_Sotrudniki/index4.php">Сотрудники</a>
        </NAV>
        <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
    <MAIN>
        <FORM action="../Ad_ODY_php/create.php" method="post">
            <H2>Новая информация</H2>
            <SPAN>
                <!-- Выпадающий список услуг -->
                <P>
                    <label>Наименование услуги</label>
                    <select name="K_ysl" required>
                        <?php while ($row = mysqli_fetch_assoc($resultDopYsy)): ?>
                            <option value="<?php echo htmlspecialchars($row['K_ysl']); ?>">
                                <?php echo htmlspecialchars($row['Naim']); ?>
            </option>
                        <?php endwhile; ?>
            </select>
                </P>
                <P>
            <label>Номер комнаты</label>
            <select name="Nom_kom" required>
                <?php while ($row = mysqli_fetch_assoc($resultNomera)): ?>
            <option value="<?php echo htmlspecialchars($row['Nom_kom']); ?>">
                <?php echo htmlspecialchars($row['Nom_kom']); ?>
            </option>
                <?php endwhile; ?>
            </select>
        </P>
        <P>
            <label>Дата оказания</label>
            <input type="date" name="Data_okaz" required>
        </P>

        <P>
            <label>Статус услуги</label>
            <select name="Status" required>
                <option value="Активна">Активна</option>
                <option value="Выполнена">Выполнена</option>
                <option value="Отменена">Отменена</option>
                <option value="В ожидании">В ожидании</option>
                <option value="Запланирована">Запланирована</option>
            </select>
        </P>
    </SPAN>
    <INPUT type="submit" value="Добавить информацию">
</FORM>
</MAIN>
<FOOTER>
    <P>В случае проблем обращаться к администратору</P>
</FOOTER>
</BODY>
</HTML>
