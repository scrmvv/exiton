<?php
require_once __DIR__ . '/../includes/functions.php';
$pdo = db();
$adminTitle = 'Товары';
$message = '';
$editId = (int)($_GET['edit'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $sku = trim($_POST['sku'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $specs = trim($_POST['specs'] ?? '');

    if ($name === '') {
        $message = 'Название обязательно.';
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE products SET sku = ?, name = ?, specs = ? WHERE id = ?');
        $stmt->execute([$sku ?: null, $name, $specs ?: null, $id]);
        header('Location: products.php?saved=1');
        exit;
    } else {
        $stmt = $pdo->prepare('INSERT INTO products (sku, name, specs) VALUES (?, ?, ?)');
        $stmt->execute([$sku ?: null, $name, $specs ?: null]);
        header('Location: products.php?saved=1');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$deleteId]);
    header('Location: products.php?deleted=1');
    exit;
}

$edit = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$params = [];
$where = '1=1';
if ($q !== '') {
    $where = '(name LIKE ? OR sku LIKE ? OR specs LIKE ?)';
    $needle = '%' . $q . '%';
    $params = [$needle, $needle, $needle];
}
$stmt = $pdo->prepare("SELECT * FROM products WHERE {$where} ORDER BY id DESC LIMIT 80");
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/_header.php';
?>
<h1>Товары</h1>
<?php if (isset($_GET['saved'])): ?><div class="success">Товар сохранён.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="success">Товар удалён.</div><?php endif; ?>
<?php if ($message): ?><div class="error"><?= e($message) ?></div><?php endif; ?>

<section class="admin-card">
    <h2><?= $edit ? 'Редактировать товар' : 'Добавить товар' ?></h2>
    <form method="post" class="admin-form">
        <input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? 0)) ?>">
        <label>Артикул<input name="sku" value="<?= e($edit['sku'] ?? '') ?>"></label>
        <label>Название<textarea name="name" rows="3" required><?= e($edit['name'] ?? '') ?></textarea></label>
        <label>Характеристики<textarea name="specs" rows="2"><?= e($edit['specs'] ?? '') ?></textarea></label>
        <div class="form-actions">
            <button type="submit">Сохранить</button>
            <?php if ($edit): ?><a href="products.php">Отмена</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <div class="table-head">
        <h2>Список товаров</h2>
        <form method="get"><input name="q" value="<?= e($q) ?>" placeholder="Поиск"><button>Найти</button></form>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Артикул</th><th>Название</th><th>Характеристики</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= (int)$product['id'] ?></td>
                <td><?= e($product['sku'] ?? '') ?></td>
                <td><?= e(shortText($product['name'], 90)) ?></td>
                <td><?= e(shortText($product['specs'], 70)) ?></td>
                <td class="row-actions">
                    <a href="products.php?edit=<?= (int)$product['id'] ?>">Изм.</a>
                    <a href="products.php?delete=<?= (int)$product['id'] ?>" data-confirm="Удалить товар? Связанные предложения тоже удалятся.">Удал.</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
