<?php
$categories = $categories ?? [];
?>
<section class="page-head">
    <p class="eyebrow">Wearly</p>
    <h1>Каталог одягу і взуття</h1>
    <p class="lead">Добірка речей для щоденного гардероба: зручні силуети, зрозумілі ціни та фото кожного товару.</p>
</section>

<div class="catalog-tools">
    <label class="search-field">
        <span>Пошук</span>
        <input type="search" placeholder="Пошук за назвою чи описом" data-product-search>
    </label>
    <label class="filter-select">
        <span>Категорія</span>
        <select data-category-filter>
            <option value="">Усі категорії</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category) ?>"><?= e($category) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <div class="price-filters">
        <label>
            <span>Ціна від</span>
            <input type="number" placeholder="Мін." data-min-price>
        </label>
        <label>
            <span>до</span>
            <input type="number" placeholder="Макс." data-max-price>
        </label>
    </div>
    <label class="checkbox-label">
        <input type="checkbox" data-sale-filter>
        <span>Тільки акції</span>
    </label>
</div>

<section class="catalog-grid" data-products-list>
    <?php foreach ($products as $product): 
        $onSale = !empty($product['old_price']) && $product['old_price'] > $product['price'];
        $isFavorite = in_array((int)$product['id'], $favoriteIds ?? [], true);
    ?>
        <article class="card product-card">
            <?php if ($onSale): ?>
                <span class="badge sale">SALE</span>
            <?php endif; ?>
            <button class="favorite-btn <?= $isFavorite ? 'active' : '' ?>" data-toggle-favorite="<?= e($product['id']) ?>">
                ❤
            </button>
            <?php if (!empty($product['image_path'])): ?>
                <img class="card-image" src="<?= e(str_starts_with($product['image_path'], 'http') ? $product['image_path'] : url($product['image_path'])) ?>" alt="<?= e($product['name']) ?>">
            <?php endif; ?>
            <div class="product-card-body">
                <h3><?= e($product['name']) ?></h3>
                <p><?= e($product['description']) ?></p>
                <div class="price-box">
                    <strong><?= e(number_format((float) $product['price'], 2)) ?> грн</strong>
                    <?php if ($onSale): ?>
                        <del class="old-price"><?= e(number_format((float) $product['old_price'], 2)) ?> грн</del>
                    <?php endif; ?>
                </div>
                <a class="button primary" href="<?= e(url('/product?id=' . $product['id'])) ?>">Переглянути</a>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<div class="stack" style="margin-top: 24px;">
    <button class="button muted full-width" data-load-more="products" style="display: none;">Завантажити ще</button>
</div>
