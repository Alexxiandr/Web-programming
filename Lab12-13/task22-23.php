<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 23 – Переривання циклу do-while</title>
</head>
<body>
    <h1>Цикл DO-WHILE з умовою виходу</h1>
    <?php
    $value = 1;
    $i = 1;

    do {
        $value *= 2;
        if ($value == 4) {
            echo "Кінець циклу";
            break;
        }
        $i += 1;
        echo "Число " . $value . "<br>";
    } while ($i <= 10);
    ?>
</body>
</html>