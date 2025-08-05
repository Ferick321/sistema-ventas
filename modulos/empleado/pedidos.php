<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$usuario = usuarioActual();
$tituloPagina = "Gestión de Pedidos";

// Obtener lista de pedidos del empleado
$stmt = $conn->prepare("SELECT p.*, c.nombre as cliente 
                       FROM pedidos p 
                       JOIN clientes c ON p.id_cliente = c.id_cliente 
                       WHERE p.id_empleado = ? 
                       ORDER BY p.fecha_entrega ASC");
$stmt->execute([$usuario['id_usuario']]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Pedidos</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="nuevo_pedido.php" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Pedido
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
                    <th>Cliente</th>
                    <th>Fecha Pedido</th>
                    <th>Fecha Entrega</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr class="<?= $pedido['estado'] == 'pendiente' && strtotime($pedido['fecha_entrega']) < strtotime('today') ? 'table-danger' : '' ?>">
                        <td><?= $pedido['id_pedido'] ?></td>
                        <td><?= $pedido['cliente'] ?></td>
                        <td><?= date('d/m/Y', strtotime($pedido['fecha_pedido'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($pedido['fecha_entrega'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $pedido['estado'] == 'completado' ? 'success' : 'warning' ?>">
                                <?= ucfirst($pedido['estado']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="detalle_pedido.php?id=<?= $pedido['id_pedido'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($pedido['estado'] == 'pendiente'): ?>
                                <a href="completar_pedido.php?id=<?= $pedido['id_pedido'] ?>" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-check-circle"></i>
                                </a>
                                <a href="<?= generarEnlaceWhatsApp($pedido['telefono'], 'Hola ' . $pedido['cliente'] . ', recordándole que su pedido #' . $pedido['id_pedido'] . ' está programado para entrega el ' . date('d/m/Y', strtotime($pedido['fecha_entrega'])) . '. ¿Podemos confirmar la entrega?') ?>" 
                                   class="btn btn-sm btn-outline-success" target="_blank">
                                    <i class="bi bi-whatsapp"></i>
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