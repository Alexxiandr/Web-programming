<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 25 – Варіант 2</title>
</head>
<body>
    <h1>Обчислення виразу X (варіант 2)</h1>
    <?php
    $a = 2;
    $b = 4;

    if ($a > $b) {
        $x = $a * $b - 3;
    } elseif ($a == $b) {
        $x = 2;
    } else {
        $x = (pow($a, 3) + 1) / $b;
    }

    echo "a = $a, b = $b <br>";
    echo "Результат X = $x";
    ?>
</body>
</html>