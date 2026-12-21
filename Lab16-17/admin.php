<?php
require_once 'connect.php';

$activeTab = 'categories';
$statusMsg = '';
$errorMsg = '';
$uploadDir = __DIR__ . '/upload/';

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

function handleImageUpload(string $fieldName, string $uploadDir, ?string $fallbackPath = null): array
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['path' => $fallbackPath ?? 'img/cat-food.jpg', 'error' => ''];
    }

    $fileTmpName = $_FILES[$fieldName]['tmp_name'];
    $errorCode = $_FILES[$fieldName]['error'];

    if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
        $messages = [
            UPLOAD_ERR_INI_SIZE   => 'Розмір файлу перевищив upload_max_filesize.',
            UPLOAD_ERR_FORM_SIZE  => 'Розмір файлу перевищив MAX_FILE_SIZE.',
            UPLOAD_ERR_PARTIAL    => 'Файл завантажено лише частково.',
            UPLOAD_ERR_NO_TMP_DIR => 'Відсутня тимчасова директорія.',
            UPLOAD_ERR_CANT_WRITE => 'Не вдалося записати файл на диск.',
            UPLOAD_ERR_EXTENSION  => 'Завантаження зупинено PHP-розширенням.',
        ];
        return ['path' => $fallbackPath ?? 'img/cat-food.jpg', 'error' => $messages[$errorCode] ?? 'Помилка завантаження файлу.'];
    }

    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = (string)finfo_file($fi, $fileTmpName);
    $imgInfo = @getimagesize($fileTmpName);

    if (strpos($mime, 'image/') !== 0 || $imgInfo === false) {
        return ['path' => $fallbackPath ?? 'img/cat-food.jpg', 'error' => 'Можна завантажувати лише зображення (JPG, PNG, GIF, WebP).'];
    }

    if (filesize($fileTmpName) > 1024 * 1024 * 5) {
        return ['path' => $fallbackPath ?? 'img/cat-food.jpg', 'error' => 'Розмір зображення перевищує 5 МБ.'];
    }

    $ext = str_replace('jpeg', 'jpg', image_type_to_extension($imgInfo[2]));
    $newName = getRandomFileName($uploadDir, 'lapka', $ext);

    if (!move_uploaded_file($fileTmpName, rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $newName)) {
        return ['path' => $fallbackPath ?? 'img/cat-food.jpg', 'error' => 'Не вдалося зберегти файл у папку upload/.'];
    }

    return ['path' => 'upload/' . $newName, 'error' => ''];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_category') {
        $activeTab = 'categories';
        $catName = trim($_POST['catname'] ?? '');
        if ($catName !== '') {
            $stmt = mysqli_prepare($conn, 'INSERT INTO categories (catname) VALUES (?)');
            mysqli_stmt_bind_param($stmt, 's', $catName);
            $statusMsg = mysqli_stmt_execute($stmt) ? "Категорію «{$catName}» додано." : '';
            if ($statusMsg === '') {
                $errorMsg = 'Помилка під час додавання категорії.';
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($action === 'edit_category') {
        $activeTab = 'categories';
        $catId = (int)($_POST['catid'] ?? 0);
        $catName = trim($_POST['catname'] ?? '');
        if ($catId > 0 && $catName !== '') {
            $stmt = mysqli_prepare($conn, 'UPDATE categories SET catname = ? WHERE catid = ?');
            mysqli_stmt_bind_param($stmt, 'si', $catName, $catId);
            $statusMsg = mysqli_stmt_execute($stmt) ? 'Назву категорії оновлено.' : '';
            if ($statusMsg === '') {
                $errorMsg = 'Помилка під час редагування категорії.';
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($action === 'delete_category') {
        $activeTab = 'categories';
        $catId = (int)($_POST['catid'] ?? 0);
        if ($catId > 0) {
            $stmt = mysqli_prepare($conn, 'DELETE FROM categories WHERE catid = ?');
            mysqli_stmt_bind_param($stmt, 'i', $catId);
            $statusMsg = mysqli_stmt_execute($stmt) ? 'Категорію та пов’язані товари видалено.' : '';
            if ($statusMsg === '') {
                $errorMsg = 'Помилка під час видалення категорії.';
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($action === 'add_good') {
        $activeTab = 'goods';
        $name = trim($_POST['namemodel'] ?? '');
        $catId = (int)($_POST['catid'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $desc = trim($_POST['description'] ?? '');

        if ($name !== '' && $catId > 0 && $price > 0) {
            $upload = handleImageUpload('image', $uploadDir, 'img/cat-food.jpg');
            if ($upload['error'] !== '') {
                $errorMsg = $upload['error'];
            } else {
                $stmt = mysqli_prepare(
                    $conn,
                    'INSERT INTO goods (namemodel, catid, image, price, description) VALUES (?, ?, ?, ?, ?)'
                );
                mysqli_stmt_bind_param($stmt, 'sisds', $name, $catId, $upload['path'], $price, $desc);
                $statusMsg = mysqli_stmt_execute($stmt) ? "Товар «{$name}» успішно додано." : '';
                if ($statusMsg === '') {
                    $errorMsg = 'Помилка під час додавання товару.';
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $errorMsg = 'Перевірте назву, категорію та ціну товару.';
        }
    }

    if ($action === 'edit_good') {
        $activeTab = 'goods';
        $goodId = (int)($_POST['goodsid'] ?? 0);
        $name = trim($_POST['namemodel'] ?? '');
        $catId = (int)($_POST['catid'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $desc = trim($_POST['description'] ?? '');
        $oldImage = trim($_POST['old_image'] ?? 'img/cat-food.jpg');

        if ($goodId > 0 && $name !== '' && $catId > 0 && $price > 0) {
            $upload = handleImageUpload('image', $uploadDir, $oldImage);
            if ($upload['error'] !== '') {
                $errorMsg = $upload['error'];
            } else {
                $stmt = mysqli_prepare(
                    $conn,
                    'UPDATE goods SET namemodel = ?, catid = ?, image = ?, price = ?, description = ? WHERE goodsid = ?'
                );
                mysqli_stmt_bind_param($stmt, 'sisdsi', $name, $catId, $upload['path'], $price, $desc, $goodId);
                if (mysqli_stmt_execute($stmt)) {
                    if ($upload['path'] !== $oldImage && strpos($oldImage, 'upload/') === 0 && file_exists(__DIR__ . '/' . $oldImage)) {
                        @unlink(__DIR__ . '/' . $oldImage);
                    }
                    $statusMsg = 'Дані товару оновлено.';
                } else {
                    $errorMsg = 'Помилка під час оновлення товару.';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    if ($action === 'delete_good') {
        $activeTab = 'goods';
        $goodId = (int)($_POST['goodsid'] ?? 0);
        $imgPath = trim($_POST['image_path'] ?? '');
        if ($goodId > 0) {
            $stmt = mysqli_prepare($conn, 'DELETE FROM goods WHERE goodsid = ?');
            mysqli_stmt_bind_param($stmt, 'i', $goodId);
            if (mysqli_stmt_execute($stmt)) {
                if (strpos($imgPath, 'upload/') === 0 && file_exists(__DIR__ . '/' . $imgPath)) {
                    @unlink(__DIR__ . '/' . $imgPath);
                }
                $statusMsg = 'Товар видалено з бази даних.';
            } else {
                $errorMsg = 'Помилка під час видалення товару.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$filterCat = (int)($_GET['cat'] ?? 0);
if (isset($_GET['cat'])) {
    $activeTab = 'goods';
}

$categories = [];
$catRes = mysqli_query(
    $conn,
    'SELECT c.catid, c.catname, COUNT(g.goodsid) AS total_goods
     FROM categories c
     LEFT JOIN goods g ON c.catid = g.catid
     GROUP BY c.catid, c.catname
     ORDER BY c.catid ASC'
);
if ($catRes) {
    while ($row = mysqli_fetch_assoc($catRes)) {
        $categories[] = $row;
    }
}

//вибірка товарів
$goods = [];
if ($filterCat > 0) {
    $stmt = mysqli_prepare(
        $conn,
        'SELECT g.*, c.catname FROM goods g JOIN categories c ON g.catid = c.catid WHERE g.catid = ? ORDER BY g.goodsid ASC'
    );
    mysqli_stmt_bind_param($stmt, 'i', $filterCat);
    mysqli_stmt_execute($stmt);
    $prodRes = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($prodRes)) {
        $goods[] = $row;
    }
    mysqli_stmt_close($stmt);
} else {
    $prodRes = mysqli_query(
        $conn,
        'SELECT g.*, c.catname FROM goods g JOIN categories c ON g.catid = c.catid ORDER BY g.catid ASC, g.goodsid ASC'
    );
    if ($prodRes) {
        while ($row = mysqli_fetch_assoc($prodRes)) {
            $goods[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зоомаркет «Лапка» – Адміністрування БД (ЛР 16–17)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="sticky-header-group">
            <header class="top-header">
                <div class="header-inner">
                    <a href="admin.php" class="logo">
                        <span class="logo-badge"><img src="img/icon.png" alt="Лапка"></span>
                        <span>Зоомаркет «Лапка» – Адмінка БД</span>
                    </a>
                    <div class="header-actions">
                        <a href="browserdir.php" class="auth-btn"><span>Завантаження</span></a>
                    </div>
                </div>
            </header>
        </div>

        <main>
            <div class="container">
                <h2 class="section-title">Адміністративна панель каталогу</h2>

                <?php if ($statusMsg !== ''): ?>
                    <div class="admin-info-alert" style="margin-bottom: 18px;">
                        <p style="margin: 0; font-weight: 600;"><?= htmlspecialchars($statusMsg, ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($errorMsg !== ''): ?>
                    <div style="background: #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 600;">
                        <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <div class="admin-tabs">
                    <button type="button" class="admin-tab-btn <?= $activeTab === 'categories' ? 'active' : '' ?>" onclick="switchTab('categories', this)">Категорії (<?= count($categories) ?>)</button>
                    <button type="button" class="admin-tab-btn <?= $activeTab === 'goods' ? 'active' : '' ?>" onclick="switchTab('goods', this)">Товари (<?= count($goods) ?>)</button>
                </div>

                <div id="tab-categories" class="admin-panel-card" style="display: <?= $activeTab === 'categories' ? 'block' : 'none' ?>;">
                    <h3 style="color: #1b4332; margin-bottom: 18px;">Таблиця <code>categories</code></h3>

                    <form class="admin-form-centered" action="admin.php" method="post">
                        <input type="hidden" name="action" value="add_category">
                        <div class="form-group">
                            <label for="catname">Нова категорія:</label>
                            <input type="text" id="catname" name="catname" class="form-control" placeholder="Введіть назву категорії..." required>
                        </div>
                        <button type="submit" class="btn-primary">Додати категорію</button>
                    </form>

                    <form id="editCatForm" action="admin.php" method="post" style="display: none;">
                        <input type="hidden" name="action" value="edit_category">
                        <input type="hidden" name="catid" id="editCatId">
                        <input type="hidden" name="catname" id="editCatName">
                    </form>

                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>catid</th>
                                    <th>catname</th>
                                    <th>Товарів</th>
                                    <th>Редагування</th>
                                    <th>Видалення</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td><?= (int)$cat['catid'] ?></td>
                                        <td>
                                            <a href="admin.php?cat=<?= (int)$cat['catid'] ?>" style="color: #1b4332; font-weight: 600;">
                                                <?= htmlspecialchars($cat['catname'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </td>
                                        <td><?= (int)$cat['total_goods'] ?></td>
                                        <td>
                                            <button type="button" class="btn-icon edit" onclick="submitEditCategory(<?= (int)$cat['catid'] ?>, <?= htmlspecialchars(json_encode($cat['catname'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>)" aria-label="Редагувати">
                                                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>
                                        </td>
                                        <td>
                                            <form action="admin.php" method="post" style="display: inline;" onsubmit="return confirm('Видалити категорію та всі її товари?');">
                                                <input type="hidden" name="action" value="delete_category">
                                                <input type="hidden" name="catid" value="<?= (int)$cat['catid'] ?>">
                                                <button type="submit" class="btn-icon delete" aria-label="Видалити">
                                                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="tab-goods" class="admin-panel-card" style="display: <?= $activeTab === 'goods' ? 'block' : 'none' ?>;">
                    <h3 style="color: #1b4332; margin-bottom: 18px;">Таблиця <code>goods</code></h3>

                    <form class="admin-form-centered" action="admin.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_good">

                        <div class="form-group">
                            <label for="namemodel">Назва товару (namemodel):</label>
                            <input type="text" id="namemodel" name="namemodel" class="form-control" placeholder="Введіть назву товару..." required>
                        </div>

                        <div class="form-group">
                            <label for="catid">Категорія (catid):</label>
                            <select id="catid" name="catid" class="form-control" required>
                                <option value="">Оберіть категорію</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['catid'] ?>"><?= htmlspecialchars($cat['catname'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="price">Ціна, грн (price):</label>
                            <input type="number" id="price" name="price" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Опис (description):</label>
                            <input type="text" id="description" name="description" class="form-control" placeholder="Короткий опис товару..." required>
                        </div>

                        <div class="form-group">
                            <label for="image">Зображення (image, завантажується у upload/):</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        </div>

                        <button type="submit" class="btn-primary">Додати товар</button>
                    </form>

                    <div style="margin: 18px 0; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                        <a href="admin.php?cat=0" class="auth-btn" style="background: <?= $filterCat === 0 ? '#1b4332' : '#e8f5e9' ?>; color: <?= $filterCat === 0 ? '#fff' : '#1b4332' ?>; border-color: #b7e4c7;">Усі</a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="admin.php?cat=<?= (int)$cat['catid'] ?>" class="auth-btn" style="background: <?= $filterCat === (int)$cat['catid'] ? '#1b4332' : '#e8f5e9' ?>; color: <?= $filterCat === (int)$cat['catid'] ? '#fff' : '#1b4332' ?>; border-color: #b7e4c7;">
                                <?= htmlspecialchars($cat['catname'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>goodsid</th>
                                    <th>Фото</th>
                                    <th>namemodel</th>
                                    <th>Категорія</th>
                                    <th>price</th>
                                    <th>description</th>
                                    <th>Редагування</th>
                                    <th>Видалення</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($goods as $item): ?>
                                    <tr>
                                        <td><?= (int)$item['goodsid'] ?></td>
                                        <td><img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="" class="admin-thumb"></td>
                                        <td><?= htmlspecialchars($item['namemodel'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($item['catname'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= number_format((float)$item['price'], 2, '.', ' ') ?> грн</td>
                                        <td><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <button type="button" class="btn-icon edit" onclick="openEditModal(<?= htmlspecialchars(json_encode($item, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>)" aria-label="Редагувати">
                                                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>
                                        </td>
                                        <td>
                                            <form action="admin.php" method="post" style="display: inline;" onsubmit="return confirm('Видалити цей товар?');">
                                                <input type="hidden" name="action" value="delete_good">
                                                <input type="hidden" name="goodsid" value="<?= (int)$item['goodsid'] ?>">
                                                <input type="hidden" name="image_path" value="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="btn-icon delete" aria-label="Видалити">
                                                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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

    <div id="editModal" class="modal-overlay" onclick="if (event.target.id === 'editModal') this.style.display='none'">
        <div class="modal-window" style="max-width: 540px;">
            <div class="modal-header">
                <span>Редагування товару</span>
                <button type="button" class="modal-close" aria-label="Закрити" onclick="document.getElementById('editModal').style.display='none'">
                    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="display: block;">
                <form action="admin.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_good">
                    <input type="hidden" name="goodsid" id="editGoodId">
                    <input type="hidden" name="old_image" id="editOldImage">

                    <div class="form-group">
                        <label for="editName">Назва товару:</label>
                        <input type="text" id="editName" name="namemodel" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="editCat">Категорія:</label>
                        <select id="editCat" name="catid" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['catid'] ?>"><?= htmlspecialchars($cat['catname'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editPrice">Ціна, грн:</label>
                        <input type="number" id="editPrice" name="price" class="form-control" step="0.01" min="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="editDesc">Опис:</label>
                        <input type="text" id="editDesc" name="description" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="editImg">Нове зображення (необов’язково):</label>
                        <input type="file" id="editImg" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn-primary">Зберегти зміни</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(name, btn) {
            document.getElementById('tab-categories').style.display = 'none';
            document.getElementById('tab-goods').style.display = 'none';
            document.querySelectorAll('.admin-tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + name).style.display = 'block';
            if (btn) btn.classList.add('active');
        }

        function submitEditCategory(id, currentName) {
            const updated = prompt('Нова назва категорії:', currentName);
            if (updated && updated.trim() !== '') {
                document.getElementById('editCatId').value = id;
                document.getElementById('editCatName').value = updated.trim();
                document.getElementById('editCatForm').submit();
            }
        }

        function openEditModal(item) {
            document.getElementById('editGoodId').value = item.goodsid;
            document.getElementById('editOldImage').value = item.image;
            document.getElementById('editName').value = item.namemodel;
            document.getElementById('editCat').value = item.catid;
            document.getElementById('editPrice').value = item.price;
            document.getElementById('editDesc').value = item.description;
            document.getElementById('editModal').style.display = 'flex';
        }
    </script>
</body>
</html>

