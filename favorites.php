<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Избранное — Экситон';
require __DIR__ . '/includes/header.php';
?>
<div class="page-title-row">
    <div>
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Избранное</div>
        <h1>Избранное</h1>
        <p>Здесь сохраняются товары, которые вы отметили в карточке или каталоге.</p>
    </div>
    <button class="secondary-action js-clear-favorites" type="button">Очистить избранное</button>
</div>

<section class="favorites-page">
    <div class="favorite-list js-favorite-list"></div>
    <div class="empty-state js-favorite-empty">
        В избранном пока ничего нет. Откройте каталог и добавьте нужные позиции.
        <br><br>
        <a class="primary-inline-link" href="catalog.php">Перейти в каталог</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
