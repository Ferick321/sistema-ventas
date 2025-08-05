<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Asignación de Productos";

// Obtener lista de asignaciones con detalles
$stmt = $conn->prepare("SELECT a.*, u.nombre as empleado, p.nombre_producto, pr.cantidad_por_unidad, um.nombre_unidad 
                       FROM asignaciones a 
                       JOIN usuarios u ON a.id_empleado = u.id_usuario 
                       JOIN productos p ON a.id_producto = p.id_producto 
                       JOIN presentaciones_producto pr ON a.id_presentacion = pr.id_presentacion
                       JOIN unidades_medida um ON pr.id_unidad = um.id_unidad
                       ORDER BY a.fecha_asignacion DESC");
$stmt->execute();
$asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Asignación de Productos</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="nueva_asignacion.php" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-plus-circle"></i> Nueva Asignación
            </a>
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
                    <th>Empleado</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Presentación</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asignaciones as $asignacion): ?>
                    <tr>
                        <td><?= $asignacion['id_asignacion'] ?></td>
                        <td><?= $asignacion['empleado'] ?></td>
                        <td><?= $asignacion['nombre_producto'] ?></td>
                        <td><?= $asignacion['cantidad_asignada'] ?></td>
                        <td><?= $asignacion['cantidad_por_unidad'] ?> <?= $asignacion['nombre_unidad'] ?></td>
                        <td><?= date('d/m/Y', strtotime($asignacion['fecha_asignacion'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $asignacion['estado'] == 'asignado' ? 'primary' : ($asignacion['estado'] == 'vendido' ? 'success' : 'secondary') ?>">
                                <?= ucfirst($asignacion['estado']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="editar_asignacion.php?id=<?= $asignacion['id_asignacion'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="eliminar_asignacion.php?id=<?= $asignacion['id_asignacion'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar esta asignación?')">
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