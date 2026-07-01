<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Контакты — Экситон';
require __DIR__ . '/includes/header.php';
?>
<div class="page-title-row contacts-title-row">
    <div>
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Контакты</div>
        <h1>Контакты</h1>
        <p>Мы всегда готовы помочь вам с подбором оборудования.</p>
    </div>
</div>

<section class="contacts-layout">
    <div class="contact-card">
        <div class="contact-line">
            <span><img src="assets/img/contacts/geo-location.svg" alt="" width="28" height="28"></span>
            <div>
                <strong>Адрес</strong>
                <p>450037, Республика Башкортостан, г. Уфа, ул. Комсомольская, д. 98</p>
            </div>
        </div>
        <div class="contact-line">
            <span><img src="assets/img/contacts/phone.svg" alt="" width="28" height="28"></span>
            <div>
                <strong>Телефон</strong>
                <p>+7 (347) 226-96-36</p>
            </div>
        </div>
        <div class="contact-line">
            <span><img src="assets/img/contacts/email.svg" alt="" width="28" height="28"></span>
            <div>
                <strong>Email</strong>
                <p>ea@eksiton.ru</p>
            </div>
        </div>
        <div class="contact-line">
            <span><img src="assets/img/contacts/time-fill.svg" alt="" width="28" height="28"></span>
            <div>
                <strong>Режим работы</strong>
                <p>Пн–Пт: 9:00 — 18:00</p>
            </div>
        </div>
        <a class="full-btn" href="mailto:ea@eksiton.ru">Написать нам</a>
    </div>

    <div class="map-frame" aria-label="Карта офиса Экситон">
        <iframe
            src="https://yandex.ru/map-widget/v1/?text=450037%2C%20%D0%A0%D0%B5%D1%81%D0%BF%D1%83%D0%B1%D0%BB%D0%B8%D0%BA%D0%B0%20%D0%91%D0%B0%D1%88%D0%BA%D0%BE%D1%80%D1%82%D0%BE%D1%81%D1%82%D0%B0%D0%BD%2C%20%D0%B3.%20%D0%A3%D1%84%D0%B0%2C%20%D1%83%D0%BB.%20%D0%9A%D0%BE%D0%BC%D1%81%D0%BE%D0%BC%D0%BE%D0%BB%D1%8C%D1%81%D0%BA%D0%B0%D1%8F%2C%20%D0%B4.%2098&z=16"
            width="100%"
            height="100%"
            frameborder="0"
            allowfullscreen="true"></iframe>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
