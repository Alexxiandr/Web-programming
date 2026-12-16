<?php
$regData = [];
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['regLogin'] ?? '');
    $pass = $_POST['regPass'] ?? '';
    $confirm = $_POST['regPassConfirm'] ?? '';

    if ($pass !== $confirm) {
        $errorMsg = 'Паролі не збігаються!';
    } else {
        $regData = [
            'login' => $login,
            'pass' => $pass,
            'rank' => 0,
            'registered_at' => date('d.m.Y H:i:s')
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зоомаркет «Лапка» – Реєстрація (PHP)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <!-- закріплена верхня панель -->
        <div class="sticky-header-group">
            <header class="top-header">
                <div class="header-inner">
                    <a href="index.html" class="logo">
                        <span class="logo-badge"><img src="img/icon.png" alt="Лапка"></span>
                        <span>Зоомаркет «Лапка»</span>
                    </a>

                    <form class="header-search" action="catalog.html" method="get">
                        <input type="text" name="q" placeholder="Пошук зоотоварів...">
                        <button type="submit" aria-label="Пошук">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </button>
                    </form>

                    <div class="header-actions">
                        <a href="login.php" class="auth-btn">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>Увійти</span>
                        </a>
                    </div>
                </div>
            </header>

            <nav class="nav-wrapper">
                <ul id="nav">
                    <li><a href="index.html">Головна</a></li>
                    <li><a href="catalog.html">Каталог</a></li>
                    <li><a href="category.html">Категорії</a></li>
                    <li><a href="new.html">Новинки</a></li>
                    <li><a href="sales.html">Акції</a></li>
                    <li><a href="about.html">Про нас</a></li>
                </ul>
            </nav>
        </div>

        <main>
            <div class="container">
                <div class="auth-wrapper">
                    <h2>Реєстрація</h2>

                    <form action="register.php" method="post">
                        <div class="form-group">
                            <label for="regLogin">Логін</label>
                            <input type="text" id="regLogin" name="regLogin" class="form-control" placeholder="Введіть ваш логін" required>
                        </div>

                        <div class="form-group">
                            <label for="regPass">Пароль</label>
                            <input type="password" id="regPass" name="regPass" class="form-control" placeholder="Введіть ваш пароль" required>
                        </div>

                        <div class="form-group">
                            <label for="regPassConfirm">Підтвердіть пароль</label>
                            <input type="password" id="regPassConfirm" name="regPassConfirm" class="form-control" placeholder="Підтвердження паролю" required>
                        </div>

                        <?php if ($errorMsg !== ''): ?>
                            <div style="color: #d90429; font-size: 13px; margin-bottom: 12px; font-weight: 600;">
                                <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn-primary">Зареєструватися</button>
                    </form>

                    <?php if (!empty($regData)): ?>
                        <div class="admin-info-alert" style="margin-top: 20px;">
                            <h4>Користувача зареєстровано!</h4>
                            <p><strong>Логін:</strong> <?= htmlspecialchars($regData['login'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Пароль:</strong> <?= htmlspecialchars($regData['pass'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Рівень доступу (rank):</strong> <?= $regData['rank'] ?> (покупець)</p>
                            <p><strong>Час реєстрації:</strong> <?= $regData['registered_at'] ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="auth-footer-link">
                        Вже зареєстровані? <a href="login.php">Увійти</a>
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
</body>
</html>