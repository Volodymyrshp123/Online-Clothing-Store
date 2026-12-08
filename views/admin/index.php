<section class="admin-head">
    <div>
        <p class="eyebrow">Wearly</p>
        <h1>Адмін-панель</h1>
        <p class="lead">Керуйте каталогом, новинами, фото, замовленнями та повідомленнями клієнтів.</p>
    </div>
    <a class="button muted" href="<?= e(url('/admin/exit')) ?>">Повернутися в магазин</a>
</section>

<?php if ($dbError): ?>
    <div class="alert"><?= e($dbError) ?></div>
<?php endif; ?>

<div class="admin-tabs-nav">
    <button class="tab-link active" data-tab="news">Новини</button>
    <button class="tab-link" data-tab="products">Каталог</button>
    <button class="tab-link" data-tab="orders">Замовлення</button>
    <button class="tab-link" data-tab="gallery">Галерея</button>
    <button class="tab-link" data-tab="users">Користувачі</button>
    <button class="tab-link" data-tab="chats">Чати</button>
</div>

<section class="admin-grid" data-admin="true">
    <article class="admin-card tab-content active" id="tab-news">
        <h2>Новини та акції</h2>
        <form id="newsForm" class="form-card compact" enctype="multipart/form-data">
            <input type="hidden" name="id">
            <label>Заголовок
                <input name="title" required>
            </label>
            <label>Текст
                <textarea name="body" rows="4" required></textarea>
            </label>
            <label>Фото
                <input name="image_path" placeholder="https://...">
            </label>
            <label>Або файл фото
                <input type="file" name="image" accept="image/*">
            </label>
            <div class="row-actions">
                <button class="button primary" type="submit">Зберегти новину</button>
                <button class="button muted" type="button" onclick="resetForm('newsForm')">Скасувати</button>
            </div>
        </form>
        <div class="stack admin-list" data-admin-news></div>
        <button class="button muted full-width" data-load-more="news" style="display: none;">Завантажити ще</button>
    </article>

    <article class="admin-card tab-content" id="tab-products">
        <h2>Каталог товарів</h2>
        <form id="productForm" class="form-card compact" enctype="multipart/form-data">
            <input type="hidden" name="id">
            <label>Назва товару
                <input name="name" placeholder="Куртка, кросівки, сукня..." required>
            </label>
            <label>Опис
                <textarea name="description" rows="3" required></textarea>
            </label>
            <label>Ціна
                <input type="number" name="price" min="0.01" step="0.01" required>
            </label>
            <label>Стара ціна (для знижки)
                <input type="number" name="old_price" min="0.01" step="0.01">
            </label>
            <label>Категорія
                <input name="category" list="categoryList" placeholder="Жінки, Чоловіки, Унісекс, Взуття" required>
                <datalist id="categoryList">
                    <option value="Жінки">
                    <option value="Чоловіки">
                    <option value="Унісекс">
                    <option value="Взуття">
                </datalist>
            </label>
            <label>Фото
                <input name="image_path" placeholder="https://...">
            </label>
            <label>Або файл фото
                <input type="file" name="image" accept="image/*">
            </label>
            <div class="row-actions">
                <button class="button primary" type="submit">Зберегти товар</button>
                <button class="button muted" type="button" onclick="resetForm('productForm')">Скасувати</button>
            </div>
        </form>
        <div class="stack admin-list" data-admin-products></div>
        <button class="button muted full-width" data-load-more="products" style="display: none;">Завантажити ще</button>
    </article>

    <article class="admin-card wide tab-content" id="tab-orders">
        <h2>Замовлення клієнтів</h2>
        <div class="stack admin-list" data-admin-orders></div>
    </article>

    <article class="admin-card tab-content" id="tab-gallery">
        <h2>Фото магазину</h2>
        <form id="galleryForm" class="form-card compact" enctype="multipart/form-data">
            <label>Назва
                <input name="title" required>
            </label>
            <label>Зображення
                <input type="file" name="image" accept="image/*" required>
            </label>
            <button class="button primary" type="submit">Завантажити</button>
        </form>
        <div class="gallery-grid admin-list" data-admin-gallery></div>
    </article>

    <article class="admin-card tab-content" id="tab-users">
        <h2>Користувачі</h2>
        <div class="stack admin-list">
            <?php foreach ($users as $row): ?>
                <div class="row-item">
                    <div>
                        <strong><?= e($row['name']) ?></strong>
                        <span><?= e($row['email']) ?></span>
                    </div>
                    <code><?= e($row['role']) ?></code>
                </div>
            <?php endforeach; ?>
        </div>
    </article>

    <article class="admin-card wide tab-content" id="tab-chats">
        <h2>Особисті чати</h2>
        <div class="private-chat-admin">
            <div class="stack admin-list chat-users" data-chat-users></div>
            <div class="chat-panel">
                <div class="stack messages" data-private-chat-list></div>
                <form id="privateAdminChatForm" class="inline-form">
                    <input type="hidden" name="user_id">
                    <input name="message" placeholder="Відповідь користувачу" required>
                    <button class="button primary" type="submit">Надіслати</button>
                </form>
            </div>
        </div>
    </article>
</section>
