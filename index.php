<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Главная страница — Экситон';
$stats = getSiteStats();
$pdo = db();

$categoryCounts = [];
foreach ($pdo->query('SELECT name, specs FROM products')->fetchAll() as $row) {
    $cat = inferCategory($row['name'], $row['specs']);
    $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
}
arsort($categoryCounts);
$categoryCounts = array_slice($categoryCounts, 0, 6, true);

require __DIR__ . '/includes/header.php';
?>
<section class="hero-home">
    <div class="hero-image" aria-hidden="true">
        <img src="assets/img/hero-factory.jpg" alt="">
    </div>
    <div class="hero-panel">
        <div class="hero-content">
            <h1>Быстрый поиск оборудования <span>по нескольким поставщикам</span></h1>
            <p>Сравнивайте предложения, цены и сроки в одной системе.</p>
            <form class="hero-search" action="catalog.php" method="get">
                <input type="search" name="q" placeholder="Введите название или артикул">
                <button type="submit">Найти</button>
            </form>
            <div class="hero-stats">
                <div><strong><?= e((string)$stats['suppliers']) ?>+</strong><span>поставщиков</span></div>
                <div><strong><?= number_format($stats['products'], 0, ',', ' ') ?>+</strong><span>товаров</span></div>
                <div><strong>1–5 дней</strong><span>сроки поставки</span></div>
                <div><strong>100%</strong><span>актуальные данные</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section-head home-categories-head">
    <div>
        <h2>Популярные категории</h2>
    </div>
    <a href="catalog.php">Все категории →</a>
</section>

<section class="category-grid">
    <?php $categoryIndex = 1; ?>
    <?php foreach ($categoryCounts as $category => $count): ?>
        <?php $iconPath = 'assets/img/categories/category-' . $categoryIndex . '.png'; ?>
        <a class="category-card" href="catalog.php?category=<?= urlencode($category) ?>">
            <span class="category-icon">
                <?php if (is_file(__DIR__ . '/' . $iconPath)): ?>
                    <img src="<?= e($iconPath) ?>" alt="" loading="lazy">
                <?php else: ?>
                    <span class="category-icon-placeholder"><?= e(categoryIcon($category)) ?></span>
                <?php endif; ?>
            </span>
            <strong><?= e($category) ?></strong>
            <small><?= (int)$count ?> товаров</small>
        </a>
        <?php $categoryIndex++; ?>
    <?php endforeach; ?>
    <?php $allIconPath = 'assets/img/categories/category-all.png'; ?>
    <a class="category-card" href="catalog.php">
        <span class="category-icon">
            <?php if (is_file(__DIR__ . '/' . $allIconPath)): ?>
                <img src="<?= e($allIconPath) ?>" alt="" loading="lazy">
            <?php else: ?>
                <span class="category-icon-placeholder">◇</span>
            <?php endif; ?>
        </span>
        <strong>Все товары</strong>
        <small><?= number_format($stats['products'], 0, ',', ' ') ?> товаров</small>
    </a>
</section>

<section class="cta-band">
    <div>
        <h2>Не нашли нужное оборудование?</h2>
        <p>Оставьте заявку — мы поможем подобрать лучшее предложение</p>
    </div>
    <a href="catalog.php">Открыть каталог</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
