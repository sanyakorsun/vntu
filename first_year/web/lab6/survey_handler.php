<?php
date_default_timezone_set('Europe/Kyiv');
require_once __DIR__ . '/db.php';

function saveSurveyResponse(array $postData): array
{
    $name = trim($postData['name'] ?? '');
    $email = trim($postData['email'] ?? '');
    $favoriteSport = trim($postData['favorite_sport'] ?? '');
    $watchFrequency = trim($postData['watch_frequency'] ?? '');
    $f1Driver = trim($postData['f1_driver'] ?? '');
    $comment = trim($postData['comment'] ?? '');

    if ($name === '' || $email === '' || $favoriteSport === '' || $watchFrequency === '') {
        return [
            'success' => false,
            'message' => 'Будь ласка, заповніть усі обов’язкові поля.'
        ];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Введено некоректну електронну пошту.'
        ];
    }

    $driverValue = $f1Driver !== '' ? $f1Driver : 'Не вказано';
    $commentValue = $comment !== '' ? $comment : 'Без коментаря';
    $dbTimestamp = date('Y-m-d H:i:s');
    $displayTimestamp = date('d.m.Y H:i:s');

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO survey_responses 
            (respondent_name, respondent_email, favorite_sport, watch_frequency, f1_driver, comment, submitted_at) 
            VALUES (:name, :email, :sport, :frequency, :driver, :comment, :submitted_at)'
        );
        $stmt->execute([
            ':name'         => $name,
            ':email'        => $email,
            ':sport'        => $favoriteSport,
            ':frequency'    => $watchFrequency,
            ':driver'       => $driverValue,
            ':comment'      => $commentValue,
            ':submitted_at' => $dbTimestamp
        ]);
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Помилка запису в базу даних: ' . $e->getMessage()
        ];
    }

    $fileTimestamp = date('Y-m-d_H-i-s');
    $surveyDir = __DIR__ . '/survey';
    if (!is_dir($surveyDir)) {
        mkdir($surveyDir, 0777, true);
    }

    $filename = "{$surveyDir}/{$fileTimestamp}_" . uniqid() . ".json";
    $record = [
        'submitted_at' => $displayTimestamp,
        'respondent' => ['name' => $name, 'email' => $email],
        'answers' => [
            'favorite_sport'  => $favoriteSport,
            'watch_frequency' => $watchFrequency,
            'f1_driver'       => $driverValue,
            'comment'         => $commentValue
        ]
    ];
    file_put_contents($filename, json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return [
        'success'      => true,
        'submitted_at' => $displayTimestamp,
        'name'         => htmlspecialchars($name, ENT_QUOTES, 'UTF-8')
    ];
}

function handleSurveyRequest(): ?array
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        return saveSurveyResponse($_POST);
    }
    return null;
}