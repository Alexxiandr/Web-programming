<?php

$products = [
    [
        'id' => 1,
        'name' => 'Сухий корм для котів з лососем 1.5 кг',
        'desc' => 'Вага: 1.5 кг • Склад: лосось та рис',
        'category' => 'Товари для котів',
        'type' => 'Корми та ласощі',
        'brand' => 'Brit Care',
        'price' => 415,
        'sale' => 1,
        'img' => 'img/cat-food.jpg'
    ],
    [
        'id' => 2,
        'name' => "М'ясні консерви для собак з індичкою 400 г",
        'desc' => 'Вага: 400 г • Без злаків та барвників',
        'category' => 'Товари для собак',
        'type' => 'Корми та ласощі',
        'brand' => 'Optimeal',
        'price' => 85,
        'sale' => 1,
        'img' => 'img/dog-canned.jpg'
    ],
    [
        'id' => 3,
        'name' => 'Дряпка-дошка з гофрокартону',
        'desc' => 'Розмір: 48x24 см • Щільний гофрокартон',
        'category' => 'Товари для котів',
        'type' => 'Амуніція та іграшки',
        'brand' => 'Trixie',
        'price' => 540,
        'sale' => 1,
        'img' => 'img/cat-scratcher.jpg'
    ],
    [
        'id' => 4,
        'name' => "М'який ортопедичний лежак для тварин",
        'desc' => 'Розмір: 70x55 см • Знімний чохол',
        'category' => 'Товари для собак',
        'type' => 'Амуніція та іграшки',
        'brand' => 'Collar',
        'price' => 890,
        'sale' => 0,
        'img' => 'img/dog-bed.jpg'
    ],
    [
        'id' => 5,
        'name' => 'Клітка для хвилястих папуг з аксесуарами',
        'desc' => 'Розмір: 45x30x58 см • 2 годівниці',
        'category' => 'Гризуни та птахи',
        'type' => 'Догляд та побут',
        'brand' => 'Природа',
        'price' => 1150,
        'sale' => 0,
        'img' => 'img/bird-cage.jpg'
    ]
];

