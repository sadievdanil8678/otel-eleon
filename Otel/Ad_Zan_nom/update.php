<?php
require_once '../config/connect.php';

$Nom = $_GET['id'];
$query = "SELECT * FROM Nomera";
$query1 = "SELECT K_post, CONCAT(Fam, ' ', Im, ' ', Otch) AS fio FROM Klient"; // Обновлённый запрос для ФИО

$Nom = mysqli_query($connect, "SELECT * FROM `Zan_nom` WHERE `Nom` = '$Nom'");
$Nom = mysqli_fetch_assoc($Nom);
?>
<!DOCTYPE HTML>
<HTML lang="ru">
<HEAD>
    <TITLE>Элеон</TITLE>
    <META charset="utf-8">
    <LINK href="../css/style2.css?<?= time()?>" type="text/css" rel="stylesheet">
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
        <FORM action="../Ad_ZN_php/update.php" method="post">
            <H2>Обновление данных</H2>
            <SPAN>
                <P><label>Номер заявки</label> <input type="text" name="Nom" value="<?= $Nom['Nom'] ?>" required></P>
                <P><label>Номер комнаты</label> 
                <select name="Nom_kom">
                    <?php 
                    if ($result = mysqli_query($connect, $query)) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . $row['Nom_kom'] . "'>" . $row['Nom_kom'] . "</option>";
                        }
                        mysqli_free_result($result);
                    }
                    ?>
                </select>
                </P>
                <P><label>Код клиента</label>
                <select name="K_post">
                    <?php 
                    if ($result = mysqli_query($connect, $query1)) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . htmlspecialchars($row['K_post']) . "'>" . htmlspecialchars($row['fio']) . "</option>";
                        }
                        mysqli_free_result($result);
                    }
                    ?>
                </select>
                </P>
                <P><label>Дата заезда</label> <input type="Date" name="Data_zas" value="<?= $Nom['Data_zas'] ?>" required></P>
                <P><label>Дата выезда</label> <input type="Date" name="Data_vus" value="<?= $Nom['Data_vus'] ?>" required></P>
            </SPAN>
            <input type="submit" value="Обновить данные">
        </FORM>
    </MAIN>
    <FOOTER>
        <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
</BODY>
</HTML>
