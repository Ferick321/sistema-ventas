<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$tituloPagina = "Gestión de Clientes";

// Obtener lista de clientes
$stmt = $conn->prepare("SELECT * FROM clientes ORDER BY nombre");
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Clientes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="nuevo_cliente.php" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Cliente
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
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= $cliente['id_cliente'] ?></td>
                        <td><?= $cliente['nombre'] ?></td>
                        <td><?= $cliente['cedula'] ?></td>
                        <td><?= $cliente['telefono'] ?></td>
                        <td><?= $cliente['email'] ?? 'N/A' ?></td>
                        <td><?= date('d/m/Y', strtotime($cliente['fecha_registro'])) ?></td>
                        <td>
                            <a href="editar_cliente.php?id=<?= $cliente['id_cliente'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="eliminar_cliente.php?id=<?= $cliente['id_cliente'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar este cliente?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            <a href="<?= generarEnlaceWhatsApp($cliente['telefono'], 'Hola ' . $cliente['nombre'] . ', gracias por ser nuestro cliente.') ?>" 
                               class="btn btn-sm btn-outline-success" target="_blank">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>