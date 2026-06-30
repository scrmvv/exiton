<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$id = max(1, (int)($_GET['id'] ?? 21));

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    $product = $pdo->query('SELECT * FROM products ORDER BY id LIMIT 1')->fetch();
    $id = (int)$product['id'];
}

$offersStmt = $pdo->prepare('
    SELECT o.*, s.name AS supplier_name, s.city, s.inn
    FROM offers o
    LEFT JOIN suppliers s ON s.id = o.supplier_id
    WHERE o.product_id = ?
    ORDER BY o.price_no_vat ASC, o.lead_time_days ASC
');
$offersStmt->execute([$id]);
$offers = $offersStmt->fetchAll();
$bestOffer = $offers[0] ?? null;
$category = inferCategory($product['name'], $product['specs']);
$specItems = splitSpecs($product['specs']);
$bestSupplierLink = 'catalog.php?q=' . urlencode($product['sku'] ?: $product['name']);
if ($bestOffer && !empty($bestOffer['supplier_id'])) {
    $bestSupplierLink .= '&supplier_id=' . (int)$bestOffer['supplier_id'];
}

$pageTitle = $product['name'] . ' — Экситон';
require __DIR__ . '/includes/header.php';
?>
<div class="breadcrumbs product-breadcrumbs">
    <a href="index.php">Главная</a> / <a href="catalog.php">Поиск товаров</a> / <?= e(shortText($product['name'], 48)) ?>
</div>

<section class="product-page">
    <div class="product-gallery">
        <div class="big-product-art">
            <?= productImageSvg($category) ?>
        </div>
        <div class="thumbs">
            <button class="thumb active" type="button"><?= e(categoryIcon($category)) ?></button>
            <button class="thumb" type="button">IP</button>
            <button class="thumb" type="button">AC</button>
            <button class="thumb" type="button">ST</button>
        </div>
    </div>

    <div class="product-main-info">
        <div class="status-line">
            <span><?= e($category) ?></span>
            <?php if (($bestOffer['stock'] ?? 0) > 0): ?>
                <b class="status-ok">В наличии</b>
            <?php else: ?>
                <b class="status-order">Под заказ</b>
            <?php endif; ?>
        </div>
        <h1><?= e($product['name']) ?></h1>
        <dl class="short-specs">
            <div><dt>Артикул</dt><dd><?= e($product['sku'] ?: '—') ?></dd></div>
            <div><dt>Производитель</dt><dd><?= e($bestOffer['supplier_name'] ?? 'уточняется') ?></dd></div>
            <div><dt>Категория</dt><dd><?= e($category) ?></dd></div>
            <div><dt>Наличие</dt><dd><?= stockText($bestOffer['stock'] ?? 0) ?></dd></div>
            <div><dt>Срок поставки</dt><dd><?= leadTimeText($bestOffer['lead_time_days'] ?? 0) ?></dd></div>
        </dl>
    </div>

    <aside class="price-card">
        <span>Лучшая цена</span>
        <strong><?= money($bestOffer['price_no_vat'] ?? null, $bestOffer['vat_rate'] ?? 20) ?></strong>
        <small>с НДС</small>
        <?php if ($bestOffer): ?>
            <p>от <?= e($bestOffer['supplier_name'] ?? 'поставщика') ?> · <?= leadTimeText($bestOffer['lead_time_days']) ?></p>
        <?php endif; ?>
        <a href="<?= e($bestSupplierLink) ?>" class="primary-btn">Найти поставщиков</a>
        <button
            class="secondary-btn js-favorite"
            type="button"
            data-id="<?= (int)$product['id'] ?>"
            data-name="<?= e($product['name']) ?>"
            data-sku="<?= e($product['sku'] ?: 'Без артикула') ?>"
            data-category="<?= e($category) ?>"
            data-price="<?= e(money($bestOffer['price_no_vat'] ?? null, $bestOffer['vat_rate'] ?? 20)) ?>"
            data-url="product.php?id=<?= (int)$product['id'] ?>">♡ В избранное</button>
    </aside>
</section>

<div class="product-details-layout">
    <section class="description-card">
        <h2>Описание</h2>
        <p><?= e($product['name']) ?> — позиция из базы промышленного оборудования и комплектующих. Доступные предложения собраны от нескольких поставщиков, чтобы можно было быстро сравнить цену, наличие и срок поставки.</p>

        <h2>Характеристики</h2>
        <table class="spec-table">
            <tbody>
            <tr><th>Артикул</th><td><?= e($product['sku'] ?: '—') ?></td></tr>
            <tr><th>Категория</th><td><?= e($category) ?></td></tr>
            <?php if ($specItems): ?>
                <?php foreach ($specItems as $index => $item): ?>
                    <tr><th>Параметр <?= $index + 1 ?></th><td><?= e($item) ?></td></tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><th>Параметры</th><td>Уточняются</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>

    <aside class="offers-card">
        <h2>Поставщики и цены</h2>
        <?php foreach ($offers as $offer): ?>
            <div class="supplier-offer">
                <div class="offer-icon">⌂</div>
                <div>
                    <strong><?= e($offer['supplier_name'] ?? 'Поставщик') ?></strong>
                    <small><?= e($offer['city'] ?: 'город не указан') ?> · ИНН <?= e($offer['inn'] ?: '—') ?></small>
                    <span><?= stockText($offer['stock']) ?> · <?= leadTimeText($offer['lead_time_days']) ?></span>
                </div>
                <div class="offer-price">
                    <b><?= money($offer['price_no_vat'], $offer['vat_rate']) ?></b>
                    <a href="catalog.php?supplier_id=<?= (int)$offer['supplier_id'] ?>&q=<?= urlencode($product['sku'] ?: $product['name']) ?>">Подробнее</a>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$offers): ?>
            <p class="muted">Для этого товара пока нет предложений.</p>
        <?php endif; ?>
    </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
