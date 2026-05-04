<?php
    require_once '../config/connect.php';

    $Nom_kom = $_GET['id'];

    $stmt = mysqli_prepare($connect, "SELECT * FROM `Nomera` WHERE `Nom_kom` = ?");
    mysqli_stmt_bind_param($stmt, "i", $Nom_kom);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $Nom = mysqli_fetch_assoc($result);

    if (!$Nom) {
        die("Номер с указанным ID не найден");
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
      <FORM action="../Ad_Nom_php/update.php" method="post">

        <H2>Обновление данных номера</H2>
        <span>
               <p>
                <label for="Nom_kom">ID номера</label>
                <input type="text" id="Nom_kom" name="Nom_kom" value="<?= htmlspecialchars($Nom['Nom_kom']) ?>" readonly>
            </p>
            <p>
                <label for="Klass">Тип номера</label>
                <input type="text" id="Klass" name="Klass" value="<?= htmlspecialchars($Nom['Klass']) ?>" required placeholder="Стандарт, Люкс, Апартаменты и т. д.">
            </p>
            <p>
                <label for="Kolvo_mest">Количество мест</label>
                <input type="number" id="Kolvo_mest" name="Kolvo_mest" value="<?= intval($Nom['Kolvo_mest']) ?>" required min="1" placeholder="Число гостей">
            </p>
            <p>
                <label for="Stoimost">Цена за сутки</label>
                <input type="number" id="Stoimost" name="Stoimost" value="<?= floatval($Nom['Stoimost']) ?>" required min="0" step="0.01" placeholder="Стоимость в рублях">
            </p>
            <p>
                <label for="Opisanie">Описание</label>
                <textarea id="Opisanie" name="Opisanie" rows="4" placeholder="Удобства, особенности номера"><?= htmlspecialchars($Nom['Opisanie']) ?></textarea>
            </p>
            </span>
        <input type="submit" value="Обновить данные">
      </FORM>
    </MAIN>
    <FOOTER>
      <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>
