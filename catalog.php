<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Поиск товаров — Экситон';
$pdo = db();

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$supplierId = (int)($_GET['supplier_id'] ?? 0);
$stockOnly = isset($_GET['stock']) && $_GET['stock'] !== '';
$orderOnly = isset($_GET['order']) && $_GET['order'] !== '';
$priceMin = trim($_GET['price_min'] ?? '');
$priceMax = trim($_GET['price_max'] ?? '');
$leadMin = trim($_GET['lead_min'] ?? '');
$leadMax = trim($_GET['lead_max'] ?? '');
$sort = $_GET['sort'] ?? 'price_asc';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$params = [];
$where = ['1=1'];

if ($q !== '') {
    $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.specs LIKE ?)';
    $needle = '%' . $q . '%';
    array_push($params, $needle, $needle, $needle);
}

if ($category !== '') {
    $where[] = categoryWhere($category, $params);
}

if ($supplierId > 0) {
    $where[] = 'o.supplier_id = ?';
    $params[] = $supplierId;
}

if ($stockOnly && !$orderOnly) {
    $where[] = 'o.stock > 0';
}

if ($orderOnly && !$stockOnly) {
    $where[] = 'COALESCE(o.stock, 0) <= 0';
}

if ($priceMin !== '' && is_numeric($priceMin)) {
    $where[] = 'o.price_no_vat >= ?';
    $params[] = (float)$priceMin;
}

if ($priceMax !== '' && is_numeric($priceMax)) {
    $where[] = 'o.price_no_vat <= ?';
    $params[] = (float)$priceMax;
}

if ($leadMin !== '' && is_numeric($leadMin)) {
    $where[] = 'o.lead_time_days >= ?';
    $params[] = (int)$leadMin;
}

if ($leadMax !== '' && is_numeric($leadMax)) {
    $where[] = 'o.lead_time_days <= ?';
    $params[] = (int)$leadMax;
}

$whereSql = implode(' AND ', $where);
switch ($sort) {
    case 'price_desc':
        $orderSql = 'min_price DESC, p.name ASC';
        break;
    case 'name_asc':
        $orderSql = 'p.name ASC';
        break;
    case 'stock_desc':
        $orderSql = 'total_stock DESC, min_price ASC';
        break;
    case 'lead_asc':
        $orderSql = 'min_lead ASC, min_price ASC';
        break;
    default:
        $orderSql = 'min_price ASC, p.name ASC';
        break;
}

$countSql = "
    SELECT COUNT(DISTINCT p.id)
    FROM products p
    LEFT JOIN offers o ON o.product_id = p.id
    LEFT JOIN suppliers s ON s.id = o.supplier_id
    WHERE {$whereSql}
";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "
    SELECT
        p.id,
        p.sku,
        p.name,
        p.specs,
        MIN(o.price_no_vat) AS min_price,
        MAX(o.price_no_vat) AS max_price,
        MIN(o.vat_rate) AS vat_rate,
        SUM(COALESCE(o.stock, 0)) AS total_stock,
        MIN(o.lead_time_days) AS min_lead,
        COUNT(DISTINCT o.supplier_id) AS supplier_count
    FROM products p
    LEFT JOIN offers o ON o.product_id = p.id
    LEFT JOIN suppliers s ON s.id = o.supplier_id
    WHERE {$whereSql}
    GROUP BY p.id, p.sku, p.name, p.specs
    ORDER BY {$orderSql}
    LIMIT {$perPage} OFFSET {$offset}
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$suppliers = getSuppliersForSelect();
$prices = minMaxPrice();

require __DIR__ . '/includes/header.php';
?>
<div class="page-title-row">
    <div>
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Товары</div>
        <h1>Поиск товаров</h1>
    </div>
</div>

<form class="search-panel" action="catalog.php" method="get">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Введите название или артикул товара">
    <button type="submit">Найти</button>
</form>

