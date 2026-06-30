<?php
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function currentPage(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}

function activeClass(string $page): string
{
    return currentPage() === $page ? 'is-active' : '';
}

function money($value, $vatRate = 20): string
{
    if ($value === null || $value === '') {
        return 'по запросу';
    }

    $withVat = (float)$value * (1 + ((float)$vatRate / 100));
    return number_format($withVat, 2, ',', ' ') . ' ₽';
}

function noVatMoney($value): string
{
    if ($value === null || $value === '') {
        return 'по запросу';
    }
    return number_format((float)$value, 2, ',', ' ') . ' ₽';
}

function leadTimeText($days): string
{
    $days = (int)$days;
    if ($days <= 0) {
        return 'уточняется';
    }

    $last = $days % 10;
    $lastTwo = $days % 100;
    if ($last === 1 && $lastTwo !== 11) {
        return $days . ' день';
    }
    if ($last >= 2 && $last <= 4 && !in_array($lastTwo, [12, 13, 14], true)) {
        return $days . ' дня';
    }
    return $days . ' дней';
}

function stockText($stock): string
{
    $stock = (int)$stock;
    return $stock > 0 ? 'В наличии: ' . $stock . ' шт.' : 'Под заказ';
}

function categoryMap(): array
{
    return [
        'Корпуса' => ['корпус', 'шкаф', 'полка', 'рейк', 'кронштейн', 'карман'],
        'Вентиляция' => ['вентилятор', 'фильтр', 'решетка', 'решётка'],
        'Электроавтоматика' => ['выключатель', 'автомат', 'реле', 'контроллер', 'барьер', 'термостат'],
        'Клеммы' => ['клемм', 'держатель', 'маркировка', 'фиксатор', 'розетка'],
        'Кабель и провод' => ['провод', 'кабель', 'патч', 'разъём', 'термоусаживаемая', 'трубка', 'хомут'],
        'Комплектующие' => ['сальник', 'винт', 'шайба', 'болт', 'гайка', 'шина', 'знак', 'этикетка'],
    ];
}

function categoryIcon(string $category): string
{
    switch ($category) {
        case 'Корпуса':
            return '▣';
        case 'Вентиляция':
            return '◎';
        case 'Электроавтоматика':
            return '⚙';
        case 'Клеммы':
            return '⌁';
        case 'Кабель и провод':
            return '〰';
        case 'Комплектующие':
            return '◈';
        default:
            return '◇';
    }
}

function inferCategory(?string $name, ?string $specs = ''): string
{
    $text = mb_strtolower(($name ?? '') . ' ' . ($specs ?? ''), 'UTF-8');
    foreach (categoryMap() as $category => $keywords) {
        foreach ($keywords as $keyword) {
            if (mb_strpos($text, $keyword, 0, 'UTF-8') !== false) {
                return $category;
            }
        }
    }
    return 'Прочее';
}

function categoryWhere(string $category, array &$params): string
{
    $map = categoryMap();
    $parts = [];

    if ($category === 'Прочее') {
        foreach ($map as $keywords) {
            foreach ($keywords as $keyword) {
                $parts[] = '(LOWER(p.name) LIKE ? OR LOWER(COALESCE(p.specs, "")) LIKE ?)';
                $needle = '%' . mb_strtolower($keyword, 'UTF-8') . '%';
                $params[] = $needle;
                $params[] = $needle;
            }
        }
        return 'NOT (' . implode(' OR ', $parts) . ')';
    }

    if (!isset($map[$category])) {
        return '1=1';
    }

    foreach ($map[$category] as $keyword) {
        $parts[] = '(LOWER(p.name) LIKE ? OR LOWER(COALESCE(p.specs, "")) LIKE ?)';
        $needle = '%' . mb_strtolower($keyword, 'UTF-8') . '%';
        $params[] = $needle;
        $params[] = $needle;
    }

    return '(' . implode(' OR ', $parts) . ')';
}

function getSuppliersForSelect(): array
{
    return db()->query('SELECT id, name, city FROM suppliers ORDER BY name')->fetchAll();
}

function getSiteStats(): array
{
    $pdo = db();
    return [
        'suppliers' => (int)$pdo->query('SELECT COUNT(*) FROM suppliers')->fetchColumn(),
        'products' => (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
        'offers' => (int)$pdo->query('SELECT COUNT(*) FROM offers')->fetchColumn(),
        'stock' => (int)$pdo->query('SELECT COALESCE(SUM(stock), 0) FROM offers')->fetchColumn(),
    ];
}

function minMaxPrice(): array
{
    $row = db()->query('SELECT MIN(price_no_vat) AS min_price, MAX(price_no_vat) AS max_price FROM offers')->fetch();
    return [
        'min' => (float)($row['min_price'] ?? 0),
        'max' => (float)($row['max_price'] ?? 0),
    ];
}

function buildQuery(array $extra = []): string
{
    $query = array_merge($_GET, $extra);
    foreach ($query as $key => $value) {
        if ($value === '' || $value === null) {
            unset($query[$key]);
        }
    }
    return http_build_query($query);
}

function shortText(?string $text, int $length = 120): string
{
    $text = trim((string)$text);
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length, 'UTF-8') . '…';
}

function splitSpecs(?string $specs): array
{
    $items = preg_split('/[;|]/u', (string)$specs);
    return array_values(array_filter(array_map('trim', $items)));
}

function productImageSvg(string $category): string
{
    $icon = categoryIcon($category);
    return '<div class="product-art"><span>' . e($icon) . '</span></div>';
}

function pageTitle(string $title): string
{
    return $title . ' — Экситон';
}
