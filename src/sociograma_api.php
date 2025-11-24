<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/includes/functions.php';

$archivo = __DIR__ . '/data/sociogram.json';

$items = load_json($archivo);

$response = [
    'count' => count($items),
    'items' => $items
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

exit;