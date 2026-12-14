<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 17 – Оператор if-else</title>
</head>
<body>
    <h1>Перевірка температури (if-else)</h1>
    <?php
    $temp = 27;

    if ($temp >= 25 && $temp <= 30) {
        echo "Температура комфортна";
    } else {
        echo "Температура не комфортна";
    }
    ?>
</body>
</html>