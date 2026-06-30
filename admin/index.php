<?php
require_once __DIR__ . '/../includes/functions.php';
$adminTitle = 'Главная';
$stats = getSiteStats();
require __DIR__ . '/_header.php';
?>
<h1>Простая админка</h1>
<p class="muted">Минимальный интерфейс для локальной работы с товарами, поставщиками и предложениями.</p>
<section class="dashboard-grid">
    <a href="products.php"><strong><?= (int)$stats['products'] ?></strong><span>Товары</span></a>
    <a href="suppliers.php"><strong><?= (int)$stats['suppliers'] ?></strong><span>Поставщики</span></a>
    <a href="offers.php"><strong><?= (int)$stats['offers'] ?></strong><span>Предложения</span></a>
    <a href="../catalog.php"><strong><?= number_format($stats['stock'], 0, ',', ' ') ?></strong><span>Остатки, шт.</span></a>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
