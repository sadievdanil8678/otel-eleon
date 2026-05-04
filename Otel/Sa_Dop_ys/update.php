<?php

    require_once '../config/connect.php';

    $K_ysl = $_GET['id'];

    $Ys = mysqli_query($connect, "SELECT * FROM `Dop_ys` WHERE `K_ysl` = '$K_ysl'");

    $Ys = mysqli_fetch_assoc($Ys);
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
      <A href="../GlavnayaSA.htm"><IMG src="../pic/form.png" alt="Логотип"></a>
        <NAV>
          <A href="../GlavnayaSA.htm">Главная</A>
          <A href="../Sa_Klienti/index1.php">Клиенты</A>
          <A href="../Sa_Dop_ys/index2.php">
           Услуги</A>
          <A href="../Sa_Okaz_dy/index3.php">Актуальные услуги</A>
          <A href="../Sa_Sotrudniki/index4.php">Сотрудники</A>
          <A href="../Sa_Nomera/index5.php">Номера</A>
          <A href="../Sa_Zan_nom/index6.php">Занятые номера</A>
        </NAV>      
          <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
    <MAIN>
      <FORM action="../Sa_DY_php/update.php" method="post">
        <H2>Обновление данных</H2>
        <SPAN>
          <P><label >Код услуги</label> <input type="text" name="K_ysl" value="<?= $Ys['K_ysl'] ?>" required></P>
          <P><label >Наименование</label> <input type="text" name="Naim" value="<?= $Ys['Naim'] ?>"  required></P>
          <P><label >Цена</label> <input type="text" name="Cena" value="<?= $Ys['Cena'] ?>" required></P>
        </SPAN>
          <input  type="submit" value="Обновить данные">
      </FORM>
    </MAIN>
    <FOOTER>
  <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>
