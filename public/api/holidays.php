<?php
// GET /api/holidays.php?country=BA&year=2027  ->  {"country":"Bosnia and Herzegovina","year":2027,...}
require __DIR__ . '/../../vendor/autoload.php';

use App\HolidayClient;
use App\Holidays;

header('Content-Type: application/json');

$code = $_GET['country'] ?? 'BA';
if (!is_string($code) || !isset(Holidays::COUNTRIES[$code])) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country. Use one of: ' . implode(', ', array_keys(Holidays::COUNTRIES))]);
    exit;
}

$year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000, 'max_range' => 2050]]);
if ($year === false) {
    http_response_code(400);
    echo json_encode(['error' => 'The year must be a number from 2000 to 2050.']);
    exit;
}

try {
    $raw = (new HolidayClient())->holidays($year, $code);
    echo json_encode(Holidays::summarize(Holidays::COUNTRIES[$code], $year, $raw));
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
