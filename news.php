<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Новости — Экситон';
$news = [
    [
        'date' => '20.06.2026',
        'tag' => 'База товаров',
        'title' => 'Новые поставщики в нашей базе',
        'text' => 'В систему добавлены новые предложения по промышленному оборудованию и комплектующим для шкафов управления.',
        'icon' => '▦',
    ],
    [
        'date' => '18.06.2026',
        'tag' => 'Ассортимент',
        'title' => 'Расширение ассортимента товаров',
        'text' => 'Обновлены позиции по вентиляции, корпусам, клеммам, светильникам и расходным материалам.',
        'icon' => '◎',
    ],
    [
        'date' => '14.06.2026',
        'tag' => 'Выставки',
        'title' => 'Участие в выставке ИННОПРОМ 2026',
        'text' => 'Компания представила решения для быстрого поиска оборудования и сравнения предложений поставщиков.',
        'icon' => '◈',
    ],
    [
        'date' => '10.06.2026',
        'tag' => 'Поиск',
        'title' => 'Обновление функционала поиска',
        'text' => 'Добавлены фильтры по поставщику, наличию, цене и срокам поставки.',
        'icon' => '⌕',
    ],
    [
        'date' => '05.06.2026',
        'tag' => 'Интеграции',
        'title' => 'Интеграция с новыми системами',
        'text' => 'Подготовлены тестовые сценарии для обмена данными с внутренними учетными системами.',
        'icon' => '☷',
    ],
    [
        'date' => '01.06.2026',
        'tag' => 'Сервис',
        'title' => 'Снижение сроков поставки',
        'text' => 'Для части позиций в наличии сокращены расчетные сроки поставки до одного-трех рабочих дней.',
        'icon' => '◴',
    ],
];
require __DIR__ . '/includes/header.php';
$newsDetailUrl = 'news-example.php';
?>
<div class="page-title-row news-title-row">
    <div>
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Новости</div>
        <h1>Новости</h1>
    </div>
    <form class="inline-search" action="news.php" method="get">
        <input type="search" placeholder="Поиск по новостям" disabled>
    </form>
</div>

<div class="tabs">
    <a class="active" href="news.php">Все новости</a>
    <a href="news.php?tab=updates">Обновления</a>
    <a href="news.php?tab=events">Мероприятия</a>
    <a href="news.php?tab=articles">Статьи</a>
</div>

<section class="news-grid">
    <?php foreach ($news as $item): ?>
        <article class="news-card">
            <a class="news-card-main-link" href="<?= e($newsDetailUrl) ?>" aria-label="<?= e('Открыть новость: ' . $item['title']) ?>"></a>
            <div class="news-image"><span><?= e($item['icon']) ?></span></div>
            <div class="news-content">
                <small><?= e($item['date']) ?> · <?= e($item['tag']) ?></small>
                <h2><?= e($item['title']) ?></h2>
                <p><?= e($item['text']) ?></p>
                <a class="news-more-link" href="<?= e($newsDetailUrl) ?>">Подробнее →</a>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<nav class="pagination news-pagination">
    <a class="active" href="news.php?page=1">1</a>
    <a href="news.php?page=2">2</a>
    <a href="news.php?page=3">3</a>
    <span>…</span>
    <a href="news.php?page=8">8</a>
</nav>
<?php require __DIR__ . '/includes/footer.php'; ?>
