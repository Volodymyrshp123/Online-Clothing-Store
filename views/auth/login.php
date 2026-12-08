<section class="auth-box">
    <p class="eyebrow">Wearly</p>
    <h1>Вхід</h1>
    <?php if (!empty($error)): ?>
        <div class="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/login')) ?>" class="form-card">
        <label>Email
            <input type="email" name="email" required autocomplete="email">
        </label>
        <label>Пароль
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button class="button primary" type="submit">Увійти</button>
    </form>
</section>