<div class="catalog-layout">
    <aside class="filters">
        <div class="filter-head">
            <h3>Фильтры</h3>
            <a href="catalog.php">Сбросить все</a>
        </div>


        <form id="filter-form" action="catalog.php" method="get">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <label>
                <span>Категория</span>
                <select name="category">
                    <option value="">Все категории</option>
                    <?php foreach (array_keys(categoryMap()) as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                    <option value="Прочее" <?= $category === 'Прочее' ? 'selected' : '' ?>>Прочее</option>
                </select>
            </label>
            <label>
                <span>Поставщик</span>
                <select name="supplier_id">
                    <option value="">Все поставщики</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= (int)$supplier['id'] ?>" <?= $supplierId === (int)$supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="filter-group-title">Цена, ₽</div>
            <div class="two-inputs">
                <label>
                    <input type="number" name="price_min" min="0" step="1" value="<?= e($priceMin) ?>" placeholder="<?= (int)$prices['min'] ?>">
                </label>
                <label>
                    <input type="number" name="price_max" min="0" step="1" value="<?= e($priceMax) ?>" placeholder="<?= (int)$prices['max'] ?>">
                </label>
            </div>
            <div class="filter-group-title">Сроки поставки, дни</div>
            <div class="two-inputs">
                <label>
                    <input type="number" name="lead_min" min="0" step="1" value="<?= e($leadMin) ?>" placeholder="От">
                </label>
                <label>
                    <input type="number" name="lead_max" min="0" step="1" value="<?= e($leadMax) ?>" placeholder="До">
                </label>
            </div>
            <div class="filter-group-title">Наличие</div>
            <label class="check-row">
                <input type="checkbox" name="stock" value="1" <?= $stockOnly ? 'checked' : '' ?>>
                <span>В наличии</span>
            </label>
            <label class="check-row">
                <input type="checkbox" name="order" value="1" <?= $orderOnly ? 'checked' : '' ?>>
                <span>Под заказ</span>
            </label>
            <button type="submit" class="full-btn">Применить</button>
        </form>
    </aside>

    <section class="catalog-content">
        <div class="catalog-toolbar">
            <span>Найдено товаров: <b><?= (int)$total ?></b></span>
            <form action="catalog.php" method="get" class="sort-form">
                <?php foreach ($_GET as $key => $value): ?>
                    <?php if ($key !== 'sort' && $key !== 'page'): ?>
                        <input type="hidden" name="<?= e($key) ?>" value="<?= e((string)$value) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <select name="sort" onchange="this.form.submit()">
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Сначала дешевле</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Сначала дороже</option>
                    <option value="stock_desc" <?= $sort === 'stock_desc' ? 'selected' : '' ?>>Больше в наличии</option>
                    <option value="lead_asc" <?= $sort === 'lead_asc' ? 'selected' : '' ?>>Быстрее поставка</option>
                    <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>По названию</option>
                </select>
            </form>
        </div>

        <div class="product-list">
            <?php if (!$products): ?>
                <div class="empty-state">По выбранным параметрам ничего не найдено. Попробуйте изменить фильтры.</div>
            <?php endif; ?>

            <?php foreach ($products as $product):
                $cat = inferCategory($product['name'], $product['specs']);
            ?>
                <article class="product-item">
                    <?= productImageSvg($cat) ?>
                    <div class="product-info">
                        <small><?= e($product['sku'] ?: 'Без артикула') ?> · <?= e($cat) ?></small>
                        <h2><?= e($product['name']) ?></h2>
                        <p><?= e($product['specs'] ?: 'Характеристики уточняются') ?></p>
                        <div class="item-meta">
                            <span><?= stockText($product['total_stock']) ?></span>
                            <span>Поставщиков: <?= (int)$product['supplier_count'] ?></span>
                            <span>Срок: <?= leadTimeText($product['min_lead']) ?></span>
                        </div>
                    </div>
                    <div class="product-actions">
                        <strong><?= money($product['min_price'], $product['vat_rate'] ?? 20) ?></strong>
                        <small>цена с НДС</small>
                        <div class="action-row">
                            <a href="product.php?id=<?= (int)$product['id'] ?>">Подробнее</a>
                            <button
                                class="favorite-heart js-favorite"
                                type="button"
                                aria-label="Добавить в избранное"
                                title="Добавить в избранное"
                                data-id="<?= (int)$product['id'] ?>"
                                data-name="<?= e($product['name']) ?>"
                                data-sku="<?= e($product['sku'] ?: 'Без артикула') ?>"
                                data-category="<?= e($cat) ?>"
                                data-price="<?= e(money($product['min_price'], $product['vat_rate'] ?? 20)) ?>"
                                data-url="product.php?id=<?= (int)$product['id'] ?>">♡</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === 1 || $i === $totalPages || abs($i - $page) <= 2): ?>
                        <a class="<?= $i === $page ? 'active' : '' ?>" href="catalog.php?<?= buildQuery(['page' => $i]) ?>"><?= $i ?></a>
                    <?php elseif (abs($i - $page) === 3): ?>
                        <span>…</span>
                    <?php endif; ?>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
