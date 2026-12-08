<section class="auth-box">
    <p class="eyebrow">Wearly</p>
    <h1><?= e($user['name']) ?></h1>
    <div class="card">
        <p><strong>Email:</strong> <?= e($user['email']) ?></p>
    </div>
    <?php if (($user['role'] ?? '') === 'admin'): ?>
        <a class="button primary" href="<?= e(url('/admin')) ?>">Адмін-панель</a>
    <?php endif; ?>

    <?php if (($user['role'] ?? '') !== 'admin'): ?>
        <h2>Моє Обране</h2>
        <?php if (!empty($favorites)): ?>
            <div class="catalog-grid">
                <?php foreach ($favorites as $product): 
                    $onSale = !empty($product['old_price']) && $product['old_price'] > $product['price'];
                ?>
                    <article class="card product-card">
                        <?php if ($onSale): ?>
                            <span class="badge sale">SALE</span>
                        <?php endif; ?>
                        <button class="favorite-btn active" data-toggle-favorite="<?= e($product['id']) ?>">❤</button>
                        <?php if (!empty($product['image_path'])): ?>
                            <img class="card-image" src="<?= e(str_starts_with($product['image_path'], 'http') ? $product['image_path'] : url($product['image_path'])) ?>" alt="<?= e($product['name']) ?>">
                        <?php endif; ?>
                        <div class="product-card-body">
                            <h3><?= e($product['name']) ?></h3>
                            <div class="price-box">
                                <strong><?= e(number_format((float) $product['price'], 2)) ?> грн</strong>
                            </div>
                            <a class="button muted" href="<?= e(url('/product?id=' . $product['id'])) ?>">Переглянути</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert">У вашому списку обраного поки порожньо.</div>
        <?php endif; ?>

        <h2>Мої замовлення</h2>
        <?php if (!empty($orders)): ?>
            <div class="stack order-list">
                <?php foreach ($orders as $order): ?>
                    <div class="row-item order-item">
                        <div>
                            <strong>#<?= e($order['id']) ?> — <?= e(number_format((float) $order['total_price'], 2)) ?> грн</strong>
                            <div class="stack" style="margin: 8px 0; gap: 4px; font-size: 14px; color: var(--muted);">
                                <?php foreach ($order['items'] as $item): ?>
                                    <div>• <?= e($item['product_name']) ?> (<?= e($item['size']) ?>) x <?= e($item['quantity']) ?></div>
                                <?php endforeach; ?>
                            </div>
                            <span><?= e($order['address']) ?></span>
                            <time><?= e($order['created_at']) ?></time>
                        </div>
                        <div class="status-chip <?= e($order['status']) ?>">
                            <?php
                                $statusMap = [
                                    'new' => 'Нове',
                                    'processing' => 'В обробці',
                                    'shipped' => 'Відправлено',
                                    'completed' => 'Виконано',
                                    'cancelled' => 'Скасовано',
                                ];
                            ?>
                            <?= e($statusMap[$order['status']] ?? 'Нове') ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert">Тут немає замовлень.</div>
        <?php endif; ?>
    <?php endif; ?>
</section>
