<?php
$onSale = !empty($product['old_price']) && $product['old_price'] > $product['price'];
$isFavorite = in_array((int)$product['id'], $favoriteIds ?? [], true);
?>

<section class="page-head">
    <a href="<?= e(url('/catalog')) ?>" class="muted-text">← Назад до каталогу</a>
    <h1><?= e($product['name']) ?></h1>
</section>

<div class="grid two">
    <div class="product-gallery">
        <article class="card product-card large-view">
            <?php if ($onSale): ?>
                <span class="badge sale">SALE</span>
            <?php endif; ?>
            <button class="favorite-btn <?= $isFavorite ? 'active' : '' ?>" data-toggle-favorite="<?= e($product['id']) ?>">
                ❤
            </button>
            <?php if (!empty($product['image_path'])): ?>
                <img class="card-image" src="<?= e(str_starts_with($product['image_path'], 'http') ? $product['image_path'] : url($product['image_path'])) ?>" alt="<?= e($product['name']) ?>" style="aspect-ratio: auto; max-height: 600px;">
            <?php endif; ?>
        </article>
    </div>

    <div class="stack">
        <div class="card">
            <p class="eyebrow"><?= e($product['category']) ?></p>
            <p class="lead"><?= e($product['description']) ?></p>
            
            <div class="price-box" style="margin: 24px 0;">
                <h2 style="margin: 0;"><?= e(number_format((float) $product['price'], 2)) ?> грн</h2>
                <?php if ($onSale): ?>
                    <del class="old-price" style="font-size: 1.2rem;"><?= e(number_format((float) $product['old_price'], 2)) ?> грн</del>
                <?php endif; ?>
            </div>

            <div class="stack" style="gap: 12px;">
                <label>Оберіть розмір
                    <select id="productSize" required>
                        <option value="">Оберіть</option>
                        <option>XS</option><option>S</option><option>M</option><option>L</option><option>XL</option>
                        <option>36</option><option>37</option><option>38</option><option>39</option><option>40</option>
                        <option>41</option><option>42</option><option>43</option><option>44</option>
                    </select>
                </label>
                <button class="button primary full-width" data-add-to-cart='<?= e(json_encode($product)) ?>'>Додати у кошик</button>
                <p class="muted-text">Доставка по всій Україні протягом 1-3 днів.</p>
            </div>
        </div>

        <div class="card">
            <h3>Характеристики</h3>
            <ul class="muted-text" style="padding-left: 20px; line-height: 2;">
                <li>Матеріал: Високоякісна бавовна / комбіновані матеріали</li>
                <li>Категорія: <?= e($product['category']) ?></li>
                <li>Гарантія якості від Wearly</li>
                <li>Можливість обміну та повернення протягом 14 днів</li>
            </ul>
        </div>
    </div>
</div>
