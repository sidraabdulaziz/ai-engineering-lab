<?php
declare(strict_types=1);
require __DIR__ . '/src/Evaluator.php';
if ($argc !== 3) {
    fwrite(STDERR, "Usage: php evaluate.php CASE.json RESPONSE.json\n");
    exit(2);
}
try {
    foreach ([$argv[1], $argv[2]] as $file) {
        if (!is_file($file) || !is_readable($file)) {
            throw new RuntimeException('Cannot read input file');
        }
    }
    $case = json_decode(file_get_contents($argv[1]), true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($case) || !is_string($case['ticket'] ?? null) || !is_string($case['expected']['category'] ?? null) || !is_string($case['expected']['priority'] ?? null)) {
        throw new RuntimeException('Invalid case schema');
    }
    $result = evaluateResponse($case, file_get_contents($argv[2]));
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
    exit($result['passed'] ? 0 : 1);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(2);
}
