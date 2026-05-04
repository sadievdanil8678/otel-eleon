<?php
error_reporting(-1);
header('Content-Type: text/html; charset=UTF-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';

if (!empty($search)) {
    $query = "SELECT * FROM `Sotrudniki` WHERE 
        `K_sot` LIKE '%{$search_escaped}%' OR
        `Im` LIKE '%{$search_escaped}%' OR
        `Fam` LIKE '%{$search_escaped}%' OR
        `Otech` LIKE '%{$search_escaped}%' OR
        `Login` LIKE '%{$search_escaped}%'";
} else {
    $query = "SELECT * FROM `Sotrudniki`";
}

$result = mysqli_query($connect, $query);
if (!$result) {
    die("Ошибка выполнения запроса: " . mysqli_error($connect));
}
$Sot = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
        <a href="../GlavnayaSA.htm"><img src="../pic/form.png" alt="Логотип"></a>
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
                <input type="text" name="search" placeholder="Поиск по сотрудникам..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <h1>Информация о сотрудниках, которые пользуются ИС</h1>
        <table>
            <thead>
                <tr>
                    <th>Код сотрудника</th>
                    <th>Имя</th>
                    <th>Фамилия</th>
                    <th>Отчество</th>
                    <th>Логин</th>
                    <th>Пароль</th>
                    <th colspan="2">Действия</th>
                </tr>
            </thead>
            <tbody class="tb">
                <?php foreach ($Sot as $employee): ?>
                <tr>
                    <td><?= htmlspecialchars($employee['K_sot']) ?></td>
                    <td><?= htmlspecialchars($employee['Im']) ?></td>
                    <td><?= htmlspecialchars($employee['Fam']) ?></td>
                    <td><?= htmlspecialchars($employee['Otech']) ?></td>
                    <td><?= htmlspecialchars($employee['Login']) ?></td>
                    <td><?= htmlspecialchars($employee['Pass']) ?></td>
                    <td><a href="update.php?id=<?= urlencode($employee['K_sot']) ?>">Изменить</a></td>
                    <td><a href="../Sa_Sot_php/delete.php?id=<?= urlencode($employee['K_sot']) ?>">Удалить</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="create.php" class="add-client-button">Добавить нового сотрудника</a>
    </main>
    <footer>
        <p>В случае проблем обращаться к ответственному за ИС</p>
    </footer>
</body>
</html>
