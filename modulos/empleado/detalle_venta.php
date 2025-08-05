<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$usuario = usuarioActual();
$tituloPagina = "Detalle de Venta";

// Obtener ID de la venta
if (!isset($_GET['id'])) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'No se especificó la venta a visualizar'];
    redirect('ventas.php');
}

$id_venta = (int)$_GET['id'];

// Verificar que la venta pertenece al empleado
$stmt = $conn->prepare("SELECT v.*, c.nombre as cliente, c.telefono 
                       FROM ventas v 
                       LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
                       WHERE v.id_venta = ? AND v.id_empleado = ?");
$stmt->execute([$id_venta, $usuario['id_usuario']]);
$venta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Venta no encontrada o no tienes permiso para verla'];
    redirect('ventas.php');
}

// Obtener detalles de la venta
$stmt = $conn->prepare("SELECT dv.*, p.nombre_producto 
                       FROM detalle_venta dv 
                       JOIN productos p ON dv.id_producto = p.id_producto 
                       WHERE dv.id_venta = ?");
$stmt->execute([$id_venta]);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detalle de Venta #<?= $venta['id_venta'] ?></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="ventas.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <?php if ($venta['cliente'] && $venta['telefono']): ?>
                    <a href="<?= generarEnlaceWhatsApp($venta['telefono'], 'Hola ' . $venta['cliente'] . ', gracias por su compra #' . $venta['id_venta'] . ' por un total de $' . number_format($venta['total'], 2) . '. ¿Cómo podemos ayudarle?') ?>" 
                       class="btn btn-sm btn-outline-success" target="_blank">
                        <i class="bi bi-whatsapp"></i> Contactar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Información de la Venta</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Fecha:</strong>
                            <span><?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Cliente:</strong>
                            <span><?= $venta['cliente'] ?? 'Sin cliente registrado' ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Estado:</strong>
                            <span class="badge bg-<?= $venta['estado'] == 'completada' ? 'success' : 'warning' ?>">
                                <?= ucfirst($venta['estado']) ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Total:</strong>
                            <span class="h5">$<?= number_format($venta['total'], 2) ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if ($venta['estado'] == 'pendiente'): ?>
                            <a href="completar_venta.php?id=<?= $venta['id_venta'] ?>" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Marcar como Completada
                            </a>
                        <?php endif; ?>
                        <a href="devolucion.php?id_venta=<?= $venta['id_venta'] ?>" class="btn btn-warning">
                            <i class="bi bi-arrow-counterclockwise"></i> Registrar Devolución
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Productos Vendidos</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                            <tr>
                                <td><?= $detalle['nombre_producto'] ?></td>
                                <td><?= $detalle['cantidad'] ?></td>
                                <td>$<?= number_format($detalle['precio_unitario'], 2) ?></td>
                                <td>$<?= number_format($detalle['cantidad'] * $detalle['precio_unitario'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total:</th>
                            <th>$<?= number_format($venta['total'], 2) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>