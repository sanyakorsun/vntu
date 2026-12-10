<?php
// Спільна функція: виводить масив записів у HTML-таблицю
function renderTable(string $title, array $rows, string $error = ''): void {
    $e = fn($v) => htmlspecialchars(is_array($v) ? implode(', ', array_map('strval', $v)) : (string)$v);
    $keys = [];
    foreach ($rows as $row) $keys += array_flip(array_keys($row));
    echo '<!doctype html><html lang="uk"><head><meta charset="UTF-8"><title>' . $e($title) . '</title>';
    echo '<link rel="stylesheet" href="style.css"><style>table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}</style></head>';
    echo '<body>';
    $page = basename($_SERVER['SCRIPT_NAME']);
    echo str_replace('href="' . $page . '"', 'href="' . $page . '" class="active"', <<<'HTML'
<header>
<h1>Спорт</h1>
<nav><ul class="menu">
<li><a href="index.html">Головна</a></li>
<li><a href="football.html">Футбол</a></li>
<li><a href="tennis.html">Теніс</a></li>
<li><a href="f1.html">Формула-1</a></li>
<li><a href="survey.php">Опитування</a></li>
<li><a href="jokes.html">Жарти</a></li>
<li><a href="table.html">Таблиця</a></li>
<li><a href="lab8.php">REST API</a></li>
<li><a href="json.php">JSON</a></li>
<li><a href="preview.php">Відповіді</a></li>
</ul></nav>
</header>
HTML);
    echo '<div class="container"><main><h2>' . $e($title) . '</h2>';
    if ($error !== '') {
        echo '<p>' . $e($error) . '</p>';
    } else {
        echo '<p>Записів: ' . count($rows) . '</p><table><tr>';
        foreach (array_keys($keys) as $k) echo '<th>' . $e($k) . '</th>';
        echo '</tr>';
        foreach ($rows as $row) {
            echo '<tr>';
            foreach (array_keys($keys) as $k) echo '<td>' . $e($row[$k] ?? '') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    echo '</main></div></body></html>';
}
