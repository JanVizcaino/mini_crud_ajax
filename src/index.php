<?php
session_start();

// Si ya hay un usuario en sesión, redirige según su rol
if (isset($_SESSION['usuario'])) {
    $rol = $_SESSION['usuario']['rol'] ?? '';
    if ($rol === 'admin') {
        header('Location: adminpannel.php');
        exit;
    } else {
        header('Location: sociograma.php');
        exit;
    }
}

// Si no hay usuario logueado → redirige al login
header('Location: login.php');
exit;
?>
