<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('categorias.php');
}

$id_categoria = $_GET['id'];

// Verificar si la categoría tiene productos asociados
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM productos WHERE id_categoria = ?");
$stmt->execute([$id_categoria]);
$total_productos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($total_productos > 0) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No se puede eliminar la categoría porque tiene productos asociados'];
    redirect('categorias.php');
}

// Eliminar la categoría
try {
    $stmt = $conn->prepare("DELETE FROM categorias WHERE id_categoria = ?");
    $stmt->execute([$id_categoria]);
    
    $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Categoría eliminada correctamente'];
} catch (PDOException $e) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al eliminar la categoría: ' . $e->getMessage()];
}

redirect('categorias.php');
?>