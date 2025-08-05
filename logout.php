<?php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir configuración
require_once 'includes/config.php';

// Destruir todos los datos de sesión
$_SESSION = array();

// Borrar la cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"], 
        $params["secure"], 
        $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Redireccionar con JavaScript como respaldo
header("Location: login.php");
exit();

// Respaldo en caso de que header falle
echo '<script>window.location.href = "login.php";</script>';
echo '<noscript><meta http-equiv="refresh" content="0;url=login.php"></noscript>';
echo '<p>Si no eres redirigido automáticamente, <a href="login.php">haz clic aquí</a>.</p>';
exit();
?>