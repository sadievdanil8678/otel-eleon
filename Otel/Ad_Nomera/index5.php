<?php
error_reporting(-1);
header('Content-Type: text/html; charset=UTF-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';

if (!empty($search)) {
    $query = "SELECT * FROM `Nomera` WHERE
        `Nom_kom` LIKE '%{$search_escaped}%' OR
        `Klass` LIKE '%{$search_escaped}%' OR
        `Kolvo_mest` LIKE '%{$search_escaped}%' OR
        `Stoimost` LIKE '%{$search_escaped}%' OR
        `Opisanie` LIKE '%{$search_escaped}%'";
} else {
    $query = "SELECT * FROM `Nomera`";
}

$result = mysqli_query($connect, $query);
if (!$result) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
$Nom = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
                <input type="text" name="search" placeholder="Поиск по номерам..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <h1>Информация о номерах отеля</h1>
        <table class="tb">
            <thead>
                <tr>
                    <th>ID номера</th>
            <th>Тип номера</th>
            <th>Кол-во мест</th>
            <th>Цена</th>
            <th>Описание</th>
            <th colspan="2">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($Nom as $number): ?>
                <tr>
            <td><?= htmlspecialchars($number['Nom_kom']) ?></td>
            <td><?= htmlspecialchars($number['Klass']) ?></td>
            <td><?= htmlspecialchars($number['Kolvo_mest']) ?></td>
            <td><?= htmlspecialchars($number['Stoimost']) ?></td>
            <td><?= htmlspecialchars($number['Opisanie']) ?></td>
            <td><a href="update.php?id=<?= urlencode($number['Nom_kom']) ?>">Изменить</a></td>
            <td><a href="../Ad_Nom_php/delete.php?id=<?= urlencode($number['Nom_kom']) ?>">Удалить</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="create.php" class="add-client-button">Добавить новый номер</a>
    </main>
    <footer>
        <p>В случае проблем обращаться к ответственному за ИС</p>
    </footer>
</body>
</html>
