<?php
require_once 'config.php';

// Verificar si el usuario está logueado
function estaLogueado() {
    return isset($_SESSION['usuario']);
}

// Verificar rol del usuario
function tieneRol($rol) {
    if (!estaLogueado()) return false;
    return $_SESSION['usuario']['id_rol'] == $rol || $_SESSION['usuario']['id_rol'] == 1; // El admin tiene acceso a todo
}

// Proteger ruta por rol
function protegerRuta($rolesPermitidos = []) {
    if (!estaLogueado()) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Debes iniciar sesión para acceder a esta página'];
        redirect('login.php');
    }
    
    if (!empty($rolesPermitidos) && !in_array($_SESSION['usuario']['id_rol'], $rolesPermitidos) && $_SESSION['usuario']['id_rol'] != 1) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'No tienes permiso para acceder a esta sección'];
        redirect('index.php');
    }
}

// Obtener información del usuario actual
function usuarioActual() {
    return estaLogueado() ? $_SESSION['usuario'] : null;
}
?>