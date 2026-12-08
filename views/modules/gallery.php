<section class="page-head">
    <p class="eyebrow">Про Wearly</p>
    <h1>Магазин для тих, хто любить простий і впевнений стиль</h1>
    <p class="lead">Wearly підбирає одяг і взуття для щоденного життя: робота, навчання, прогулянки, поїздки та вечірні зустрічі.</p>
</section>

<section class="about-grid">
    <article class="card">
        <h3>Що ми продаємо</h3>
        <p>У каталозі зібрані базові речі, сезонні моделі, кросівки, черевики та аксесуари, які легко поєднувати між собою.</p>
    </article>
    <article class="card">
        <h3>Як ми обираємо товари</h3>
        <p>Ми звертаємо увагу на матеріали, посадку, комфорт і довговічність, щоб покупка залишалася актуальною не один сезон.</p>
    </article>
    <article class="card">
        <h3>Як працює замовлення</h3>
        <p>Клієнт обирає товар і розмір, залишає контакти, а менеджер підтверджує наявність, оплату та доставку.</p>
    </article>
</section>

<section class="gallery-grid" data-gallery-list>
    <?php foreach ($images as $image): ?>
        <figure class="photo">
            <img src="<?= e(str_starts_with($image['path'], 'http') ? $image['path'] : url($image['path'])) ?>" alt="<?= e($image['title']) ?>">
            <figcaption><?= e($image['title']) ?></figcaption>
        </figure>
    <?php endforeach; ?>
</section>
