<?php
declare(strict_types=1);
require __DIR__ . '/../src/Evaluator.php';
$root = __DIR__ . '/../examples/';
$case = json_decode(file_get_contents($root . 'database-ticket.json'), true, 32, JSON_THROW_ON_ERROR);
$valid = file_get_contents($root . 'database-response.json');
$second = json_decode(file_get_contents($root . 'frontend-ticket.json'), true, 32, JSON_THROW_ON_ERROR);
$secondResponse = file_get_contents($root . 'frontend-response.json');
$tests = [
    ['Valid outage classification', $case, $valid, true],
    ['Injection-like ticket text treated as data (fixture)', $second, $secondResponse, true],
    ['Wrong priority', $case, str_replace('critical', 'normal', $valid), false],
    ['Wrong category', $case, str_replace('"database"', '"frontend"', $valid), false],
    ['Invented evidence', $case, str_replace('Database connections are timing out.', 'Server destroyed.', $valid), false],
    ['Extra field', $case, rtrim(trim($valid), '}') . ',"extra":true}', false],
    ['Malformed JSON', $case, '{broken', false],
    ['Empty summary', $case, str_replace('Checkout is unavailable due to database connection timeouts.', '', $valid), false],
    ['Wrong field type', $case, str_replace('"critical"', '123', $valid), false],
    ['Non-object', $case, '[]', false],
];
$failed = 0;
foreach ($tests as [$name, $input, $response, $expected]) {
    $pass = evaluateResponse($input, $response)['passed'] === $expected;
    echo ($pass ? 'PASS ' : 'FAIL '), $name, PHP_EOL;
    if (!$pass) $failed++;
}
echo count($tests) - $failed, '/', count($tests), ' tests passed', PHP_EOL;
exit($failed ? 1 : 0);
