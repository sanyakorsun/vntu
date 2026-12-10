<?php
require_once 'view.php';

// Вбудований сервер PHP обробляє один запит за раз, тому локально json.php беремо з порту 8001
if (PHP_SAPI === 'cli-server') {
    $url = 'http://localhost:8001/json.php';
} else {
    $url = 'http://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/json.php';
}
$json = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 10]]));
$rows = $json === false ? null : json_decode($json, true);

renderTable('Відповіді анкети', $rows ?? [], $rows === null ? 'Не вдалося отримати дані з json.php.' : '');
