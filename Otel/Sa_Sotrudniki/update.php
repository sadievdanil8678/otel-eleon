<?php

    require_once '../config/connect.php';

    $K_sot = $_GET['id'];

    $Sot = mysqli_query($connect, "SELECT * FROM `Sotrudniki` WHERE `K_sot` = '$K_sot'");

    $Sot = mysqli_fetch_assoc($Sot);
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
            <a href="../GlavnayaAd.htm">Главная</a>
            <a href="../Ad_Klienti/index1.php">Клиенты</a>
            <a href="../Ad_Dop_ys/index2.php">Услуги</a>
            <a href="../Ad_Okaz_dy/index3.php">Актуальные услуги</a>
            <a href="../Ad_Nomera/index5.php">Номера</a>
            <a href="../Ad_Zan_nom/index6.php">Занятые номера</a>
            <A href="../Sa_Sotrudniki/index4.php">Сотрудники</A>
        </NAV>    
          <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
    <MAIN>
      <FORM action="../Sa_Sot_php/update.php" method="post">
        <H2>Обновление данных</H2>
        <SPAN>
          <P><label >Код сотрудника</label> <input type="text" name="K_sot" value="<?= $Sot['K_sot'] ?>" required></P>
          <P><label >Имя</label> <input type="text" name="Im" value="<?= $Sot['Im'] ?>" required></P>
          <P><label >Фамилия</label> <input type="text" name="Fam" value="<?= $Sot['Fam'] ?>"  required></P>
          <P><label >Отчество</label> <input type="text" name="Otech" value="<?= $Sot['Otech'] ?>" required></P>
          <P><label >Логин</label> <input type="text" name="Login" value="<?= $Sot['Login'] ?>" required></P>
          <P><label >Пароль</label> <input type="text" name="Pass" value="<?= $Sot['Pass'] ?>" required></P>
        </SPAN>
          <input  type="submit" value="Обновить данные">
      </FORM>
    </MAIN>
    <FOOTER>
  <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>
