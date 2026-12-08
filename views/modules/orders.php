<?php
$categories = $categories ?? [];
?>
<section class="page-head">
    <p class="eyebrow">Wearly</p>
    <h1>Ваш кошик та оформлення</h1>
    <p class="lead">Перевірте обрані товари та вкажіть дані для доставки.</p>
</section>

<section class="grid two order-layout">
    <div class="stack">
        <div class="card">
            <h3>Товари в замовленні</h3>
            <div id="cartItemsList" class="stack admin-list">
                <!-- Cart items will be rendered here by JS -->
                <div class="empty-state">Кошик порожній. Перейдіть до каталогу, щоб обрати товари.</div>
            </div>
            <div class="price-box" style="margin-top: 18px; border-top: 1px solid var(--line); padding-top: 12px;">
                <strong>Разом до оплати:</strong>
                <strong id="cartTotalPrice">0.00 грн</strong>
            </div>
        </div>
    </div>

    <div class="stack">
        <form id="orderForm" class="form-card order-form">
            <label>Імʼя
                <input name="customer_name" value="<?= e($user['name'] ?? '') ?>" required>
            </label>
            <label>Телефон
                <input name="phone" placeholder="+380..." required>
            </label>
            <label>Email
                <input type="email" name="email" value="<?= e($user['email'] ?? '') ?>">
            </label>
            <label>Адреса доставки
                <textarea name="address" rows="3" placeholder="Місто, номер відділення або вулиця" required></textarea>
            </label>
            <label>Коментар
                <textarea name="comment" rows="2" placeholder="Додаткові побажання"></textarea>
            </label>
            <button class="button primary" type="submit">Підтвердити замовлення</button>
            <p class="form-status" data-order-status></p>
        </form>
    </div>
</section>
