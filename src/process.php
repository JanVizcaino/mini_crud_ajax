<?php
session_start();

include __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    header('Location: index.php');
    exit;
}

if (isset($_SESSION['usuario'])) {
    $nombre = $_SESSION['usuario']['nombre'] ?? '';
    $email  = $_SESSION['usuario']['email'] ?? '';
} else {
    echo "No hay usuario logueado.";
}

$jsonPath = __DIR__ . '/data/form.json';
$questions = load_json($jsonPath);  
$errores = [];  // Array asociativo: $errores[$name] = "mensaje"
$datos = [];

$datos['user'] = $nombre;
$datos['email'] = $email;

foreach ($questions as $section) {
    foreach ($section['campos'] as $campo) {
        $name = $campo['name'];           
        $type = $campo['tipo'] ?? 'text'; 
        $required = !empty($campo['required']);
        $minlength = $campo['minlength'] ?? null;
        $maxlength = $campo['maxlength'] ?? null;

        // Para checkboxes, el name en HTML es "nombre[]", pero aquí usamos "nombre"
        $value = $_POST[$name] ?? null;

        // Validación: Required
        if ($required) {
            if ($type === 'checkbox') {
                if (empty($value)) {
                    $errores[$name] = "El campo '{$campo['label']}' es obligatorio.";
                    continue;
                }
            } else {
                if ($value === null || trim($value) === '') {
                    $errores[$name] = "El campo '{$campo['label']}' es obligatorio.";
                    continue;
                }
            }
        }

        // Si está vacío y no es required, skip resto de validaciones
        if (($value === null || trim($value) === '') && !$required) {
            continue;
        }

        // Validación: Email
        if ($type === 'email' && $value) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errores[$name] = "El campo '{$campo['label']}' no es un email válido.";
                continue;
            }
        }

        // Validación: Longitudes
        if (is_string($value)) {
            $value = trim($value);
            
            if ($minlength && mb_strlen($value) < (int)$minlength) {
                $errores[$name] = "El campo '{$campo['label']}' debe tener al menos {$minlength} caracteres.";
                continue;
            }
            if ($maxlength && mb_strlen($value) > (int)$maxlength) {
                $errores[$name] = "El campo '{$campo['label']}' debe tener como máximo {$maxlength} caracteres.";
                continue;
            }
        }

        // Guardar dato limpio
        if (is_array($value)) {
            $datos[$name] = $value;
        } else {
            $datos[$name] = trim($value);
        }
    }
}

// Si hay errores, rehidratar el formulario
if (!empty($errores)) {
    $old_field = $_POST;  // Guardamos lo que el usuario escribió
    
    // Incluimos el formulario con los datos
    include __DIR__ . '/index.php';
    exit;
}

// Si todo está bien, guardar
$datos['fecha'] = date('Y-m-d H:i:s');

$archivo = __DIR__ . '/data/sociogram.json';
$contenido = load_json($archivo);
$contenido[] = $datos;
save_json($archivo, $contenido); 

// Confirmación
$totalRespuestas = count($contenido);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-lg border border-gray-200 flex flex-col gap-4 text-center">

        <h1 class="text-2xl font-semibold text-green-600 flex items-center justify-center gap-2">
            ✅ Datos guardados correctamente
        </h1>

        <p class="text-gray-700">
            Gracias <strong class="font-semibold text-gray-900"><?= e($datos['nombre'] ?? 'usuario') ?></strong> por completar el sociograma.
        </p>

        <p class="text-gray-700">
            Total de respuestas recogidas:
            <strong class="font-semibold text-gray-900"><?= $totalRespuestas ?></strong>
        </p>

        <a href="index.php"
           class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
           Rellenar otro formulario
        </a>

        <a href="logout.php"
           class="inline-block bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
           Cerrar sesión
        </a>

    </div>

</body>
</html>
