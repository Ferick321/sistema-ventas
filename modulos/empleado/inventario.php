<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$usuario = usuarioActual();
$tituloPagina = "Mi Inventario";

// Obtener productos asignados al empleado
$stmt = $conn->prepare("SELECT a.*, p.nombre_producto, pr.cantidad_por_unidad, um.nombre_unidad, pr.es_caja, pr.cantidad_por_empaque
                       FROM asignaciones a 
                       JOIN productos p ON a.id_producto = p.id_producto 
                       JOIN presentaciones_producto pr ON a.id_presentacion = pr.id_presentacion
                       JOIN unidades_medida um ON pr.id_unidad = um.id_unidad
                       WHERE a.id_empleado = ? AND a.estado = 'asignado'
                       ORDER BY p.nombre_producto");
$stmt->execute([$usuario['id_usuario']]);
$inventario = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener productos vendidos hoy
$stmt = $conn->prepare("SELECT p.nombre_producto, SUM(dv.cantidad) as cantidad, dv.precio_unitario
                       FROM detalle_venta dv
                       JOIN ventas v ON dv.id_venta = v.id_venta
                       JOIN productos p ON dv.id_producto = p.id_producto
                       WHERE v.id_empleado = ? AND DATE(v.fecha_venta) = CURDATE()
                       GROUP BY dv.id_producto");
$stmt->execute([$usuario['id_usuario']]);
$ventas_hoy = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mi Inventario</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reporteModal">
                <i class="bi bi-file-earmark-text"></i> Generar Reporte
            </button>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Productos Asignados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Presentación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inventario as $item): ?>
                                    <tr>
                                        <td><?= $item['nombre_producto'] ?></td>
                                        <td><?= $item['cantidad_asignada'] ?></td>
                                        <td>
                                            <?= $item['cantidad_por_unidad'] ?> <?= $item['nombre_unidad'] ?>
                                            <?php if ($item['es_caja']): ?>
                                                (Caja de <?= $item['cantidad_por_empaque'] ?> empaques)
                                            <?php endif; ?>
                                        </td>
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
                    <h5>Ventas de Hoy</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ventas_hoy as $venta): ?>
                                    <tr>
                                        <td><?= $venta['nombre_producto'] ?></td>
                                        <td><?= $venta['cantidad'] ?></td>
                                        <td>$<?= number_format($venta['cantidad'] * $venta['precio_unitario'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($ventas_hoy)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center">No hay ventas registradas hoy</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para reporte -->
    <div class="modal fade" id="reporteModal" tabindex="-1" aria-labelledby="reporteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reporteModalLabel">Generar Reporte Diario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="generar_reporte.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="devoluciones" class="form-label">Devoluciones</label>
                            <input type="number" class="form-control" id="devoluciones" name="devoluciones" min="0" value="0">
                        </div>
                        <div class="mb-3">
                            <label for="averias" class="form-label">Averías</label>
                            <input type="number" class="form-control" id="averias" name="averias" min="0" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Generar Reporte</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>