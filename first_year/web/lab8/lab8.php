<?php
require_once 'view.php';

// Збирає всі записи про людей в один масив незалежно від вкладеності
function collectPeople($node, array &$people): void {
    if (is_object($node)) $node = get_object_vars($node);
    if (!is_array($node)) return;
    if (isset($node['givenName'])) {
        unset($node['url']);
        $people[] = $node;
        return;
    }
    foreach ($node as $child) collectPeople($child, $people);
}

// lab.vntu.org недоступний, тому використано відкритий API про Формулу-1
$url = 'https://api.jolpi.ca/ergast/f1/current/drivers.json';
$json = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 10]]));

$people = [];
$error = '';
if (!extension_loaded('openssl')) {
    $error = 'У PHP вимкнене розширення openssl (потрібне для https).';
} elseif ($json === false) {
    $error = 'Не вдалося отримати дані з сервера.';
} else {
    $data = json_decode($json);   // JSON -> об'єкти PHP
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error = 'Сервер повернув некоректний JSON.';
    } else {
        collectPeople($data, $people);
        if (!$people) $error = 'У відповіді не знайдено записів про людей.';
    }
}
renderTable('Дані з REST API', $people, $error);