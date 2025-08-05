<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Reportes Administrativos";

// Obtener estadísticas generales
$stmt = $conn->prepare("SELECT COUNT(*) as total_ventas, SUM(total) as monto_total FROM ventas WHERE DATE(fecha_venta) = CURDATE()");
$stmt->execute();
$ventas_hoy = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT COUNT(*) as total_pedidos FROM pedidos WHERE estado = 'pendiente'");
$stmt->execute();
$pedidos_pendientes = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT COUNT(*) as total_devoluciones FROM devoluciones WHERE DATE(fecha_devolucion) = CURDATE()");
$stmt->execute();
$devoluciones_hoy = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener ventas por empleado
$stmt = $conn->prepare("SELECT u.nombre, COUNT(v.id_venta) as cantidad, SUM(v.total) as total 
                       FROM ventas v 
                       JOIN usuarios u ON v.id_empleado = u.id_usuario 
                       WHERE DATE(v.fecha_venta) = CURDATE()
                       GROUP BY v.id_empleado");
$stmt->execute();
$ventas_empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Reportes Administrativos</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">Exportar Excel</button>
                <button type="button" class="btn btn-sm btn-outline-secondary">Exportar PDF</button>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ventas Hoy</h5>
                    <p class="card-text h2"><?= $ventas_hoy['total_ventas'] ?></p>
                    <p class="card-text">$<?= number_format($ventas_hoy['monto_total'] ?? 0, 2) ?></p>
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
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Devoluciones Hoy</h5>
                    <p class="card-text h2"><?= $devoluciones_hoy['total_devoluciones'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5>Ventas por Empleado - Hoy</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Empleado</th>
                            <th>Cantidad Ventas</th>
                            <th>Total Vendido</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas_empleados as $venta): ?>
                            <tr>
                                <td><?= $venta['nombre'] ?></td>
                                <td><?= $venta['cantidad'] ?></td>
                                <td>$<?= number_format($venta['total'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Filtrar Reportes</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio">
                </div>
                <div class="col-md-4">
                    <label for="fecha_fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
                </div>
                <div class="col-md-4">
                    <label for="id_empleado" class="form-label">Empleado</label>
                    <select class="form-select" id="id_empleado" name="id_empleado">
                        <option value="">Todos</option>
                        <?php
                        $stmt = $conn->prepare("SELECT id_usuario, nombre FROM usuarios WHERE id_rol = 2");
                        $stmt->execute();
                        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach ($empleados as $empleado): ?>
                            <option value="<?= $empleado['id_usuario'] ?>"><?= $empleado['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>