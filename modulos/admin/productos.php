<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Gestión de Productos";

// Obtener lista de productos con categorías
$stmt = $conn->prepare("SELECT p.*, c.nombre_categoria FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.nombre_producto");
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Productos</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="crear_producto.php" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-circle"></i> Nuevo Producto
                </a>
                <a href="presentaciones.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-seam"></i> Presentaciones
                </a>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?>">
            <?= $_SESSION['mensaje']['texto'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Elaboración</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?= $producto['id_producto'] ?></td>
                        <td>
                            <?php if ($producto['imagen']): ?>
                                <img src="../../assets/img/productos/<?= $producto['imagen'] ?>" alt="<?= $producto['nombre_producto'] ?>" width="50">
                            <?php else: ?>
                                <i class="bi bi-image" style="font-size: 1.5rem;"></i>
                            <?php endif; ?>
                        </td>
                        <td><?= $producto['nombre_producto'] ?></td>
                        <td><?= $producto['nombre_categoria'] ?></td>
                        <td>$<?= number_format($producto['precio'], 2) ?></td>
                        <td><?= $producto['stock'] ?></td>
                        <td><?= date('d/m/Y', strtotime($producto['fecha_elaboracion'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($producto['fecha_vencimiento'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $producto['estado'] ? 'success' : 'danger' ?>">
                                <?= $producto['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <a href="editar_producto.php?id=<?= $producto['id_producto'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="eliminar_producto.php?id=<?= $producto['id_producto'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>