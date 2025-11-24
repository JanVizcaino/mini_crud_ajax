<?php
require_once __DIR__ . '/includes/functions.php';

$old_field = $old_field ?? [];
$errores = $errores ?? [];

require_once __DIR__ . '/includes/header.php';

session_start();

if (isset($_SESSION['usuario'])) {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if ($rol === 'admin') {
        header('Location: adminpannel.php');
    } else {
    }
    exit;
} else {
    header('Location: login.php');
}
?>

<main class="w-full max-w-3xl bg-white shadow-lg rounded-xl p-6 space-y-6">
    <?php if (!empty($errores)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Por favor, corrige los siguientes errores:</strong>
        </div>
    <?php endif; ?>

    <form class="space-y-6" id="colab_form" action="process.php" method="post">
    </form>

    

</main>

<script>
    window.OLD_FIELD = <?= json_encode($old_field, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    window.ERRORES = <?= json_encode($errores, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>

<script src="assets/js/form-builder.js"></script>
<script src="assets/js/validate.js"></script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>