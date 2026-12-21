<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інформація про автомобілі</title>
</head>
<body>
<?php
$db = mysqli_connect('localhost', 'root', '');
if (!$db) {
    die('Помилка підключення: ' . mysqli_connect_error());
}
mysqli_set_charset($db, 'utf8mb4');

$a = mysqli_select_db($db, 'avto');
if (!$a) {
    die('Помилка вибору БД avto!');
}

echo '<h3>Інформація про автомобілі</h3>';
$sql = 'SELECT * FROM `auto`';
$result = mysqli_query($db, $sql);
if (!$result) {
    die('Помилка SQL-запиту!');
}

echo '<table border="3" cellpadding="6" cellspacing="0">';
$p = 1;
while ($myrow = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
    if ($p === 1) {
        echo '<tr>';
        foreach ($myrow as $colName => $val) {
            echo '<th>' . htmlspecialchars($colName, ENT_QUOTES, 'UTF-8') . '</th>';
        }
        echo '</tr>';
        $p = 2;
    }
    echo '<tr>';
    foreach ($myrow as $val) {
        echo '<td>' . htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') . '</td>';
    }
    echo '</tr>';
}
echo '</table>';
mysqli_close($db);
?>
</body>
</html>