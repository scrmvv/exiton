<?php
require_once __DIR__ . '/../includes/functions.php';
$adminTitle = $adminTitle ?? 'Админка';
?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=1200">
    <title><?= e($adminTitle) ?> — Экситон</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<header class="admin-header">
    <a href="index.php" class="admin-logo">Экситон / админка</a>
    <nav>
        <a href="index.php">Главная</a>
        <a href="products.php">Товары</a>
        <a href="suppliers.php">Поставщики</a>
        <a href="offers.php">Предложения</a>
        <a href="../index.php" target="_blank">Сайт</a>
    </nav>
</header>
<main class="admin-main">
