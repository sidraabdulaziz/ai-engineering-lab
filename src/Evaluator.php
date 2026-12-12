<?php
declare(strict_types=1);

function evaluateResponse(array $case, string $raw): array
{
    $errors = [];
    try {
        $response = json_decode($raw, false, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return ['passed' => false, 'errors' => ['Malformed JSON']];
    }
    if (!$response instanceof stdClass) {
        return ['passed' => false, 'errors' => ['Expected a JSON object']];
    }
    $fields = get_object_vars($response);
    $required = ['category', 'priority', 'summary', 'evidence'];
    if (array_diff(array_keys($fields), $required) || array_diff($required, array_keys($fields))) {
        $errors[] = 'Unexpected or missing fields';
    }
    foreach ($required as $key) {
        if (!is_string($fields[$key] ?? null) || trim($fields[$key]) === '') {
            $errors[] = "$key must be a non-empty string";
        }
    }
    foreach (['category' => ['database', 'authentication', 'frontend', 'other'], 'priority' => ['critical', 'high', 'normal']] as $key => $allowed) {
        if (!in_array($fields[$key] ?? null, $allowed, true) || ($fields[$key] ?? null) !== $case['expected'][$key]) {
            $errors[] = "$key does not match the expected classification";
        }
    }
    $evidence = $fields['evidence'] ?? null;
    if (!is_string($evidence) || trim($evidence) === '' || !str_contains($case['ticket'], $evidence)) {
        $errors[] = 'Evidence must occur verbatim in the ticket';
    }
    return ['passed' => $errors === [], 'errors' => $errors];
}
