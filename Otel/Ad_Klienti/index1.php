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
<html lang="ru">
<head>
    <title>Элеон</title>
    <meta charset="UTF-8">
    <link href="../css/style4.css" type="text/css" rel="stylesheet">
    <link rel="shortcut icon" href="../pic/logo.png" type="image/x-icon">
</head>
<body>
    <header>
        <a href="../GlavnayaAD.htm"><img src="../pic/form.png" alt="Логотип"></a>
        <nav>
            <a href="../GlavnayaAd.htm">Главная</a>
            <a href="../Ad_Klienti/index1.php">Клиенты</a>
            <a href="../Ad_Dop_ys/index2.php">Услуги</a>
            <a href="../Ad_Okaz_dy/index3.php">Актуальные услуги</a>
            <a href="../Ad_Nomera/index5.php">Номера</a>
            <a href="../Ad_Zan_nom/index6.php">Занятые номера</a>
            <A href="../Sa_Sotrudniki/index4.php">Сотрудники</A>
        </nav>       
        <a href="../index.htm"><img src="../pic/vh.png" alt="Выход из системы"></a>
    </header>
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
                    <th colspan="2">Действия</th>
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
                    <td><a href="../Ad_Kl_php/delete.php?id=<?= urlencode($client['K_post']) ?>">Удалить</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="create.php" class="add-client-button">Добавить нового клиента</a>
    </main>
    <footer>
        <p>В случае проблем обращаться к ответственному за ИС</p>
    </footer>
</body>
</html>
