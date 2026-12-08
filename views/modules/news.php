<section class="page-head">
    <p class="eyebrow">Wearly Journal</p>
    <h1>Новини та акції</h1>
    <p class="lead">Оновлення колекцій, сезонні знижки та добірки образів від Wearly.</p>
</section>

<section class="stack" data-news-list>
    <?php foreach ($news as $article): ?>
        <article class="card news-card">
            <?php if (!empty($article['image_path'])): ?>
                <img class="card-image" src="<?= e(str_starts_with($article['image_path'], 'http') ? $article['image_path'] : url($article['image_path'])) ?>" alt="<?= e($article['title']) ?>">
            <?php endif; ?>
            <h3><?= e($article['title']) ?></h3>
            <p><?= e($article['body']) ?></p>
            <time><?= e($article['created_at']) ?></time>
        </article>
    <?php endforeach; ?>
</section>

<div class="stack" style="margin-top: 24px;">
    <button class="button muted full-width" data-load-more="news" style="display: none;">Завантажити ще</button>
</div>
