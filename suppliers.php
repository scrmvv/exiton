<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Поставщики — Экситон';
$pdo = db();
$q = trim($_GET['q'] ?? '');
$city = trim($_GET['city'] ?? '');
$sort = $_GET['sort'] ?? 'offers_desc';

$params = [];
$where = ['1=1'];
if ($q !== '') {
    $where[] = '(s.name LIKE ? OR s.inn LIKE ? OR s.city LIKE ?)';
    $needle = '%' . $q . '%';
    array_push($params, $needle, $needle, $needle);
}
if ($city !== '') {
    $where[] = 's.city = ?';
    $params[] = $city;
}
$whereSql = implode(' AND ', $where);
switch ($sort) {
    case 'name_asc':
        $orderSql = 's.name ASC';
        break;
    case 'city_asc':
        $orderSql = 's.city ASC, s.name ASC';
        break;
    default:
        $orderSql = 'offers_count DESC, s.name ASC';
        break;
}

$sql = "
    SELECT s.*, COUNT(o.id) AS offers_count, COUNT(DISTINCT o.product_id) AS products_count, COALESCE(SUM(o.stock), 0) AS stock_total, MIN(o.lead_time_days) AS min_lead
    FROM suppliers s
    LEFT JOIN offers o ON o.supplier_id = s.id
    WHERE {$whereSql}
    GROUP BY s.id, s.name, s.inn, s.city
    ORDER BY {$orderSql}
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$suppliers = $stmt->fetchAll();
$cities = $pdo->query('SELECT DISTINCT city FROM suppliers WHERE city IS NOT NULL AND city <> "" ORDER BY city')->fetchAll(PDO::FETCH_COLUMN);

require __DIR__ . '/includes/header.php';
?>
<div class="page-title-row">
    <div>
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Поставщики</div>
        <h1>Поставщики</h1>
    </div>
</div>

<form class="search-panel" action="suppliers.php" method="get">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Введите название поставщика или ИНН">
    <button type="submit">Найти</button>
</form>

<div class="catalog-layout suppliers-layout">
    <aside class="filters">
        <div class="filter-head">
            <h3>Фильтры</h3>
            <a href="suppliers.php">Сбросить все</a>
        </div>
        <form action="suppliers.php" method="get">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <label>
                <span>Регион</span>
                <select name="city">
                    <option value="">Все города</option>
                    <?php foreach ($cities as $item): ?>
                        <option value="<?= e($item) ?>" <?= $city === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Сортировка</span>
                <select name="sort">
                    <option value="offers_desc" <?= $sort === 'offers_desc' ? 'selected' : '' ?>>Больше предложений</option>
                    <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>По названию</option>
                    <option value="city_asc" <?= $sort === 'city_asc' ? 'selected' : '' ?>>По городу</option>
                </select>
            </label>
            <button type="submit" class="full-btn">Применить</button>
        </form>
    </aside>

    <section class="catalog-content">
        <div class="catalog-toolbar">
            <span>Найдено поставщиков: <b><?= count($suppliers) ?></b></span>
        </div>

        <div class="supplier-list">
            <?php foreach ($suppliers as $supplier): ?>
                <article class="supplier-card">
                    <div class="supplier-badge">⌂</div>
                    <div class="supplier-info">
                        <h2><?= e($supplier['name']) ?></h2>
                        <p><?= e($supplier['city'] ?: 'Город не указан') ?> · ИНН <?= e($supplier['inn'] ?: '—') ?></p>
                        <div class="item-meta">
                            <span>Товаров: <?= (int)$supplier['products_count'] ?></span>
                            <span>Предложений: <?= (int)$supplier['offers_count'] ?></span>
                            <span><?= stockText($supplier['stock_total']) ?></span>
                        </div>
                    </div>
                    <a href="catalog.php?supplier_id=<?= (int)$supplier['id'] ?>">Подробнее</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
