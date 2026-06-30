<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Экситон';
$bodyClass = $bodyClass ?? '';
$currentPageName = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
function header_attr($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function header_active($page, $currentPageName) {
    return $currentPageName === $page ? 'is-active' : '';
}
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=1200">
    <title><?= header_attr($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=5">
</head>
<body class="<?= header_attr($bodyClass) ?>">
<div class="site-shell">
<header class="header">
    <a class="logo" href="index.php" aria-label="Экситон — главная">
        <img class="logo-mark-img" src="assets/img/logo-mark-white.png" alt="" width="40" height="40">
        <span class="logo-text">Экситон</span>
    </a>
    <nav class="nav">
        <a class="<?= header_active('index.php', $currentPageName) ?>" href="index.php">Главная</a>
        <a class="<?= header_active('catalog.php', $currentPageName) ?>" href="catalog.php">Товары</a>
        <a class="<?= header_active('suppliers.php', $currentPageName) ?>" href="suppliers.php">Поставщики</a>
        <a class="<?= header_active('news.php', $currentPageName) ?>" href="news.php">Новости</a>
        <a class="<?= header_active('contacts.php', $currentPageName) ?>" href="contacts.php">Контакты</a>
        <a class="<?= header_active('favorites.php', $currentPageName) ?> nav-favorites" href="favorites.php" aria-label="Избранное">Избранное <span class="favorites-count js-favorites-count">0</span></a>
    </nav>
    <a class="header-search" href="catalog.php">Поиск товаров</a>
</header>
<main class="main">
