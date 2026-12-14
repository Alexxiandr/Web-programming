<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 27 – Масиви A та B</title>
</head>
<body>
    <h1>Формування масиву B з непарними індексами</h1>
    <?php
    $a = [];
    $b = [];

    echo "<h3>Масив A (10 випадкових чисел):</h3>";
    for ($i = 0; $i < 10; $i++) {
        $a[$i] = rand(1, 50);
        echo "Індекс [$i] => " . $a[$i] . "<br>";

        if ($i % 2 != 0) {
            $b[] = $a[$i];
        }
    }

    echo "<h3>Масив B (елементи A з непарними індексами):</h3>";
    foreach ($b as $index => $val) {
        echo "Індекс [$index] => " . $val . "<br>";
    }
    ?>
</body>
</html>