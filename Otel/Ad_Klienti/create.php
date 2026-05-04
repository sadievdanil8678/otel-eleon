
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
      <FORM action="../Ad_Kl_php/create.php" method="post">
    <H2>Добавить клиента</H2>
    <SPAN>
        <P>
            <label for="fam">Фамилия</label>
            <input type="text" id="fam" name="Fam" required pattern="[А-Яа-яЁё\- ]+" title="Только кириллические буквы, дефис и пробелы">
        </P>
        <P>
            <label for="im">Имя</label>
            <input type="text" id="im" name="Im" required pattern="[А-Яа-яЁё\- ]+" title="Только кириллические буквы, дефис и пробелы">
        </P>
        <P>
            <label for="otch">Отчество</label>
            <input type="text" id="otch" name="Otch" pattern="[А-Яа-яЁё\- ]*" title="Только кириллические буквы, дефис и пробелы (необязательно)">
        </P>
        <P>
            <label for="nom_ydost">Серия и номер паспорта</label>
            <input type="text" id="nom_ydost" name="Nom_ydost" required pattern="\d{10}" placeholder="XXXXXXXXXX" title="Формат:10 цифр">
        </P>
        <P>
            <label for="data_r">Дата рождения</label>
            <input type="text" id="data_r" name="data_r" required
           placeholder="ГГГГ-ММ-ДД"
           pattern="\d{4}-\d{2}-\d{2}"
           title="Формат: ГГГГ-ММ-ДД (например, 1990-05-15)">
        </P>
        <P>
            <label for="telef">Телефон</label>
            <input type="tel" id="telef" name="telef" required pattern="\+7\s?\(\d{3}\)\s?\d{3}-\d{2}-\d{2}" placeholder="+7 (XXX) XXX-XX-XX" title="Формат: +7 (XXX) XXX-XX-XX">
        </P>
        <P>
            <label for="e_mail">e-mail</label>
            <input type="email" id="e_mail" name="e_mail" required placeholder="example@domain.com" title="Введите корректный email">
        </P>
    </SPAN>
    <input type="submit" value="Добавить клиента">
</FORM>

    </MAIN>
    <FOOTER>
  <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>