<?php
error_reporting(-1);
header('Content-Type: text/html; charset=UTF-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';

if (!empty($search)) {
    $query = "SELECT * FROM `Klient` WHERE 
        `Fam` LIKE '%{$search_escaped}%' OR
        `Im` LIKE '%{$search_escaped}%' OR
        `Otch` LIKE '%{$search_escaped}%' OR
        `Nom_ydost` LIKE '%{$search_escaped}%' OR
        `data_r` LIKE '%{$search_escaped}%' OR
        `telef` LIKE '%{$search_escaped}%' OR
        `e_mail` LIKE '%{$search_escaped}%' OR
        `K_post` LIKE '%{$search_escaped}%'";
} else {
    $query = "SELECT * FROM `Klient`";
}

$result = mysqli_query($connect, $query);
if (!$result) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
$Kl = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE HTML>
<HTML lang="ru">
  <HEAD>
    <TITLE>Элеон</TITLE>
    <META charset="utf-8">
    <LINK href="../css/style4.css" type="text/css" rel="stylesheet">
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
     <main>
        <div class="search-container">
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Поиск по клиентам..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <h1>Информация о клиентах</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фамилия</th>
                    <th>Имя</th>
                    <th>Отчество</th>
                    <th>Номер документа</th>
                    <th>Дата рождения</th>
                    <th>Телефон</th>
                    <th>Email</th>
                    <th>Действия</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="tb">
                <?php foreach ($Kl as $client): ?>
                <tr>
                    <td><?= htmlspecialchars($client['K_post']) ?></td>
                    <td><?= htmlspecialchars($client['Fam']) ?></td>
                    <td><?= htmlspecialchars($client['Im']) ?></td>
                    <td><?= htmlspecialchars($client['Otch']) ?></td>
                    <td><?= htmlspecialchars($client['Nom_ydost']) ?></td>
                    <td><?= htmlspecialchars($client['data_r']) ?></td>
                    <td><?= htmlspecialchars($client['telef']) ?></td>
                    <td><?= htmlspecialchars($client['e_mail']) ?></td>
                    <td><a href="update.php?id=<?= urlencode($client['K_post']) ?>">Изменить</a></td>
                    <td><a href="bron.php?id=<?= urlencode($client['K_post']) ?>">Забронировать номер</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="create.php" class="add-client-button">Добавить нового клиента</a>
    </main>
    <FOOTER>
<p>В случае проблем обращаться к ответственному за ИС</p>
    </FOOTER>
  </BODY>
</HTML>

