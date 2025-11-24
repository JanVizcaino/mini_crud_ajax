<?php
session_start();

if (isset($_SESSION['usuario'])) {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if ($rol === 'admin') {
        header('Location: adminpannel.php');
    } else {
        header('Location: sociograma.php');
    }
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <script src="assets/js/login.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <form id="formLogin" autocomplete="on" class="bg-white w-full max-w-sm p-6 rounded-xl shadow-lg border border-gray-200 flex flex-col gap-4">

        <h2 class="text-2xl font-semibold text-center text-gray-800 mb-4">Iniciar sesión</h2>

        <div class="flex flex-col">
            <label for="login-email" class="mb-1 font-medium text-gray-700">Email</label>
            <input id="login-email" name="email" type="email" required placeholder="ejemplo@correo.com"
                   class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex flex-col">
            <label for="login-password" class="mb-1 font-medium text-gray-700">Contraseña</label>
            <input id="login-password" name="password" type="password" required placeholder="********"
                   class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex flex-col items-center mt-4 gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition w-full">
                Iniciar sesión
            </button>
            <span id="login-msg" class="text-sm text-red-600 text-center"></span>
        </div>

    </form>
</body>
</html>
