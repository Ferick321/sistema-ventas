<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Panel de Administración";

// Estadísticas para el panel de administración
$stmt = $conn->prepare("SELECT COUNT(*) as total_usuarios FROM usuarios");
$stmt->execute();
$total_usuarios = $stmt->fetch(PDO::FETCH_ASSOC)['total_usuarios'];

$stmt = $conn->prepare("SELECT COUNT(*) as total_productos FROM productos");
$stmt->execute();
$total_productos = $stmt->fetch(PDO::FETCH_ASSOC)['total_productos'];

$stmt = $conn->prepare("SELECT COUNT(*) as total_clientes FROM clientes");
$stmt->execute();
$total_clientes = $stmt->fetch(PDO::FETCH_ASSOC)['total_clientes'];

$stmt = $conn->prepare("SELECT SUM(total) as ventas_hoy FROM ventas WHERE DATE(fecha_venta) = CURDATE()");
$stmt->execute();
$ventas_hoy = $stmt->fetch(PDO::FETCH_ASSOC)['ventas_hoy'] ?? 0;

// Últimas asignaciones
$stmt = $conn->prepare("SELECT a.*, u.nombre as empleado, p.nombre_producto 
                       FROM asignaciones a 
                       JOIN usuarios u ON a.id_empleado = u.id_usuario 
                       JOIN productos p ON a.id_producto = p.id_producto 
                       ORDER BY a.fecha_asignacion DESC LIMIT 5");
$stmt->execute();
$ultimas_asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Panel de Administración</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">Exportar</button>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Usuarios</h5>
                    <p class="card-text h2"><?= $total_usuarios ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Clientes</h5>
                    <p class="card-text h2"><?= $total_clientes ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Productos</h5>
                    <p class="card-text h2"><?= $total_productos ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ventas Hoy</h5>
                    <p class="card-text h2">$<?= number_format($ventas_hoy, 2) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Últimas Asignaciones</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimas_asignaciones as $asignacion): ?>
                                    <tr>
                                        <td><?= $asignacion['empleado'] ?></td>
                                        <td><?= $asignacion['nombre_producto'] ?></td>
                                        <td><?= $asignacion['cantidad_asignada'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($asignacion['fecha_asignacion'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="usuarios.php" class="btn btn-outline-primary btn-block text-start">
                            <i class="bi bi-people me-2"></i> Gestionar Usuarios
                        </a>
                        <a href="productos.php" class="btn btn-outline-success btn-block text-start">
                            <i class="bi bi-box-seam me-2"></i> Gestionar Productos
                        </a>
                        <a href="asignaciones.php" class="btn btn-outline-info btn-block text-start">
                            <i class="bi bi-clipboard-check me-2"></i> Asignar Productos
                        </a>
                        <a href="reportes.php" class="btn btn-outline-warning btn-block text-start">
                            <i class="bi bi-graph-up me-2"></i> Ver Reportes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>