<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/funciones.php';

protegerRuta();

$usuario = usuarioActual();
$tituloPagina = "Inicio";

// Obtener estadísticas según el rol
if ($usuario['id_rol'] == 1) { // Admin
    $stmt = $conn->prepare("SELECT COUNT(*) as total_usuarios FROM usuarios");
    $stmt->execute();
    $total_usuarios = $stmt->fetch(PDO::FETCH_ASSOC)['total_usuarios'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total_clientes FROM clientes");
    $stmt->execute();
    $total_clientes = $stmt->fetch(PDO::FETCH_ASSOC)['total_clientes'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total_productos FROM productos");
    $stmt->execute();
    $total_productos = $stmt->fetch(PDO::FETCH_ASSOC)['total_productos'];
    
    $stmt = $conn->prepare("SELECT SUM(total) as ventas_hoy FROM ventas WHERE DATE(fecha_venta) = CURDATE()");
    $stmt->execute();
    $ventas_hoy = $stmt->fetch(PDO::FETCH_ASSOC)['ventas_hoy'] ?? 0;
} else { // Empleado
    $stmt = $conn->prepare("SELECT COUNT(*) as pedidos_hoy FROM pedidos WHERE id_empleado = ? AND DATE(fecha_pedido) = CURDATE()");
    $stmt->execute([$usuario['id_usuario']]);
    $pedidos_hoy = $stmt->fetch(PDO::FETCH_ASSOC)['pedidos_hoy'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) as ventas_hoy FROM ventas WHERE id_empleado = ? AND DATE(fecha_venta) = CURDATE()");
    $stmt->execute([$usuario['id_usuario']]);
    $ventas_hoy = $stmt->fetch(PDO::FETCH_ASSOC)['ventas_hoy'];
    
    $stmt = $conn->prepare("SELECT SUM(total) as total_ventas_hoy FROM ventas WHERE id_empleado = ? AND DATE(fecha_venta) = CURDATE()");
    $stmt->execute([$usuario['id_usuario']]);
    $total_ventas_hoy = $stmt->fetch(PDO::FETCH_ASSOC)['total_ventas_hoy'] ?? 0;
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">Exportar</button>
            </div>
        </div>
    </div>

    <?php if ($usuario['id_rol'] == 1): ?>
        <!-- Estadísticas para Admin -->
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
        
        <!-- Últimas ventas -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Últimas Ventas</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Empleado</th>
                                <th>Cliente</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("SELECT v.id_venta, v.fecha_venta, u.nombre as empleado, c.nombre as cliente, v.total 
                                                   FROM ventas v 
                                                   JOIN usuarios u ON v.id_empleado = u.id_usuario 
                                                   LEFT JOIN clientes c ON v.id_cliente = c.id_cliente 
                                                   ORDER BY v.fecha_venta DESC LIMIT 5");
                            $stmt->execute();
                            $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($ventas as $venta): ?>
                                <tr>
                                    <td><?= $venta['id_venta'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></td>
                                    <td><?= $venta['empleado'] ?></td>
                                    <td><?= $venta['cliente'] ?? 'Sin cliente' ?></td>
                                    <td>$<?= number_format($venta['total'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Estadísticas para Empleado -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Pedidos Hoy</h5>
                        <p class="card-text h2"><?= $pedidos_hoy ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Ventas Hoy</h5>
                        <p class="card-text h2"><?= $ventas_hoy ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Ventas</h5>
                        <p class="card-text h2">$<?= number_format($total_ventas_hoy, 2) ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Productos asignados -->
        <div class="card mb-4">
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
                                <th>Fecha Asignación</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("SELECT a.cantidad_asignada, a.fecha_asignacion, a.estado, p.nombre_producto 
                                                   FROM asignaciones a 
                                                   JOIN productos p ON a.id_producto = p.id_producto 
                                                   WHERE a.id_empleado = ? AND a.estado != 'devuelto'");
                            $stmt->execute([$usuario['id_usuario']]);
                            $asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($asignaciones as $asignacion): ?>
                                <tr>
                                    <td><?= $asignacion['nombre_producto'] ?></td>
                                    <td><?= $asignacion['cantidad_asignada'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($asignacion['fecha_asignacion'])) ?></td>
                                    <td><?= ucfirst($asignacion['estado']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>