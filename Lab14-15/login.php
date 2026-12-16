<?php
$authData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['loginInput'] ?? '');
    $pass = $_POST['passwordInput'] ?? '';
    $role = (strtolower($login) === 'admin') ? 'Адміністратор (rank = 1)' : 'Користувач (rank = 0)';

    $authData = [
        'login' => $login,
        'pass' => $pass,
        'role' => $role,
        'login_time' => date('d.m.Y H:i:s')
    ];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зоомаркет «Лапка» – Авторизація (PHP)</title>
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
                        <a href="register.php" class="auth-btn">
                            <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <line x1="20" y1="8" x2="20" y2="14"></line>
                                <line x1="23" y1="11" x2="17" y2="11"></line>
                            </svg>
                            <span>Реєстрація</span>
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
                    <h2>Приєднуйся до нас</h2>

                    <form action="login.php" method="post">
                        <div class="form-group">
                            <label for="loginInput">Логін</label>
                            <input type="text" id="loginInput" name="loginInput" class="form-control" placeholder="Введіть логін" required>
                        </div>

                        <div class="form-group">
                            <label for="passwordInput">Пароль</label>
                            <input type="password" id="passwordInput" name="passwordInput" class="form-control" placeholder="Введіть пароль" required>
                        </div>

                        <button type="submit" class="btn-primary">Увійти</button>
                    </form>

                    <?php if (!empty($authData)): ?>
                        <div class="admin-info-alert" style="margin-top: 20px;">
                            <h4>Вхід виконано успішно!</h4>
                            <p><strong>Введений логін:</strong> <?= htmlspecialchars($authData['login'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Введений пароль:</strong> <?= htmlspecialchars($authData['pass'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Визначена роль:</strong> <?= htmlspecialchars($authData['role'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Час входу:</strong> <?= $authData['login_time'] ?></p>
                            <p style="margin-top: 8px;">
                                <a href="<?= strtolower($authData['login']) === 'admin' ? 'admin.php' : 'catalog.html' ?>" style="color: #2d6a4f; font-weight: 700; text-decoration: underline;">
                                    Перейти далі &rarr;
                                </a>
                            </p>
                        </div>
                    <?php endif; ?>

                    <div class="auth-footer-link">
                        Ще не маєте акаунту? <a href="register.php">Зареєструватися</a>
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