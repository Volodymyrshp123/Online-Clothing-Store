<section class="hero shop-hero">
    <div>
        <p class="eyebrow">Wearly</p>
        <h1>Одяг і взуття для міського ритму</h1>
        <p class="lead">Обирайте актуальні речі на кожен день, оформлюйте замовлення онлайн і ставте питання консультанту в чаті.</p>
    </div>
    <div class="hero-actions">
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a class="button primary" href="<?= e(url('/admin')) ?>">Керувати магазином</a>
        <?php else: ?>
            <a class="button primary" href="<?= e(url('/catalog')) ?>">До каталогу</a>
        <?php endif; ?>
    </div>
</section>

<section class="module-grid">
    <a class="module-tile" href="<?= e(url('/catalog')) ?>">
        <strong>Каталог</strong>
        <p>Куртки, сукні, кросівки та черевики з фото, описом і ціною.</p>
    </a>
    <a class="module-tile" href="<?= e(url('/news')) ?>">
        <strong>Новини та акції</strong>
        <p>Нові колекції, сезонні пропозиції та спеціальні знижки Wearly.</p>
    </a>
    <a class="module-tile" href="<?= e(url('/gallery')) ?>">
        <strong>Про Wearly</strong>
        <p>Коротко про магазин, підхід до якості, стилю та обслуговування.</p>
    </a>
    <a class="module-tile" href="<?= e(url('/chat')) ?>">
        <strong>Чат</strong>
        <p>Запитайте про наявність, розмірну сітку або деталі доставки.</p>
    </a>
    <a class="module-tile" href="<?= e(url('/profile')) ?>">
        <strong>Профіль</strong>
        <p>Вхід, реєстрація та доступ до особистого профілю користувача.</p>
    </a>
</section>
