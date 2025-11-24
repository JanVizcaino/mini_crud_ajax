<?php
session_start();

if (isset($_SESSION['usuario'])) {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if ($rol === 'admin') {
    } else {
        header('Location: sociograma.php');
    }
    exit;
} else {
    header('Location: login.php');
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Crear Usuario</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="/assets/js/main.js" defer></script>
  <script src="/assets/js/create.js" defer></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-xl border border-gray-200">
    <h2 class="text-2xl font-semibold mb-4 text-center">Agregar nuevo usuario</h2>

    <!-- Zona de mensajes -->
    <div id="msg" role="status" aria-live="polite" aria-atomic="true" class="mb-4 text-sm text-red-600 text-center"></div>

    <form id="formCreate" class="flex flex-col gap-4" autocomplete="on" novalidate>
      <div class="flex flex-col">
        <label for="campo-nombre" class="mb-1 font-medium text-gray-700">Nombre</label>
        <input id="campo-nombre" name="nombre" type="text" required minlength="2" maxlength="60"
          placeholder="Ej.: Ana Pérez"
          class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex flex-col">
        <label for="campo-email" class="mb-1 font-medium text-gray-700">Email</label>
        <input id="campo-email" name="email" type="email" required maxlength="120"
          placeholder="ejemplo@correo.com"
          class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex flex-col">
        <label for="campo-rol" class="mb-1 font-medium text-gray-700">Rol</label>
        <select id="campo-rol" name="rol" required
          class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          <option value="usuario">Usuario</option>
          <option value="admin">Administrador</option>
        </select>
      </div>

      <div class="flex flex-col">
        <label for="campo-password" class="mb-1 font-medium text-gray-700">Contraseña</label>
        <input id="campo-password" name="password" type="password" required minlength="6" maxlength="255"
          placeholder="********"
          class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex justify-between items-center mt-4">
        <button id="boton-agregar-usuario" type="submit"
          class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
          Agregar usuario
        </button>
        <a href="adminpannel.php" class="text-gray-500 hover:text-gray-700">Cancelar</a>
      </div>
    </form>
  </div>

</body>

</html>