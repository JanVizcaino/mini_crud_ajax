<?php
session_start();

if (isset($_SESSION['usuario'])) {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if ($rol === 'admin') {
        header('Location: adminpannel.php');
    } else {
    }
} else {
    header('Location: login.php');
}

require_once __DIR__ . '/functions.php';

$old_field = $old_field ?? [];
$errores = $errores ?? [];

?>

<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sociograma</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-between p-4"></body>
<main class="w-full max-w-3xl bg-white shadow-lg rounded-xl p-6 space-y-6">
    <?php if (!empty($errores)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Por favor, corrige los siguientes errores:</strong>
        </div>
    <?php endif; ?>

    <form class="space-y-6 w-full" id="colab_form" action="process.php" method="post">
    </form>

    

</main>

<footer class="flex flex-col gap-12 mt-12">
    <a href="logout.php" class="text-gray-500 text-xl underline-1 hover:text-gray-700 transition">Cerrar sesión</a>
	<p>&copy; <?php echo date('Y'); ?> Sociograma</p>
</footer>

<script>
    window.OLD_FIELD = <?= json_encode($old_field, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    window.ERRORES = <?= json_encode($errores, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>

<script src="assets/js/form-builder.js"></script>
<script src="assets/js/validate.js"></script>



</body>
</html>