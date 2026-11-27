<?php
date_default_timezone_set('Europe/Kyiv');

define('SURVEY_DIR', __DIR__ . '/survey');

/**
 * Гарантує існування папки для збереження відповідей
 */
function ensureSurveyDir(): string {
    if (!is_dir(SURVEY_DIR)) {
        mkdir(SURVEY_DIR, 0777, true);
    }
    return SURVEY_DIR;
}

/**
 * Зберігає відповідь респондента в окремий JSON-файл з датою і часом у назві
 * Повертає масив ['time' => ..., 'filename' => ...]
 */
function saveSurveyResponse(string $name, string $email, string $q1, string $q2, string $q3, string $q4): array {
    $dir = ensureSurveyDir();
    $submitTime = date('d.m.Y H:i:s');
    $fileTimestamp = date('Y-m-d_H-i-s');

    $data = [
        'submitted_at' => $submitTime,
        'name' => $name,
        'email' => $email,
        'answers' => [
            'q1' => $q1,
            'q2' => $q2,
            'q3' => $q3,
            'q4' => $q4 !== '' ? $q4 : 'Без коментарів'
        ]
    ];

    $filename = "survey_{$fileTimestamp}_" . rand(100, 999) . ".json";
    $filePath = $dir . '/' . $filename;

    file_put_contents($filePath, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

    return [
        'time' => $submitTime,
        'filename' => $filename
    ];
}

/**
 * Зчитує всі збережені JSON-файли з папки survey
 */
function getAllSurveyResponses(): array {
    $dir = ensureSurveyDir();
    $files = glob($dir . '/*.json');
    if (!$files) {
        return [];
    }

    // Сортуємо від найновіших до найстаріших
    rsort($files);

    $responses = [];
    foreach ($files as $filePath) {
        $content = file_get_contents($filePath);
        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            $decoded['filename'] = basename($filePath);
            $responses[] = $decoded;
        }
    }

    return $responses;
}

/**
 * Видаляє конкретний JSON-файл відповіді (із захистом від виходу за межі папки)
 */
function deleteSurveyResponse(string $filename): bool {
    $safeName = basename($filename);
    if ($safeName !== $filename || substr($safeName, -5) !== '.json') {
        return false;
    }

    $filePath = ensureSurveyDir() . '/' . $safeName;
    if (file_exists($filePath) && is_file($filePath)) {
        return unlink($filePath);
    }

    return false;
}

/**
 * Експортує всі відповіді з JSON-файлів у CSV-файл для завантаження
 */
function exportSurveyToCsv(): void {
    $responses = getAllSurveyResponses();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="survey_responses_' . date('Y-m-d_H-i') . '.csv"');

    $output = fopen('php://output', 'w');
    // UTF-8 BOM для коректного відкриття кирилиці в Excel
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($output, [
        'Файл',
        'Дата і час',
        'Ім’я',
        'Email',
        'Напрямок',
        'Мова',
        'БД',
        'Коментар'
    ], ';');

    foreach ($responses as $item) {
        $ans = $item['answers'] ?? [];
        fputcsv($output, [
            $item['filename'] ?? '',
            $item['submitted_at'] ?? '',
            $item['name'] ?? '',
            $item['email'] ?? '',
            $ans['q1'] ?? '',
            $ans['q2'] ?? '',
            $ans['q3'] ?? '',
            $ans['q4'] ?? ''
        ], ';');
    }

    fclose($output);
    exit;
}