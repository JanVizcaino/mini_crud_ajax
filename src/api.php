<?php
declare(strict_types=1);

/**
 * API del Mini-CRUD
 * Acciones admitidas: list | create | delete
 * Persistencia: archivo JSON (data.json) en el mismo directorio.
 */

// 1) Todas las respuestas serán JSON UTF-8
header('Content-Type: application/json; charset=utf-8');

/**
 * Envía una respuesta de éxito con envoltura homogénea.
 */
function responder_json_exito(mixed $contenidoDatos = [], int $codigoHttp = 200): void {
    http_response_code($codigoHttp);
    echo json_encode(
        ['ok' => true, 'data' => $contenidoDatos],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

/**
 * Envía una respuesta de error con envoltura homogénea.
 */
function responder_json_error(string $mensajeError, int $codigoHttp = 400): void {
    http_response_code($codigoHttp);
    echo json_encode(
        ['ok' => false, 'error' => $mensajeError],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

/**
 * Comprueba si ya existe un usuario con el email dado (comparación exacta).
 */
function existeEmailDuplicado(array $usuarios, string $emailNormalizado): bool {
    foreach ($usuarios as $u) {
        if (isset($u['email']) && is_string($u['email']) && mb_strtolower($u['email']) === $emailNormalizado) {
            return true;
        }
    }
    return false;
}

// 2) Ruta al archivo de persistencia (misma carpeta)
$rutaArchivoDatosJson = __DIR__ . '/data/data.json';

// 2.1) Si no existe, lo creamos con un array JSON vacío ([])
if (!file_exists($rutaArchivoDatosJson)) {
    file_put_contents($rutaArchivoDatosJson, json_encode([]) . "\n");
}

// 2.2) Cargar su contenido como array asociativo de PHP
$listaUsuarios = json_decode((string) file_get_contents($rutaArchivoDatosJson), true);

// 2.3) Si por cualquier motivo no es un array, lo normalizamos a []
if (!is_array($listaUsuarios)) {
    $listaUsuarios = [];
}

// 3) Método HTTP y acción solicitada
$metodoHttpRecibido = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$accionSolicitada = $_GET['action'] ?? $_POST['action'] ?? 'list';

// 4) LISTAR usuarios: GET /api.php?action=list
if ($metodoHttpRecibido === 'GET' && $accionSolicitada === 'list') {
    responder_json_exito($listaUsuarios);
}

// 5) CREAR usuario: POST /api.php?action=create
if ($metodoHttpRecibido === 'POST' && $accionSolicitada === 'create') {
    $cuerpoBruto = (string) file_get_contents('php://input');
    $datosDecodificados = $cuerpoBruto !== '' ? (json_decode($cuerpoBruto, true) ?? []) : [];

    // Extraemos datos y normalizamos
    $nombreUsuarioNuevo = trim((string) ($datosDecodificados['nombre'] ?? $_POST['nombre'] ?? ''));
    $correoUsuarioNuevo = trim((string) ($datosDecodificados['email']  ?? $_POST['email']  ?? ''));
    $rolUsuarioNuevo = trim((string) ($datosDecodificados['rol'] ?? $_POST['rol'] ?? 'usuario'));
    $contrasenaUsuarioNueva = trim((string) ($datosDecodificados['password'] ?? $_POST['password'] ?? ''));

    $correoUsuarioNormalizado = mb_strtolower($correoUsuarioNuevo);

    // Validación mínima en servidor
    if ($nombreUsuarioNuevo === '' || $correoUsuarioNuevo === '') {
        responder_json_error('Los campos "nombre" y "email" son obligatorios.', 422);
    }
    if (!filter_var($correoUsuarioNuevo, FILTER_VALIDATE_EMAIL)) {
        responder_json_error('El campo "email" no tiene un formato válido.', 422);
    }

    // Límites razonables
    if (mb_strlen($nombreUsuarioNuevo) > 60) {
        responder_json_error('El campo "nombre" excede los 60 caracteres.', 422);
    }
    if (mb_strlen($correoUsuarioNuevo) > 120) {
        responder_json_error('El campo "email" excede los 120 caracteres.', 422);
    }

    // Evitar duplicados por email
    if (existeEmailDuplicado($listaUsuarios, $correoUsuarioNormalizado)) {
        responder_json_error('Ya existe un usuario con ese email.', 409);
    }

    if ($rolUsuarioNuevo === '' || $contrasenaUsuarioNueva === '') {
        responder_json_error('Los campos "rol" y "password" son obligatorios.', 422);
    }
    if (mb_strlen($rolUsuarioNuevo) > 30) {
        responder_json_error('El campo "rol" excede los 30 caracteres.', 422);
    }
    if (mb_strlen($contrasenaUsuarioNueva) > 255) {
        responder_json_error('El campo "password" es demasiado largo.', 422);
    }

    $contrasenaHasheada = password_hash($contrasenaUsuarioNueva, PASSWORD_DEFAULT);

    // Agregamos y persistimos
    $listaUsuarios[] = [
        'id'       => bin2hex(random_bytes(8)),
        'nombre'   => $nombreUsuarioNuevo,
        'email'    => $correoUsuarioNormalizado,
        'rol'      => $rolUsuarioNuevo,
        'password' => $contrasenaHasheada,
    ];


    file_put_contents(
        $rutaArchivoDatosJson,
        json_encode($listaUsuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n"
    );

    responder_json_exito($listaUsuarios, 201);
}

if ($metodoHttpRecibido === 'PUT' && $accionSolicitada === 'edit') {
    $cuerpoBruto = (string) file_get_contents('php://input');
    $datosDecodificados = json_decode($cuerpoBruto, true) ?? [];

    $id = $datosDecodificados['id'] ?? null;
    if ($id === null) {
        responder_json_error('Falta el ID del usuario.', 422);
    }

    $nombre = trim((string) ($datosDecodificados['nombre'] ?? ''));
    $email  = trim((string) ($datosDecodificados['email'] ?? ''));
    $rol    = trim((string) ($datosDecodificados['rol'] ?? ''));

    if ($nombre === '' || $email === '' || $rol === '') {
        responder_json_error('Todos los campos son obligatorios.', 422);
    }

    $encontrado = false;
    foreach ($listaUsuarios as &$u) {
        if ($u['id'] === $id) {
            $u['nombre'] = $nombre;
            $u['email']  = mb_strtolower($email);
            $u['rol']    = $rol;
            $encontrado = true;
            break;
        }
    }

    if (!$encontrado) {
        responder_json_error('No existe el usuario con ese ID.', 404);
    }

    file_put_contents(
        $rutaArchivoDatosJson,
        json_encode($listaUsuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n"
    );

    responder_json_exito($listaUsuarios);
}

// 6) ELIMINAR usuario: POST /api.php?action=delete
if (($metodoHttpRecibido === 'POST' || $metodoHttpRecibido === 'DELETE') && $accionSolicitada === 'delete') {
    $indiceEnQuery = $_GET['index'] ?? null;

    if ($indiceEnQuery === null) {
        $cuerpoBruto = (string) file_get_contents('php://input');
        if ($cuerpoBruto !== '') {
            $datosDecodificados = json_decode($cuerpoBruto, true) ?? [];
            $indiceEnQuery = $datosDecodificados['index'] ?? null;
        } else {
            $indiceEnQuery = $_POST['index'] ?? null;
        }
    }

    if ($indiceEnQuery === null) {
        responder_json_error('Falta el parámetro "index" para eliminar.', 422);
    }

    $indiceUsuarioAEliminar = (int) $indiceEnQuery;

    if (!isset($listaUsuarios[$indiceUsuarioAEliminar])) {
        responder_json_error('El índice indicado no existe.', 404);
    }

    // Eliminamos y reindexamos
    unset($listaUsuarios[$indiceUsuarioAEliminar]);
    $listaUsuarios = array_values($listaUsuarios);

    // Guardamos el nuevo estado
    file_put_contents(
        $rutaArchivoDatosJson,
        json_encode($listaUsuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n"
    );

    responder_json_exito($listaUsuarios);
}

// 7) Si llegamos aquí, la acción solicitada no está soportada
responder_json_error('Acción no soportada. Use list | create | delete', 400);
