<?php
// Настройки подключения под XAMPP.
// По умолчанию в XAMPP: пользователь root, пароль пустой.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'equipment_aggregator');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<div style="font-family:Arial,sans-serif;max-width:760px;margin:60px auto;padding:24px;border:1px solid #dbe3ef;border-radius:16px">';
        echo '<h2 style="margin-top:0">Не удалось подключиться к базе данных</h2>';
        echo '<p>Проверьте, что XAMPP запущен, база <b>' . htmlspecialchars(DB_NAME) . '</b> создана и дамп импортирован.</p>';
        echo '<p style="color:#64748b">Техническая ошибка: ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '</div>';
        exit;
    }

    return $pdo;
}
