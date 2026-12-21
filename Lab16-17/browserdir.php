<?php
function getRandomFileName(string $path, string $prefix = 'lapka', string $ext = '.jpg'): string
{
    $dir = rtrim($path, '/\\') . DIRECTORY_SEPARATOR;
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $datePart = date('Ymd_His');
    $counter = 1;

    do {
        $num = str_pad((string)$counter, 2, '0', STR_PAD_LEFT);
        $name = "{$prefix}_{$datePart}_{$num}{$ext}";
        $counter++;
    } while (file_exists($dir . $name));

    return $name;
}

$statusMsg = '';
$errorMsg = '';
$uploadDir = __DIR__ . '/upload/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $prodTitle = trim($_POST['prodTitle'] ?? '');
    $fileTmpName = $_FILES['image']['tmp_name'];
    $errorCode = $_FILES['image']['error'];

    if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE   => 'Розмір файлу перевищив значення upload_max_filesize у php.ini.',
            UPLOAD_ERR_FORM_SIZE  => 'Розмір файлу перевищив MAX_FILE_SIZE у HTML-формі.',
            UPLOAD_ERR_PARTIAL    => 'Файл був отриманий лише частково.',
            UPLOAD_ERR_NO_FILE    => 'Файл не було завантажено.',
            UPLOAD_ERR_NO_TMP_DIR => 'Відсутня тимчасова папка.',
            UPLOAD_ERR_CANT_WRITE => 'Не вдалося записати файл на диск.',
            UPLOAD_ERR_EXTENSION  => 'PHP-розширення зупинило завантаження файлу.',
        ];
        $errorMsg = $errorMessages[$errorCode] ?? 'Під час завантаження файлу виникла невідома помилка.';
    } else {
        $fi = finfo_open(FILEINFO_MIME_TYPE);
        $mime = (string)finfo_file($fi, $fileTmpName);
        $image = @getimagesize($fileTmpName);
        $limitBytes = 1024 * 1024 * 5;

        if (strpos($mime, 'image/') !== 0 || $image === false) {
            $errorMsg = 'Можна завантажувати лише коректні зображення (JPG, PNG, GIF, WebP).';
        } elseif (filesize($fileTmpName) > $limitBytes) {
            $errorMsg = 'Розмір зображення не повинен перевищувати 5 МБ.';
        } else {
            $extension = image_type_to_extension($image[2]);
            $format = str_replace('jpeg', 'jpg', $extension);
            $fileName = getRandomFileName($uploadDir, 'lapka', $format);

            if (!move_uploaded_file($fileTmpName, $uploadDir . $fileName)) {
                $errorMsg = 'Помилка запису файлу на диск.';
            } else {
                $label = $prodTitle !== '' ? ' для товару «' . $prodTitle . '»' : '';
                $statusMsg = "Зображення{$label} успішно завантажено як: {$fileName}";
            }
        }
    }
}

//список уже завантажених зображень у папці upload/
$uploadedFiles = [];
if (is_dir($uploadDir)) {
    foreach (scandir($uploadDir) as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            $uploadedFiles[] = $entry;
        }
    }
    rsort($uploadedFiles);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛР 16–17 (Завдання 1) – Завантаження зображення</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="sticky-header-group">
            <header class="top-header">
                <div class="header-inner">
                    <a href="admin.php" class="logo">
                        <span class="logo-badge"><img src="img/icon.png" alt="Лапка"></span>
                        <span>Зоомаркет «Лапка»</span>
                    </a>
                    <div class="header-actions">
                        <a href="admin.php" class="auth-btn"><span>Адмін панель</span></a>
                    </div>
                </div>
            </header>
        </div>

        <main>
            <div class="container">
                <h2 class="section-title">Додавання зображення товару на сервер</h2>

                <div class="admin-panel-card" style="max-width: 680px; margin: 0 auto 24px;">
                    <?php if ($statusMsg !== ''): ?>
                        <div class="admin-info-alert" style="margin-bottom: 16px;">
                            <p style="margin: 0; font-weight: 600;"><?= htmlspecialchars($statusMsg, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ($errorMsg !== ''): ?>
                        <div style="background: #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: 600;">
                            <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form action="browserdir.php" name="myForm2" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="MAX_FILE_SIZE" value="5242880">

                        <div class="form-group">
                            <label for="prodTitle">Назва товару:</label>
                            <input type="text" id="prodTitle" name="prodTitle" class="form-control" placeholder="Наприклад, Корм Brit Care 1.5 кг">
                        </div>

                        <div class="form-group">
                            <label for="image">Оберіть зображення товару (до 5 МБ):</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <input type="submit" name="add" value="Додати" class="btn-primary">
                            <input type="reset" value="Очистити" class="auth-btn" style="background: #e8f5e9; color: #1b4332; border-color: #b7e4c7; cursor: pointer;">
                        </div>
                    </form>
                </div>

                <?php if (!empty($uploadedFiles)): ?>
                    <div class="admin-panel-card">
                        <h3 style="color: #1b4332; margin-bottom: 14px;">Завантажені файли у папці <code>upload/</code></h3>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Прев'ю</th>
                                        <th>Згенерована назва файлу</th>
                                        <th>Розмір</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($uploadedFiles as $file): ?>
                                        <tr>
                                            <td><img src="upload/<?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?>" alt="" class="admin-thumb"></td>
                                            <td><?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= number_format(filesize($uploadDir . $file) / 1024, 1) ?> КБ</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>

        <footer class="footer">
            <div class="footer-inner">
                <span>Зоомаркет «Лапка»</span>
                <span>&copy; 2026 Борзаниця Олександр, ІТ-41</span>
                <span>Лабораторна робота 16–17</span>
            </div>
        </footer>
    </div>
</body>
</html>