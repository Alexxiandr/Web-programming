<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інформація про автомобільні запчастини</title>
</head>
<body>
<?php
$db = mysqli_connect('127.0.0.1', 'root', '');
if (!$db) {
    die('Помилка підключення: ' . mysqli_connect_error());
}
mysqli_set_charset($db, 'utf8mb4');

$a = mysqli_select_db($db, 'avto');
if (!$a) {
    die('Помилка вибору БД avto!');
}

$insertSql = "INSERT IGNORE INTO `auto` (`key`, `marka`, `year`, `color`, `cost`) VALUES ('A7', 'BMW', '2007-01-11', 'grey', 30000)";
mysqli_query($db, $insertSql);

function showTable(string $title, string $sql, mysqli $db): void
{
    echo '<h3>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h3>';
    $result = mysqli_query($db, $sql);
    if (!$result) {
        echo '<p>Помилка запиту!</p>';
        return;
    }

    echo '<table border="3" cellpadding="6" cellspacing="0">';
    $p = 1;
    while ($myrow = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        if ($p === 1) {
            echo '<tr>';
            foreach ($myrow as $ind => $buf) {
                echo '<th>' . htmlspecialchars($ind, ENT_QUOTES, 'UTF-8') . '</th>';
            }
            echo '</tr>';
            $p = 2;
        }
        echo '<tr>';
        foreach ($myrow as $buf) {
            echo '<td>' . htmlspecialchars((string)$buf, ENT_QUOTES, 'UTF-8') . '</td>';
        }
        echo '</tr>';
    }
    echo '</table><br>';
}

showTable('Інформація про автомобілі (auto)', 'SELECT * FROM `auto`', $db);
showTable('Постачальники (supplier)', 'SELECT * FROM `supplier`', $db);
showTable('Автозапчастини (auto_parts)', 'SELECT * FROM `auto_parts`', $db);
showTable('Поставки (supply)', 'SELECT * FROM `supply`', $db);

mysqli_close($db);
?>
</body>
</html>