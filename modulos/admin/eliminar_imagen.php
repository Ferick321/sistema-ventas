<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$id_producto = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_producto <= 0) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Producto no válido'];
    redirect('productos.php');
}

// Obtener información del producto
$stmt = $conn->prepare("SELECT imagen FROM productos WHERE id_producto = ?");
$stmt->execute([$id_producto]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Producto no encontrado'];
    redirect('productos.php');
}

// Eliminar la imagen si existe
if ($producto['imagen'] && file_exists("../../assets/img/productos/" . $producto['imagen'])) {
    unlink("../../assets/img/productos/" . $producto['imagen']);
    
    // Actualizar la base de datos
    $stmt = $conn->prepare("UPDATE productos SET imagen = NULL WHERE id_producto = ?");
    $stmt->execute([$id_producto]);
    
    $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Imagen eliminada correctamente'];
} else {
    $_SESSION['mensaje'] = ['tipo' => 'warning', 'texto' => 'No había imagen para eliminar'];
}

redirect("editar_producto.php?id=$id_producto");
?>