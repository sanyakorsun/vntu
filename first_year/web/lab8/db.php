<?php
function getDbConnection(): PDO
{
    $dbPath = __DIR__ . '/survey.sqlite';
    $dsn = "sqlite:$dbPath";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, null, null, $options);

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS survey_responses (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            respondent_name TEXT NOT NULL,
            respondent_email TEXT NOT NULL,
            favorite_sport TEXT NOT NULL,
            watch_frequency TEXT NOT NULL,
            f1_driver TEXT DEFAULT "Не вказано",
            comment TEXT,
            submitted_at TEXT NOT NULL
        )
    ');

    return $pdo;
}