$addedProduct = [];
$activeTab = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $activeTab = 'products';
    $fileName = (!empty($_FILES['prodFile']['name'])) ? 'img/' . basename($_FILES['prodFile']['name']) : 'img/cat-food.jpg';

    $addedProduct = [
        'id' => count($products) + 1,
        'name' => trim($_POST['prodName'] ?? ''),
        'desc' => trim($_POST['prodDesc'] ?? ''),
        'category' => $_POST['prodCat'] ?? '',
        'type' => $_POST['prodType'] ?? '',
        'brand' => trim($_POST['prodBrand'] ?? ''),
        'price' => (int)($_POST['prodPrice'] ?? 0),
        'sale' => (int)($_POST['prodSale'] ?? 0),
        'img' => $fileName
    ];
    $products[] = $addedProduct;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зоомаркет «Лапка» – Адміністративна панель (PHP)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="sticky-header-group">
            <header class="top-header">
                <div class="header-inner">
                    <a href="index.html" class="logo">
                        <span class="logo-badge"><img src="img/icon.png" alt="Лапка"></span>
                        <span>Зоомаркет «Лапка»</span>
                    </a>

                    <div class="header-actions">
                        <a href="catalog.html" class="auth-btn">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Каталог</span>
                        </a>
                        <a href="index.html" class="auth-btn">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Вийти</span>
                        </a>
                    </div>
                </div>
            </header>
        </div>

        <main>
            <div class="container">
                <h2 class="section-title">Адміністративна панель</h2>

                <div class="admin-tabs">
                    <button type="button" class="admin-tab-btn <?= $activeTab === 'info' ? 'active' : '' ?>" onclick="switchAdminTab('info', this)">Інформація</button>
                    <button type="button" class="admin-tab-btn" onclick="switchAdminTab('categories', this)">Створення категорій</button>
                    <button type="button" class="admin-tab-btn <?= $activeTab === 'products' ? 'active' : '' ?>" onclick="switchAdminTab('products', this)">Створення товару</button>
                </div>

                <div id="tab-info" class="admin-panel-card" style="display: <?= $activeTab === 'info' ? 'block' : 'none' ?>;">
                    <h3 style="color: #1b4332; margin-bottom: 16px;">Інформація</h3>
                    <div class="admin-info-alert">
                        <h4>Вітаємо на адмін-панелі!</h4>
                        <p>Якщо ви перейшли на цю сторінку, то ви – адміністратор. Головна задача адміністратора – додавати, редагувати та видаляти категорії і зоотовари.</p>
                        <p>Для того щоб додати або видалити товар – перейдіть на вкладку <a href="#" style="color: #2d6a4f; font-weight: 700; text-decoration: underline;" onclick="switchAdminTab('products', document.querySelectorAll('.admin-tab-btn')[2]); return false;">Створення товарів</a>.</p>
                    </div>
                </div>

                <!-- вкладка категорій -->
                <div id="tab-categories" class="admin-panel-card" style="display: none;">
                    <h3 style="color: #1b4332; margin-bottom: 18px;">Категорії</h3>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ім'я категорії</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>1</td><td>Товари для котів</td></tr>
                                <tr><td>2</td><td>Товари для собак</td></tr>
                                <tr><td>3</td><td>Гризуни та птахи</td></tr>
                                <tr><td>4</td><td>Догляд та гігієна</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- вкладка товарів -->
                <div id="tab-products" class="admin-panel-card" style="display: <?= $activeTab === 'products' ? 'block' : 'none' ?>;">
                    <h3 style="color: #1b4332; margin-bottom: 18px;">Товар</h3>

                    <form class="admin-form-centered" action="admin.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="prodName">Додати ім'я:</label>
                            <input type="text" id="prodName" name="prodName" class="form-control" placeholder="Введіть назву товару..." required>
                        </div>

                        <div class="form-group">
                            <label for="prodDesc">Додати опис:</label>
                            <input type="text" id="prodDesc" name="prodDesc" class="form-control" placeholder="Введіть характеристики..." required>
                        </div>

                        <div class="form-group">
                            <label for="prodBrand">Додати виробника:</label>
                            <input type="text" id="prodBrand" name="prodBrand" class="form-control" placeholder="Введіть виробника..." required>
                        </div>

                        <div class="form-group">
                            <label for="prodCat">Додати категорію:</label>
                            <select id="prodCat" name="prodCat" class="form-control" required>
                                <option value="">Оберіть категорію</option>
                                <option value="Товари для котів">Товари для котів</option>
                                <option value="Товари для собак">Товари для собак</option>
                                <option value="Гризуни та птахи">Гризуни та птахи</option>
                                <option value="Догляд та гігієна">Догляд та гігієна</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="prodType">Додати тип товару:</label>
                            <select id="prodType" name="prodType" class="form-control" required>
                                <option value="">Оберіть тип</option>
                                <option value="Корми та ласощі">Корми та ласощі</option>
                                <option value="Амуніція та іграшки">Амуніція та іграшки</option>
                                <option value="Догляд та побут">Догляд та побут</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="prodPrice">Ціна (грн):</label>
                            <input type="number" id="prodPrice" name="prodPrice" class="form-control" placeholder="Введіть ціну..." min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="prodFile">Додати файл з зображенням:</label>
                            <input type="file" id="prodFile" name="prodFile" class="form-control" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label for="prodSale">Акційний товар:</label>
                            <select id="prodSale" name="prodSale" class="form-control" required>
                                <option value="0">Ні (0)</option>
                                <option value="1">Так (1)</option>
                            </select>
                        </div>

                        <button type="submit" name="add_product" class="btn-primary">Додати товар</button>
                    </form>

                    <?php if (!empty($addedProduct)): ?>
                        <div class="admin-info-alert" style="margin-bottom: 24px;">
                            <h4>Новий товар додано!</h4>
                            <p><strong>Назва:</strong> <?= htmlspecialchars($addedProduct['name'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Опис:</strong> <?= htmlspecialchars($addedProduct['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Категорія / Тип:</strong> <?= htmlspecialchars($addedProduct['category'] . ' / ' . $addedProduct['type'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Виробник:</strong> <?= htmlspecialchars($addedProduct['brand'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Ціна:</strong> <?= $addedProduct['price'] ?> грн (Акція: <?= $addedProduct['sale'] ?>)</p>
                            <p><strong>Обраний файл:</strong> <?= htmlspecialchars($addedProduct['img'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- таблиця товарів із php масиву -->
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ім'я товару</th>
                                    <th>Опис</th>
                                    <th>Категорія</th>
                                    <th>Тип</th>
                                    <th>Виробник</th>
                                    <th>Ціна</th>
                                    <th>Акція</th>
                                    <th>Зображення</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $item): ?>
                                    <tr>
                                        <td><?= $item['id'] ?></td>
                                        <td><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($item['type'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($item['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= $item['price'] ?> грн</td>
                                        <td><?= $item['sale'] ?></td>
                                        <td><img src="<?= htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>" class="admin-thumb"></td>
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
                <span>+38 (050) 407-06-24</span>
            </div>
        </footer>
    </div>

    <script>
        //перемикання вкладок
        function switchAdminTab(tabName, btnElement) {
            document.getElementById('tab-info').style.display = 'none';
            document.getElementById('tab-categories').style.display = 'none';
            document.getElementById('tab-products').style.display = 'none';

            document.querySelectorAll('.admin-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('tab-' + tabName).style.display = 'block';
            if (btnElement) btnElement.classList.add('active');
        }
    </script>
</body>
</html>