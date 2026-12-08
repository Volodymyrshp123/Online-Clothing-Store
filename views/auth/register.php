<section class="auth-box">
    <p class="eyebrow">Wearly</p>
    <h1>Реєстрація</h1>
    <?php if (!empty($error)): ?>
        <div class="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/register')) ?>" class="form-card">
        <label>Імʼя
            <input type="text" name="name" required autocomplete="name">
        </label>
        <label>Email
            <input type="email" name="email" required autocomplete="email">
        </label>
        <label>Пароль
            <input type="password" name="password" minlength="6" required autocomplete="new-password">
        </label>
        <button class="button primary" type="submit">Створити профіль</button>
    </form>
</section>
