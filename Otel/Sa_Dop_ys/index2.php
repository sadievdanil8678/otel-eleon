<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';

if (!empty($search)) {
    $query = "SELECT * FROM `Dop_ys` WHERE
        `K_ysl` LIKE '%{$search_escaped}%' OR
        `Naim` LIKE '%{$search_escaped}%' OR
        `Cena` LIKE '%{$search_escaped}%'";
} else {
    $query = "SELECT * FROM `Dop_ys`";
}

$result = mysqli_query($connect, $query);
if (!$result) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
$Ys = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE HTML>
<HTML lang="ru">
  <HEAD>
    <TITLE>Элеон</TITLE>
    <META charset="utf-8">
    <LINK href="../css/style1.css" type="text/css" rel="stylesheet">
    <LINK rel="shortcut icon" href="../pic/logo.png" type="image/x-icon">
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
        <div class="search-container">
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Поиск по услугам..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <H1>Информация об услугах</H1>
        <table>
            <thead>
                <tr>
                    <th>Код услуги</th>
            <th>Наименование</th>
            <th>Цена</th>
            <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($Ys as $service): ?>
                <tr>
            <td><?= htmlspecialchars($service['K_ysl']) ?></td>
            <td><?= htmlspecialchars($service['Naim']) ?></td>
            <td><?= htmlspecialchars($service['Cena']) ?></td>
            <td><a href="bron.php?id=<?= urlencode($service['K_ysl']) ?>">Забронировать услугу</a></td>
          </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="create.php" class="add-client-button" class="add-client-button">Добавить новую услугу</a>
    </MAIN>
    <FOOTER>
<p>В случае проблем обращаться к ответственному за ИС</p>
    </FOOTER>
  </BODY>
</HTML>
