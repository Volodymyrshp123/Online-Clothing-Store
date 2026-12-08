<?php

use App\Core\Auth;

$currentUser = Auth::user();
$title = $title ?? 'Wearly';
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Wearly</title>
    <link rel="icon" type="image/png" href="<?= e(url('/favicon.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css') . '?v=' . filemtime(BASE_PATH . '/public/assets/css/app.css')) ?>">
</head>
<body data-status="<?= e($statusCode ?? 200) ?>" data-base-url="<?= e(base_url()) ?>">
<div class="loading-overlay" id="globalLoader">
    <div class="spinner"></div>
</div>
<header class="topbar">
    <a class="brand" href="<?= e(url('/')) ?>">Wearly</a>
    <nav class="nav">
        <a href="<?= e(url('/news')) ?>">Новини</a>
        <a href="<?= e(url('/catalog')) ?>">Каталог</a>
        <a href="<?= e(url('/gallery')) ?>">Про нас</a>
        <a href="<?= e(url('/orders')) ?>" class="cart-link">Кошик (<span id="cartCounter">0</span>)</a>
        <?php if (!Auth::isAdmin()): ?>
            <a href="<?= e(url('/chat')) ?>">Чат</a>
        <?php endif; ?>
        <?php if ($currentUser): ?>
            <a class="user-pill" href="<?= e(url('/profile')) ?>">Кабінет</a>
            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                <a class="admin-link" href="<?= e(url('/admin')) ?>">Адмінка</a>
            <?php endif; ?>
            <a href="<?= e(url('/logout')) ?>" data-logout>Вийти</a>
        <?php else: ?>
            <a href="<?= e(url('/login')) ?>">Вхід</a>
            <a class="admin-link" href="<?= e(url('/register')) ?>">Реєстрація</a>
        <?php endif; ?>
    </nav>
</header>

<main class="page">
    <?= $content ?>
</main>

<footer class="footer">
    <span>Wearly</span>
    <span>Одяг і взуття для щоденного стилю</span>
</footer>

<script src="<?= e(url('/assets/js/app.js') . '?v=' . filemtime(BASE_PATH . '/public/assets/js/app.js')) ?>"></script>
</body>
</html>
