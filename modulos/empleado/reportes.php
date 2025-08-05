<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$usuario = usuarioActual();
$tituloPagina = "Mis Reportes";

// Obtener reportes del empleado
$stmt = $conn->prepare("SELECT * FROM reportes_diarios WHERE id_empleado = ? ORDER BY fecha_reporte DESC");
$stmt->execute([$usuario['id_usuario']]);
$reportes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener estadísticas del empleado
$stmt = $conn->prepare("SELECT COUNT(*) as total_ventas, SUM(total) as monto_total FROM ventas WHERE id_empleado = ? AND MONTH(fecha_venta) = MONTH(CURDATE())");
$stmt->execute([$usuario['id_usuario']]);
$ventas_mes = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT COUNT(*) as total_pedidos FROM pedidos WHERE id_empleado = ? AND estado = 'pendiente'");
$stmt->execute([$usuario['id_usuario']]);
$pedidos_pendientes = $stmt->fetch(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mis Reportes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">Exportar</button>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ventas del Mes</h5>
                    <p class="card-text h2"><?= $ventas_mes['total_ventas'] ?></p>
                    <p class="card-text">$<?= number_format($ventas_mes['monto_total'] ?? 0, 2) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pedidos Pendientes</h5>
                    <p class="card-text h2"><?= $pedidos_pendientes['total_pedidos'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Reportes Generados</h5>
                    <p class="card-text h2"><?= count($reportes) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Historial de Reportes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Ventas</th>
                            <th>Productos Vendidos</th>
                            <th>Devoluciones</th>
                            <th>Averías</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportes as $reporte): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($reporte['fecha_reporte'])) ?></td>
                                <td>$<?= number_format($reporte['ventas_totales'], 2) ?></td>
                                <td><?= $reporte['productos_vendidos'] ?></td>
                                <td><?= $reporte['devoluciones'] ?></td>
                                <td><?= $reporte['averias'] ?></td>
                                <td>
                                    <a href="ver_reporte.php?id=<?= $reporte['id_reporte'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($reportes)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No hay reportes generados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>