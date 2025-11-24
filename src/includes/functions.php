<?php

function load_json(string $path): array {
    if (!file_exists($path)) {
        return [];
    }

    $json = file_get_contents($path);
    $data = json_decode($json, true);

    return is_array($data) ? $data : [];
}

function save_json(string $path, array $data): bool {
    
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        return false;
    }

    return file_put_contents($path, $json) !== false;
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function old_field(string $name, array $source = []) {
    return $source[$name] ?? '';
}

function field_error(string $name, array $errors = []): string {
    return $errors[$name] ?? '';
}
?>