<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

function responder_json($ok, $mensaje = '', $usuario = null) {
    echo json_encode(['ok' => $ok, 'mensaje' => $mensaje, 'usuario' => $usuario], JSON_UNESCAPED_UNICODE);
    exit;
}

// Cargar usuarios
$rutaArchivoDatosJson = __DIR__ . '/data/data.json';
$listaUsuarios = json_decode(file_get_contents($rutaArchivoDatosJson), true);
if (!is_array($listaUsuarios)) $listaUsuarios = [];

// Recoger datos POST JSON
$cuerpoBruto = (string) file_get_contents('php://input');
$datos = $cuerpoBruto !== '' ? (json_decode($cuerpoBruto, true) ?? []) : [];

$email = mb_strtolower(trim($datos['email'] ?? ''));
$password = trim($datos['password'] ?? '');

// Validación
if ($email === '' || $password === '') {
    responder_json(false, 'Email y contraseña son obligatorios.');
}

// Buscar usuario
$usuarioEncontrado = null;
foreach ($listaUsuarios as $u) {
    if (($u['email'] ?? '') === $email) {
        $usuarioEncontrado = $u;
        break;
    }
}

if (!$usuarioEncontrado) {
    responder_json(false, 'Usuario no encontrado.');
}

// Verificar contraseña
if (!password_verify($password, $usuarioEncontrado['password'])) {
    responder_json(false, 'Contraseña incorrecta.');
}

// Login exitoso
$_SESSION['usuario'] = [
    'nombre' => $usuarioEncontrado['nombre'],
    'email'  => $usuarioEncontrado['email'],
    'rol'    => $usuarioEncontrado['rol'],
];

responder_json(true, 'Login correcto.', $_SESSION['usuario']);
