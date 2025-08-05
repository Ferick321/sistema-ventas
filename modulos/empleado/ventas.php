<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$usuario = usuarioActual();
$tituloPagina = "Registro de Ventas";

// Obtener lista de ventas del empleado
$stmt = $conn->prepare("SELECT v.*, c.nombre as cliente 
                       FROM ventas v 
                       LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
                       WHERE v.id_empleado = ? 
                       ORDER BY v.fecha_venta DESC");
$stmt->execute([$usuario['id_usuario']]);
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registro de Ventas</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="nueva_venta.php" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-plus-circle"></i> Nueva Venta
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
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?= $venta['id_venta'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></td>
                        <td><?= $venta['cliente'] ?? 'Sin cliente' ?></td>
                        <td>$<?= number_format($venta['total'], 2) ?></td>
                        <td>
                            <span class="badge bg-<?= $venta['estado'] == 'completada' ? 'success' : 'warning' ?>">
                                <?= ucfirst($venta['estado']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="detalle_venta.php?id=<?= $venta['id_venta'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($venta['estado'] == 'pendiente'): ?>
                                <a href="completar_venta.php?id=<?= $venta['id_venta'] ?>" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-check-circle"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>