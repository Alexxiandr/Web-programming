<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 18 – Оператор switch</title>
</head>
<body>
    <h1>Оцінка погоди (switch)</h1>
    <?php
    $temp = 28;

    switch (true) {
        case ($temp >= 23 && $temp <= 26):
            echo "Приємна погода";
            break;
        case ($temp >= 27 && $temp <= 30):
            echo "Все ще приємна погода";
            break;
        case ($temp >= 31 && $temp <= 33):
            echo "Становится жарковато";
            break;
        default:
            echo "Температура поза вказаними діапазонами";
    }
    ?>
</body>
</html>