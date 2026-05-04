<?php
error_reporting(-1);
header('Content-Type: text/html; charset=UTF-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';

if (!empty($search)) {
    $query = "
        SELECT 
            zn.*, 
            k.Fam, 
            k.Im, 
            k.Otch
        FROM `Zan_nom` zn
        LEFT JOIN `klient` k ON zn.K_post = k.K_post
        WHERE 
            zn.Nom LIKE '%{$search_escaped}%' OR
            zn.Nom_kom LIKE '%{$search_escaped}%' OR
            k.Fam LIKE '%{$search_escaped}%' OR 
            k.Im LIKE '%{$search_escaped}%' OR 
            k.Otch LIKE '%{$search_escaped}%' OR
            zn.Data_zas LIKE '%{$search_escaped}%' OR
            zn.Data_vus LIKE '%{$search_escaped}%' OR
            zn.Komm LIKE '%{$search_escaped}%'
    ";
} else {
    $query = "
        SELECT 
            zn.*, 
            k.Fam, 
            k.Im, 
            k.Otch
        FROM `Zan_nom` zn
        LEFT JOIN `klient` k ON zn.K_post = k.K_post
    ";
}

$result = mysqli_query($connect, $query);
if (!$result) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
$Zn = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
        <!-- Добавляем блок поиска -->
        <div class="search-container">
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Поиск по заселениям..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <h1>Информация о заселениях и выездах</h1>
        <table>
            <thead>
                <tr>
                    <th>Номер заявки</th>
                    <th>Номер комнаты</th>
                    <th>ФИО клиента</th>
                    <th>Дата заезда</th>
                    <th>Дата выезда</th>
                    <th>Комментарий</th>
                    <th colspan="2">Действия</th>
                </tr>
            </thead>
            <tbody class="tb">
                <?php foreach ($Zn as $booking): ?>
                <tr>
                    <td><?= htmlspecialchars($booking['Nom']) ?></td>
                    <td><?= htmlspecialchars($booking['Nom_kom']) ?></td>
                    <td><?= htmlspecialchars($booking['Fam']) . ' ' . htmlspecialchars($booking['Im']) . ' ' . htmlspecialchars($booking['Otch']) ?></td>
                    <td><?= htmlspecialchars($booking['Data_zas']) ?></td>
                    <td><?= htmlspecialchars($booking['Data_vus']) ?></td>
                    <td><?= htmlspecialchars($booking['Komm']) ?></td>
                    <td><a href="update.php?id=<?= urlencode($booking['Nom']) ?>">Изменить</a></td>
                    <td><a href="../SA_ZN_php/delete.php?id=<?= urlencode($booking['Nom']) ?>">Удалить</a></td>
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

