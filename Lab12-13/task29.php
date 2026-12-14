<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 29 – Інформаційне повідомлення</title>
</head>
<body>
    <h1>Виклик функції з параметрами</h1>
    <?php
    function showNotice($text, $role = "") {
        switch ($role) {
            case "admin":
                $signature = "Адміністрація сайту";
                $color = "#b91c1c";
                $size = "18px";
                break;
            case "dean":
                $signature = "Деканат факультету ЕлІТ";
                $color = "#1b4332";
                $size = "17px";
                break;
            default:
                $signature = "Оргкомітет";
                $color = "#1d4ed8";
                $size = "15px";
        }

        echo "<div style='border: 1px solid $color; padding: 12px; margin-bottom: 12px; color: $color; font-size: $size;'>";
        echo "<p>$text</p>";
        echo "<strong>Підпис: $signature</strong>";
        echo "</div>";
    }

    showNotice("Реєстрація учасників конференції триває до п'ятниці.");

    showNotice("У суботу вночі проводитимуться технічні роботи на сервері.", "admin");
    showNotice("Графік захисту курсових робіт затверджено.", "dean");
    ?>
</body>
</html>