<?php
error_reporting(-1);
header('Content-Type: text/html; charset=utf-8');

require_once '../config/connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_escaped = !empty($search) ? mysqli_real_escape_string($connect, $search) : '';

if (isset($_POST['search_date']) && !empty($_POST['search_date'])) {
    $search_date = $_POST['search_date'];

    if (!strtotime($search_date)) {
        $search_date = date('Y-m-d'); 
    }
} else {
    $search_date = date('Y-m-d'); 
}

if (!empty($search)) {
    $query = "
        SELECT n.* 
        FROM Nomera n
        LEFT JOIN zan_nom z ON n.Nom_kom = z.Nom_kom
            AND '$search_date' BETWEEN z.Data_zas AND z.Data_vus
        WHERE 
            z.Nom IS NULL AND
            (
                n.Nom_kom LIKE '%{$search_escaped}%' OR
                n.Klass LIKE '%{$search_escaped}%' OR
                n.Kolvo_mest LIKE '%{$search_escaped}%' OR
                n.Stoimost LIKE '%{$search_escaped}%' OR
                n.Opisanie LIKE '%{$search_escaped}%'
            )
        ORDER BY n.Nom_kom
    ";
} else {
    $query = "
        SELECT n.* 
        FROM Nomera n
        LEFT JOIN zan_nom z ON n.Nom_kom = z.Nom_kom
            AND '$search_date' BETWEEN z.Data_zas AND z.Data_vus
        WHERE z.Nom IS NULL
        ORDER BY n.Nom_kom
    ";
}

$result = mysqli_query($connect, $query);
$free_rooms = mysqli_fetch_all($result, MYSQLI_ASSOC); // Ассоциативный массив

$total_free_rooms = count($free_rooms);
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
                <input type="text" name="search" placeholder="Поиск по свободным номерам..." class="search-input" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="search-button">Найти</button>
            </form>
        </div>
        <div class="search-form">
            <form method="POST">
                <label for="search_date">Свободные номера на дату:</label>
                <input type="date" name="search_date" id="search_date" value="<?= $search_date ?>">
                <button type="submit">Найти</button>
            </form>
        </div>

        <table>
            <H1>Свободные номера на <?= $search_date ?></H1>
            <h1>Всего свободных номеров:  <strong><?= $total_free_rooms ?></strong></h1>
            <tbody>
                <?php if (empty($free_rooms)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">Свободных номеров нет</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($free_rooms as $room): ?>
                        <tr>
                            <td><SPAN>Номер комнаты</SPAN> <?= htmlspecialchars($room['Nom_kom']) ?></td>
                            <td><SPAN>Класс</SPAN> <?= htmlspecialchars($room['Klass']) ?></td>
                            <td><SPAN>Количество мест</SPAN> <?= htmlspecialchars($room['Kolvo_mest']) ?></td>
                            <td><SPAN>Стоимость</SPAN> <?= htmlspecialchars($room['Stoimost']) ?> руб.</td>
                            <td><SPAN>Описание</SPAN> <?= htmlspecialchars($room['Opisanie']) ?></td>
                            <td>
                                <a href="bron.php?id=<?= urlencode($room['Nom_kom']) ?>">Забронировать номер</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </MAIN>
    <FOOTER>
        <p>В случае проблем обращаться к ответственному за ИС</p>
    </FOOTER>
</BODY>
</HTML>
