<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';


if (!empty($search)) {
    $query = "
        SELECT o.*, d.Naim 
        FROM `Okaz_dy` o
        LEFT JOIN `dop_ys` d ON o.usluga = d.K_ysl
        WHERE 
            o.Kod LIKE '%{$search_escaped}%' OR
            d.Naim LIKE '%{$search_escaped}%' OR  /* теперь ищем и по наименованию */
            o.Nom_kom LIKE '%{$search_escaped}%' OR
            o.Data_okaz LIKE '%{$search_escaped}%' OR 
            o.Status LIKE '%{$search_escaped}%'
    ";
} else {
    $query = "
        SELECT o.*, d.Naim 
        FROM `Okaz_dy` o
        LEFT JOIN `dop_ys` d ON o.usluga = d.K_ysl
    ";
}


$result = mysqli_query($connect, $query);
if (!$result) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
$ODY = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE HTML>
<HTML lang="ru">
  <HEAD>
    <TITLE>Элеон</TITLE>
    <META charset="utf-8">
    <LINK href="../css/style4.css?<?= time()?>" type="text/css" rel="stylesheet">
    <LINK rel="shortcut icon" href="../pic/logo.png" type="image/x-icon">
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
          <A href="../Sa_Sotrudniki/index4.php">Сотрудники</A>
        </NAV>    
          <A href="../index.htm"><IMG src="../pic/vh.png" alt="Выход из системы"></A>
    </HEADER>
<main>
        <div class="search-container">
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Поиск по услугам..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <h1>Информация об актуальных услугах</h1>
        <table>
            <thead>
                <tr>
                    <th>Код актуальной услуги</th>
                    <th>Наименование услуги</th>
                    <th>Номер комнаты</th>
                    <th>Дата оказания</th>
                    <th>Статус</th>
            <th colspan="2">Действия</th>
                </tr>
            </thead>
            <tbody class="tb">
                <?php foreach ($ODY as $service): ?>
                <tr>
                    <td><?= htmlspecialchars($service['Kod']) ?></td>
                        <td><?= htmlspecialchars($service['Naim']) ?></td>
                        <td><?= htmlspecialchars($service['Nom_kom']) ?></td>
                        <td><?= htmlspecialchars($service['Data_okaz']) ?></td>
                        <td><?= htmlspecialchars($service['Status']) ?></td>
                        <td><a href="update.php?id=<?= urlencode($service['Kod']) ?>">Изменить</a></td>
                        <td><a href="../Sa_ODY_php/delete.php?id=<?= urlencode($service['Kod']) ?>">Удалить</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="create.php" class="add-client-button">Добавить новую информацию</a>
    </main>
    <FOOTER>
<p>В случае проблем обращаться к ответственному за ИС</p>
    </FOOTER>
  </BODY>
</HTML>

