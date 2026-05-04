<?php
    require_once '../config/connect.php';

    $K_post = $_GET['id'];

    $stmt = mysqli_prepare($connect, "SELECT * FROM `Klient` WHERE `K_post` = ?");
    mysqli_stmt_bind_param($stmt, "i", $K_post);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $Kl = mysqli_fetch_assoc($result);

    if (!$Kl) {
        die("Клиент с указанным ID не найден");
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
      <FORM action="../Ad_Kl_php/update.php" method="post">
        <!-- Скрытое поле для передачи ID клиента -->
        <input type="hidden" name="K_post" value="<?= htmlspecialchars($Kl['K_post']) ?>">

        <H2>Обновление данных клиента</H2>
        <SPAN>
          <P><label for="fam">Фамилия</label> <input type="text" id="fam" name="Fam" value="<?= htmlspecialchars($Kl['Fam']) ?>" required maxlength="50"></P>
          <P><label for="im">Имя</label> <input type="text" id="im" name="Im" value="<?= htmlspecialchars($Kl['Im']) ?>" required maxlength="50"></P>
          <P><label for="otch">Отчество</label> <input type="text" id="otch" name="Otch" value="<?= htmlspecialchars($Kl['Otch']) ?>" maxlength="50"></P>
          <P><label for="nom_ydost">Номер удостоверения</label> <input type="text" id="nom_ydost" name="Nom_ydost" value="<?= htmlspecialchars($Kl['Nom_ydost']) ?>" required maxlength="20"></P>

          <!-- Добавленные поля -->
          <P><label for="data_r">Дата рождения</label> <input type="date" id="data_r" name="data_r" value="<?= htmlspecialchars($Kl['data_r']) ?>" required></P>
          <P><label for="telef">Телефон</label> <input type="tel" id="telef" name="telef" value="<?= htmlspecialchars($Kl['telef']) ?>" required pattern="\+7\s?\(\d{3}\)\s?\d{3}-\d{2}-\d{2}" placeholder="+7 (XXX) XXX-XX-XX"></P>
          <P><label for="e_mail">e‑mail</label> <input type="email" id="e_mail" name="e_mail" value="<?= htmlspecialchars($Kl['e_mail']) ?>" placeholder="example@domain.com"></P>
        </SPAN>
        <input type="submit" value="Обновить данные">
      </FORM>
    </MAIN>
    <FOOTER>
      <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>
