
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
          <A href="../Ad_Dop_ys/index2.php">
           Услуги</A>
          <A href="../Ad_Okaz_dy/index3.php">Актуальные услуги</A>
          <A href="../Ad_Nomera/index5.php">Номера</A>
          <A href="../Ad_Zan_nom/index6.php">Занятые номера</A>
          <a href="../Sa_Sotrudniki/index4.php">Сотрудники</a>
        </NAV>          
          <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
    <MAIN>
      <FORM action="../Ad_DY_php/create.php" method="post">
        <H2>Добавить новую услугу</H2>
        <SPAN>
          <P><label >Наименование</label> <input type="text" name="Naim"   required></P>
          <P><label >Цена</label> <input type="text" name="Cena"  required></P>
        </SPAN>
          <input type="submit" value="Добавить дополнительную услугу">
      </FORM>

    </MAIN>
    <FOOTER>
  <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>