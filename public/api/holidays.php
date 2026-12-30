<?php

// GET api/holidays.php?country=BA&year=2027 -> JSON
require __DIR__ . '/../../vendor/autoload.php';

use App\Holiday;
use App\HolidayClient;

header('Content-Type: application/json; charset=utf-8');

$country = $_GET['country'] ?? 'BA';
$year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 2000, 'max_range' => 2050],
]);

if (!is_string($country) || !Holiday::isValidCountry($country) || $year === false) {
    http_response_code(400);
    echo json_encode(['message' => 'Nepoznata država ili godina.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $raw = (new HolidayClient())->fetch($year, $country);
    $result = ['country' => Holiday::COUNTRIES[$country], 'year' => $year] + Holiday::summarize($raw);
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
} catch (RuntimeException $e) {
    error_log($e->getMessage()); // details only in the server log
    http_response_code(502);
    echo json_encode(['message' => 'Podaci trenutno nisu dostupni. Pokušajte kasnije.'], JSON_UNESCAPED_UNICODE);
}
