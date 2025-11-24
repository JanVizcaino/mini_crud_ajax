<?php
session_start();

// Limpiar la sesión
$_SESSION = [];          // Vacía todas las variables de sesión
session_destroy();       // Destruye la sesión en el servidor

// Redirigir al login
header('Location: login.php');
exit;
?>
