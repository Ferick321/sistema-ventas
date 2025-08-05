<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

if (!isset($_GET['id'])) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No se especificó la presentación a eliminar'];
    redirect('presentaciones.php');
}

$id_presentacion = (int)$_GET['id'];

// Verificar si la presentación está siendo usada en asignaciones
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM asignaciones WHERE id_presentacion = ?");
$stmt->execute([$id_presentacion]);
$uso = $stmt->fetch(PDO::FETCH_ASSOC);

if ($uso['total'] > 0) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No se puede eliminar esta presentación porque está asignada a empleados'];
    redirect('presentaciones.php');
}

// Eliminar la presentación
try {
    $stmt = $conn->prepare("DELETE FROM presentaciones_producto WHERE id_presentacion = ?");
    $stmt->execute([$id_presentacion]);
    
    $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Presentación eliminada correctamente'];
} catch (PDOException $e) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al eliminar la presentación: ' . $e->getMessage()];
}

redirect('presentaciones.php');
?>