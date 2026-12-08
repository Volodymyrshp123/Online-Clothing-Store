<section class="page-head">
    <p class="eyebrow">Wearly</p>
    <h1>Особистий чат</h1>
    <p class="lead">Напишіть консультанту Wearly про розмір, наявність або доставку.</p>
</section>

<?php if ($user): ?>
    <?php if (($user['role'] ?? '') === 'admin'): ?>
        <div class="alert">Для відповідей клієнтам відкрийте блок "Особисті чати" в адмін-панелі.</div>
        <a class="button primary" href="<?= e(url('/admin')) ?>">Перейти в адмін-панель</a>
    <?php else: ?>
        <section class="chat-panel private-chat" data-private-chat="user">
            <div class="stack messages" data-private-chat-list></div>
            <form id="privateChatForm" class="inline-form">
                <input name="message" placeholder="Ваше повідомлення" required>
                <button class="button primary" type="submit">Надіслати</button>
            </form>
        </section>
    <?php endif; ?>
<?php else: ?>
    <div class="alert">Щоб писати консультанту, увійдіть або зареєструйтесь.</div>
    <a class="button primary" href="<?= e(url('/login')) ?>">Увійти</a>
<?php endif; ?>
