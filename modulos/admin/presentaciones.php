<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Gestión de Presentaciones de Productos";

// Obtener lista de presentaciones con detalles
$stmt = $conn->prepare("SELECT pp.*, p.nombre_producto, um.nombre_unidad, um.abreviacion 
                       FROM presentaciones_producto pp
                       JOIN productos p ON pp.id_producto = p.id_producto
                       JOIN unidades_medida um ON pp.id_unidad = um.id_unidad
                       ORDER BY p.nombre_producto, pp.cantidad_por_unidad");
$stmt->execute();
$presentaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener productos y unidades para formulario
$productos = obtenerProductos();
$unidades = $conn->query("SELECT * FROM unidades_medida ORDER BY nombre_unidad")->fetchAll(PDO::FETCH_ASSOC);

// Procesar formulario de creación
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear_presentacion'])) {
    $id_producto = (int)$_POST['id_producto'];
    $id_unidad = (int)$_POST['id_unidad'];
    $cantidad_por_unidad = (int)$_POST['cantidad_por_unidad'];
    $es_caja = isset($_POST['es_caja']) ? 1 : 0;
    $cantidad_por_empaque = $es_caja ? (int)$_POST['cantidad_por_empaque'] : null;

    try {
        $stmt = $conn->prepare("INSERT INTO presentaciones_producto 
                              (id_producto, id_unidad, cantidad_por_unidad, es_caja, cantidad_por_empaque) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_producto, $id_unidad, $cantidad_por_unidad, $es_caja, $cantidad_por_empaque]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Presentación creada correctamente'];
        redirect('presentaciones.php');
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al crear la presentación: ' . $e->getMessage()];
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Gestión de Presentaciones</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#nuevaPresentacionModal">
                <i class="bi bi-plus-circle"></i> Nueva Presentación
            </button>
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
                    <th>Producto</th>
                    <th>Presentación</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($presentaciones as $presentacion): ?>
                    <tr>
                        <td><?= $presentacion['id_presentacion'] ?></td>
                        <td><?= $presentacion['nombre_producto'] ?></td>
                        <td>
                            <?= $presentacion['cantidad_por_unidad'] ?> <?= $presentacion['abreviacion'] ?>
                            <?php if ($presentacion['es_caja'] && $presentacion['cantidad_por_empaque']): ?>
                                (Caja de <?= $presentacion['cantidad_por_empaque'] ?> empaques)
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= $presentacion['es_caja'] ? 'Caja' : 'Unidad' ?>
                        </td>
                        <td>
                            <a href="editar_presentacion.php?id=<?= $presentacion['id_presentacion'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="eliminar_presentacion.php?id=<?= $presentacion['id_presentacion'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar esta presentación?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal para nueva presentación -->
    <div class="modal fade" id="nuevaPresentacionModal" tabindex="-1" aria-labelledby="nuevaPresentacionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nuevaPresentacionModalLabel">Nueva Presentación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_producto" class="form-label">Producto</label>
                            <select class="form-select" id="id_producto" name="id_producto" required>
                                <option value="">Seleccionar producto</option>
                                <?php foreach ($productos as $producto): ?>
                                    <option value="<?= $producto['id_producto'] ?>"><?= $producto['nombre_producto'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="id_unidad" class="form-label">Unidad de Medida</label>
                            <select class="form-select" id="id_unidad" name="id_unidad" required>
                                <option value="">Seleccionar unidad</option>
                                <?php foreach ($unidades as $unidad): ?>
                                    <option value="<?= $unidad['id_unidad'] ?>"><?= $unidad['nombre_unidad'] ?> (<?= $unidad['abreviacion'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="cantidad_por_unidad" class="form-label">Cantidad por Unidad</label>
                            <input type="number" class="form-control" id="cantidad_por_unidad" name="cantidad_por_unidad" min="1" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="es_caja" name="es_caja">
                            <label class="form-check-label" for="es_caja">Es una caja/empaque mayor</label>
                        </div>
                        <div class="mb-3" id="empaqueContainer" style="display: none;">
                            <label for="cantidad_por_empaque" class="form-label">Cantidad por empaque (unidades individuales)</label>
                            <input type="number" class="form-control" id="cantidad_por_empaque" name="cantidad_por_empaque" min="1">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="crear_presentacion" class="btn btn-primary">Guardar Presentación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
// Mostrar/ocultar campo de empaque según checkbox
document.getElementById('es_caja').addEventListener('change', function() {
    const empaqueContainer = document.getElementById('empaqueContainer');
    if (this.checked) {
        empaqueContainer.style.display = 'block';
        document.getElementById('cantidad_por_empaque').required = true;
    } else {
        empaqueContainer.style.display = 'none';
        document.getElementById('cantidad_por_empaque').required = false;
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>