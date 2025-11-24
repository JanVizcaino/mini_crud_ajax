<?php
session_start();

// Si no hay usuario logueado → login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.html');
    exit;
}

// Redirección según rol
$rol = $_SESSION['usuario']['rol'] ?? '';
if ($rol === 'admin') {

} else {
    // Cualquier otro rol → redirigir a sociograma.php
    header('Location: sociograma.php');
    exit;
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Mini CRUD AJAX (fetch + JSON)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/assets/js/main.js" defer></script>
    <script src="/assets/js/admin.js" defer></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start p-6">

    <!-- Encabezado semántico -->
    <header class="w-full max-w-4xl mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Mini CRUD con fetch() (sin Base de Datos)</h1>
        <p class="text-gray-600">Esta pantalla usa JavaScript para hablar con la API PHP y actualizar la tabla sin recargar la página.</p>
    </header>

    <main class="w-full max-w-4xl flex flex-col gap-6" id="zona-principal" tabindex="-1">

        <!-- Listado de usuarios -->
        <section class="bg-white rounded-xl shadow-md border border-gray-200 p-6" aria-labelledby="titulo-listado">
            <h2 id="titulo-listado" class="text-2xl font-semibold text-gray-800 mb-4">Listado de usuarios</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 border-b border-gray-200 text-left text-gray-700 font-medium">#</th>
                            <th class="px-4 py-2 border-b border-gray-200 text-left text-gray-700 font-medium">Nombre</th>
                            <th class="px-4 py-2 border-b border-gray-200 text-left text-gray-700 font-medium">Email</th>
                            <th class="px-4 py-2 border-b border-gray-200 text-left text-gray-700 font-medium">Rol</th>
                            <th class="px-4 py-2 border-b border-gray-200 text-left text-gray-700 font-medium">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tbody" class="text-gray-700">
                        <tr id="fila-estado-vacio" hidden>
                            <td colspan="5" class="text-center py-4 italic text-gray-500">No hay usuarios registrados todavía.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <a href="createUser.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    Añadir usuario
                </a>
            </div>
        </section>
    </main>

    <!-- Enlace de retorno a la Parte 1 (opcional) -->
    <footer class="w-full max-w-4xl mt-8 text-center">
        <a href="logout.php" class="text-gray-500 hover:text-gray-700 transition">Cerrar sesión</a>
    </footer>

</body>
</html>
