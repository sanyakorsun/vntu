<?php
require_once 'db.php';

$rows = getDbConnection()->query('SELECT * FROM survey_responses ORDER BY id')->fetchAll();
$result = array_map(fn($r) => [
    'name'            => $r['respondent_name'],
    'email'           => $r['respondent_email'],
    'favorite_sport'  => $r['favorite_sport'],
    'watch_frequency' => $r['watch_frequency'],
    'f1_driver'       => $r['f1_driver'],
    'comment'         => $r['comment'],
    'submitted_at'    => $r['submitted_at'],
], $rows);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
