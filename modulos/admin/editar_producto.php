<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Editar Producto";

// Obtener el ID del producto a editar
$id_producto = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_producto <= 0) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Producto no válido'];
    redirect('productos.php');
}

// Obtener información del producto
$stmt = $conn->prepare("SELECT * FROM productos WHERE id_producto = ?");
$stmt->execute([$id_producto]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Producto no encontrado'];
    redirect('productos.php');
}

// Obtener categorías para el select
$categorias = obtenerCategorias();

// Procesar el formulario de edición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $descripcion = sanitizar($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $id_categoria = (int)$_POST['id_categoria'];
    $stock = (int)$_POST['stock'];
    $fecha_elaboracion = sanitizar($_POST['fecha_elaboracion']);
    $fecha_vencimiento = sanitizar($_POST['fecha_vencimiento']);
    $estado = isset($_POST['estado']) ? 1 : 0;
    
    // Manejo de la imagen
    $imagen = $producto['imagen']; // Mantener la imagen actual por defecto
    
    if ($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        // Eliminar imagen anterior si existe
        if ($imagen && file_exists("../../assets/img/productos/$imagen")) {
            unlink("../../assets/img/productos/$imagen");
        }
        
        // Subir nueva imagen
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_imagen = 'prod_' . time() . '.' . strtolower($extension);
        $ruta_temporal = $_FILES['imagen']['tmp_name'];
        $ruta_destino = "../../assets/img/productos/$nombre_imagen";
        
        // Validar tipo de imagen
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($extension), $extensiones_permitidas)) {
            if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
                $imagen = $nombre_imagen;
            } else {
                $_SESSION['mensaje'] = ['tipo' => 'warning', 'texto' => 'Error al subir la imagen, se mantendrá la anterior'];
            }
        } else {
            $_SESSION['mensaje'] = ['tipo' => 'warning', 'texto' => 'Formato de imagen no válido, se mantendrá la anterior'];
        }
    }
    
    try {
        $stmt = $conn->prepare("UPDATE productos SET 
                              nombre_producto = ?, 
                              descripcion = ?, 
                              precio = ?, 
                              id_categoria = ?, 
                              imagen = ?, 
                              stock = ?, 
                              fecha_elaboracion = ?, 
                              fecha_vencimiento = ?, 
                              estado = ?
                              WHERE id_producto = ?");
        
        $stmt->execute([
            $nombre,
            $descripcion,
            $precio,
            $id_categoria,
            $imagen,
            $stock,
            $fecha_elaboracion,
            $fecha_vencimiento,
            $estado,
            $id_producto
        ]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Producto actualizado correctamente'];
        redirect('productos.php');
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al actualizar el producto: ' . $e->getMessage()];
        redirect("editar_producto.php?id=$id_producto");
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Producto</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="productos.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?>">
            <?= $_SESSION['mensaje']['texto'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del Producto</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($producto['nombre_producto']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="precio" class="form-label">Precio</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" value="<?= $producto['precio'] ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?= $producto['stock'] ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_categoria" class="form-label">Categoría</label>
                                <select class="form-select" id="id_categoria" name="id_categoria" required>
                                    <option value="">Seleccione una categoría</option>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?= $categoria['id_categoria'] ?>" <?= $categoria['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($categoria['nombre_categoria']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="estado" name="estado" <?= $producto['estado'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="estado">Activo</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha_elaboracion" class="form-label">Fecha de Elaboración</label>
                                <input type="date" class="form-control" id="fecha_elaboracion" name="fecha_elaboracion" value="<?= $producto['fecha_elaboracion'] ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento</label>
                                <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento" value="<?= $producto['fecha_vencimiento'] ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen del Producto</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                            <div class="form-text">Formatos permitidos: JPG, PNG, GIF. Máx. 2MB</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Imagen Actual</h5>
                </div>
                <div class="card-body text-center">
                    <?php if ($producto['imagen'] && file_exists("../../assets/img/productos/" . $producto['imagen'])): ?>
                        <img src="../../assets/img/productos/<?= $producto['imagen'] ?>" alt="<?= htmlspecialchars($producto['nombre_producto']) ?>" class="img-fluid rounded" style="max-height: 200px;">
                        <div class="mt-2">
                            <a href="eliminar_imagen.php?id=<?= $producto['id_producto'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar esta imagen?')">
                                <i class="bi bi-trash"></i> Eliminar Imagen
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-muted py-4">
                            <i class="bi bi-image" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay imagen disponible</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Información Adicional</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Fecha de Registro
                            <span><?= date('d/m/Y', strtotime($producto['fecha_registro'] ?? 'now')) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Última Actualización
                            <span><?= date('d/m/Y H:i') ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>