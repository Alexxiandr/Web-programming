<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 26 – Ряд Фібоначчі</title>
</head>
<body>
    <h1>Перші 8 чисел ряду Фібоначчі</h1>
    <?php
    $f1 = 1;
    $f2 = 1;
    $sum = 0;

    echo "Ряд Фібоначчі: ";
    for ($i = 1; $i <= 8; $i++) {
        echo $f1 . " ";
        $sum += $f1;
        $next = $f1 + $f2;
        $f1 = $f2;
        $f2 = $next;
    }

    echo "<br>Сума перших 8 чисел: " . $sum;
    ?>
</body>
</html>