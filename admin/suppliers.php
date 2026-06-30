<?php
require_once __DIR__ . '/../includes/functions.php';
$pdo = db();
$adminTitle = 'Поставщики';
$message = '';
$editId = (int)($_GET['edit'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $inn = trim($_POST['inn'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if ($name === '') {
        $message = 'Название обязательно.';
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE suppliers SET name = ?, inn = ?, city = ? WHERE id = ?');
        $stmt->execute([$name, $inn ?: null, $city ?: null, $id]);
        header('Location: suppliers.php?saved=1');
        exit;
    } else {
        $stmt = $pdo->prepare('INSERT INTO suppliers (name, inn, city) VALUES (?, ?, ?)');
        $stmt->execute([$name, $inn ?: null, $city ?: null]);
        header('Location: suppliers.php?saved=1');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM suppliers WHERE id = ?');
    $stmt->execute([$deleteId]);
    header('Location: suppliers.php?deleted=1');
    exit;
}

$edit = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM suppliers WHERE id = ?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$params = [];
$where = '1=1';
if ($q !== '') {
    $where = '(s.name LIKE ? OR s.inn LIKE ? OR s.city LIKE ?)';
    $needle = '%' . $q . '%';
    $params = [$needle, $needle, $needle];
}
$stmt = $pdo->prepare("\n    SELECT s.*, COUNT(o.id) AS offers_count\n    FROM suppliers s\n    LEFT JOIN offers o ON o.supplier_id = s.id\n    WHERE {$where}\n    GROUP BY s.id, s.name, s.inn, s.city\n    ORDER BY s.id DESC\n    LIMIT 80\n");
$stmt->execute($params);
$suppliers = $stmt->fetchAll();

require __DIR__ . '/_header.php';
?>
<h1>Поставщики</h1>
<?php if (isset($_GET['saved'])): ?><div class="success">Поставщик сохранён.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="success">Поставщик удалён.</div><?php endif; ?>
<?php if ($message): ?><div class="error"><?= e($message) ?></div><?php endif; ?>

<section class="admin-card">
    <h2><?= $edit ? 'Редактировать поставщика' : 'Добавить поставщика' ?></h2>
    <form method="post" class="admin-form grid-form">
        <input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? 0)) ?>">
        <label>Название<input name="name" required value="<?= e($edit['name'] ?? '') ?>"></label>
        <label>ИНН<input name="inn" value="<?= e($edit['inn'] ?? '') ?>"></label>
        <label>Город<input name="city" value="<?= e($edit['city'] ?? '') ?>"></label>
        <div class="form-actions">
            <button type="submit">Сохранить</button>
            <?php if ($edit): ?><a href="suppliers.php">Отмена</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <div class="table-head">
        <h2>Список поставщиков</h2>
        <form method="get"><input name="q" value="<?= e($q) ?>" placeholder="Поиск"><button>Найти</button></form>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Название</th><th>ИНН</th><th>Город</th><th>Предложений</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($suppliers as $supplier): ?>
            <tr>
                <td><?= (int)$supplier['id'] ?></td>
                <td><?= e($supplier['name']) ?></td>
                <td><?= e($supplier['inn'] ?? '') ?></td>
                <td><?= e($supplier['city'] ?? '') ?></td>
                <td><?= (int)$supplier['offers_count'] ?></td>
                <td class="row-actions">
                    <a href="suppliers.php?edit=<?= (int)$supplier['id'] ?>">Изм.</a>
                    <a href="suppliers.php?delete=<?= (int)$supplier['id'] ?>" data-confirm="Удалить поставщика? В предложениях он станет пустым.">Удал.</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
