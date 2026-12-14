<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 28 – Успішність групи</title>
</head>
<body>
    <h1>Середній бал студентів групи ІТ-41</h1>
    <?php
    $students = [
        "Борзаниця" => 85.62,
        "Сагайдак" => 88.40,
        "Єлик" => 82.15,
        "Коваленко" => 79.50,
        "Мельник" => 91.20
    ];

    function printStudentsTable($arr) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th>Прізвище студента</th><th>Середній бал</th></tr>";
        foreach ($arr as $surname => $mark) {
            echo "<tr><td>$surname</td><td>$mark</td></tr>";
        }
        echo "</table>";
    }

    function getGroupAverage($arr) {
        $total = array_sum($arr);
        $count = count($arr);
        return round($total / $count, 2);
    }

    printStudentsTable($students);
    $avg = getGroupAverage($students);
    echo "<p><strong>Середній бал групи:</strong> $avg</p>";
    ?>
</body>
</html>