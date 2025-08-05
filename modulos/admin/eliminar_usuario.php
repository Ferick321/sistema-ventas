<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin puede eliminar usuarios

// Verificar que se haya proporcionado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'ID de usuario no válido'];
    redirect('usuarios.php');
}

$id_usuario = (int)$_GET['id'];

// Verificar que no sea el mismo usuario o el admin principal
if ($id_usuario == usuarioActual()['id_usuario']) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'No puedes eliminarte a ti mismo'];
    redirect('usuarios.php');
}

// Verificar que no sea el admin principal (id_usuario = 1)
if ($id_usuario == 1) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'No se puede eliminar el administrador principal'];
    redirect('usuarios.php');
}

try {
    // Iniciar transacción
    $conn->beginTransaction();
    
    // 1. Verificar si el usuario tiene asignaciones de productos
    $stmt = $conn->prepare("SELECT COUNT(*) FROM asignaciones WHERE id_empleado = ? AND estado = 'asignado'");
    $stmt->execute([$id_usuario]);
    $asignaciones_pendientes = $stmt->fetchColumn();
    
    if ($asignaciones_pendientes > 0) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'No se puede eliminar el usuario porque tiene productos asignados'];
        redirect('usuarios.php');
    }
    
    // 2. Verificar si el usuario tiene ventas registradas
    $stmt = $conn->prepare("SELECT COUNT(*) FROM ventas WHERE id_empleado = ?");
    $stmt->execute([$id_usuario]);
    $ventas_registradas = $stmt->fetchColumn();
    
    if ($ventas_registradas > 0) {
        // En lugar de eliminar, marcamos como inactivo
        $stmt = $conn->prepare("UPDATE usuarios SET estado = 0 WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario desactivado (tiene ventas registradas)'];
    } else {
        // 3. Eliminar el usuario (solo si no tiene ventas)
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario eliminado correctamente'];
    }
    
    $conn->commit();
} catch (PDOException $e) {
    $conn->rollBack();
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Error al eliminar el usuario: ' . $e->getMessage()];
}

redirect('usuarios.php');