<?php
require_once '../config/connect.php';

$service_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$service_id) {
    die("Ошибка: не указан ID услуги. <a href='javascript:history.back()'>Вернуться назад</a>");
}

$service_query = "SELECT * FROM `Dop_ys` WHERE `K_ysl` = '{$service_id}'";
$service_result = mysqli_query($connect, $service_query);

if (!$service_result || mysqli_num_rows($service_result) == 0) {
    die("Ошибка: услуга не найдена. <a href='javascript:history.back()'>Вернуться назад</a>");
}

$service = mysqli_fetch_assoc($service_result);

$query = "SELECT * FROM Nomera";
$query1 = "SELECT * FROM Dop_ys";
?>
<!DOCTYPE HTML>
<HTML lang="ru">
  <HEAD>
    <TITLE>Элеон — Бронирование услуги</TITLE>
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
      <A href="../Sa_Dop_ys/index2.php">Доп. услуги</A>
      <A href="../Sa_Okaz_dy/index3.php">Заявки на доп. услуги</A>
      <A href="../Sa_Nomera/index5.php">Свободные номера</A>
      <A href="../Sa_Zan_nom/index6.php">Занятые номера</A>
        </NAV>    
          <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
    <MAIN>
      <FORM action="../Sa_DY_php/createO.php" method="post">
        <H2>Бронирование дополнительной услуги</H2>
        <SPAN>
          <input type="hidden" name="K_ysl" value="<?= htmlspecialchars($service['K_ysl']) ?>">

          <P>
            <label>Наименование услуги</label>
            <input
              type="text"
              name="Naim"
              value="<?= htmlspecialchars($service['Naim']) ?>"
              readonly
              style="background-color: #f0f0f0; border: 1px solid #ccc;"
              required
            >
          </P>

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

          <P><label>Дата оказания</label> <input type="date" name="Data_okaz" required></P>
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
        <input type="submit" value="Добавить информацию">
      </FORM>
    </MAIN>
    <FOOTER>
      <p>В случае проблем обращаться к администратору</p>
    </FOOTER>
  </BODY>
</HTML>
