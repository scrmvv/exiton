<?php
require_once __DIR__ . '/../includes/functions.php';
$pdo = db();
$adminTitle = 'Предложения';
$message = '';
$editId = (int)($_GET['edit'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $productId = (int)($_POST['product_id'] ?? 0);
    $supplierId = (int)($_POST['supplier_id'] ?? 0);
    $price = (float)($_POST['price_no_vat'] ?? 0);
    $vat = (float)($_POST['vat_rate'] ?? 20);
    $stock = (int)($_POST['stock'] ?? 0);
    $lead = (int)($_POST['lead_time_days'] ?? 0);

    if ($productId <= 0 || $price <= 0) {
        $message = 'Укажите товар и цену.';
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE offers SET product_id = ?, supplier_id = ?, price_no_vat = ?, vat_rate = ?, stock = ?, lead_time_days = ? WHERE id = ?');
        $stmt->execute([$productId, $supplierId ?: null, $price, $vat, $stock, $lead, $id]);
        header('Location: offers.php?saved=1');
        exit;
    } else {
        $stmt = $pdo->prepare('INSERT INTO offers (product_id, supplier_id, price_no_vat, vat_rate, stock, lead_time_days) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$productId, $supplierId ?: null, $price, $vat, $stock, $lead]);
        header('Location: offers.php?saved=1');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM offers WHERE id = ?');
    $stmt->execute([$deleteId]);
    header('Location: offers.php?deleted=1');
    exit;
}

$edit = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM offers WHERE id = ?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$params = [];
$where = '1=1';
if ($q !== '') {
    $where = '(p.name LIKE ? OR p.sku LIKE ? OR s.name LIKE ?)';
    $needle = '%' . $q . '%';
    $params = [$needle, $needle, $needle];
}
$stmt = $pdo->prepare("\n    SELECT o.*, p.name AS product_name, p.sku, s.name AS supplier_name\n    FROM offers o\n    LEFT JOIN products p ON p.id = o.product_id\n    LEFT JOIN suppliers s ON s.id = o.supplier_id\n    WHERE {$where}\n    ORDER BY o.id DESC\n    LIMIT 100\n");
$stmt->execute($params);
$offers = $stmt->fetchAll();
$products = $pdo->query('SELECT id, sku, name FROM products ORDER BY id DESC LIMIT 600')->fetchAll();
$suppliers = getSuppliersForSelect();

require __DIR__ . '/_header.php';
?>
<h1>Предложения</h1>
<?php if (isset($_GET['saved'])): ?><div class="success">Предложение сохранено.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="success">Предложение удалено.</div><?php endif; ?>
<?php if ($message): ?><div class="error"><?= e($message) ?></div><?php endif; ?>

<section class="admin-card">
    <h2><?= $edit ? 'Редактировать предложение' : 'Добавить предложение' ?></h2>
    <form method="post" class="admin-form grid-form">
        <input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? 0)) ?>">
        <label>Товар
            <select name="product_id" required>
                <option value="">Выберите товар</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int)$product['id'] ?>" <?= (int)($edit['product_id'] ?? 0) === (int)$product['id'] ? 'selected' : '' ?>>#<?= (int)$product['id'] ?> <?= e(shortText(($product['sku'] ? $product['sku'] . ' — ' : '') . $product['name'], 100)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Поставщик
            <select name="supplier_id">
                <option value="">Без поставщика</option>
                <?php foreach ($suppliers as $supplier): ?>
                    <option value="<?= (int)$supplier['id'] ?>" <?= (int)($edit['supplier_id'] ?? 0) === (int)$supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Цена без НДС<input type="number" name="price_no_vat" min="0" step="0.01" required value="<?= e((string)($edit['price_no_vat'] ?? '')) ?>"></label>
        <label>НДС, %<input type="number" name="vat_rate" min="0" step="0.01" value="<?= e((string)($edit['vat_rate'] ?? '20')) ?>"></label>
        <label>Наличие, шт.<input type="number" name="stock" min="0" step="1" value="<?= e((string)($edit['stock'] ?? '0')) ?>"></label>
        <label>Срок, дней<input type="number" name="lead_time_days" min="0" step="1" value="<?= e((string)($edit['lead_time_days'] ?? '0')) ?>"></label>
        <div class="form-actions">
            <button type="submit">Сохранить</button>
            <?php if ($edit): ?><a href="offers.php">Отмена</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <div class="table-head">
        <h2>Список предложений</h2>
        <form method="get"><input name="q" value="<?= e($q) ?>" placeholder="Поиск"><button>Найти</button></form>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Товар</th><th>Поставщик</th><th>Цена</th><th>Наличие</th><th>Срок</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($offers as $offer): ?>
            <tr>
                <td><?= (int)$offer['id'] ?></td>
                <td><?= e(shortText(($offer['sku'] ? $offer['sku'] . ' — ' : '') . $offer['product_name'], 95)) ?></td>
                <td><?= e($offer['supplier_name'] ?? '—') ?></td>
                <td><?= noVatMoney($offer['price_no_vat']) ?></td>
                <td><?= (int)$offer['stock'] ?></td>
                <td><?= leadTimeText($offer['lead_time_days']) ?></td>
                <td class="row-actions">
                    <a href="offers.php?edit=<?= (int)$offer['id'] ?>">Изм.</a>
                    <a href="offers.php?delete=<?= (int)$offer['id'] ?>" data-confirm="Удалить предложение?">Удал.</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
