<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

if (!isset($_GET['id'])) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No se especificó la presentación a editar'];
    redirect('presentaciones.php');
}

$id_presentacion = (int)$_GET['id'];

// Obtener datos de la presentación
$stmt = $conn->prepare("SELECT pp.*, p.nombre_producto, um.nombre_unidad 
                       FROM presentaciones_producto pp
                       JOIN productos p ON pp.id_producto = p.id_producto
                       JOIN unidades_medida um ON pp.id_unidad = um.id_unidad
                       WHERE pp.id_presentacion = ?");
$stmt->execute([$id_presentacion]);
$presentacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$presentacion) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Presentación no encontrada'];
    redirect('presentaciones.php');
}

// Obtener productos y unidades para formulario
$productos = obtenerProductos();
$unidades = $conn->query("SELECT * FROM unidades_medida ORDER BY nombre_unidad")->fetchAll(PDO::FETCH_ASSOC);

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar_presentacion'])) {
    $id_producto = (int)$_POST['id_producto'];
    $id_unidad = (int)$_POST['id_unidad'];
    $cantidad_por_unidad = (int)$_POST['cantidad_por_unidad'];
    $es_caja = isset($_POST['es_caja']) ? 1 : 0;
    $cantidad_por_empaque = $es_caja ? (int)$_POST['cantidad_por_empaque'] : null;

    try {
        $stmt = $conn->prepare("UPDATE presentaciones_producto 
                               SET id_producto = ?, id_unidad = ?, cantidad_por_unidad = ?, 
                                   es_caja = ?, cantidad_por_empaque = ?
                               WHERE id_presentacion = ?");
        $stmt->execute([$id_producto, $id_unidad, $cantidad_por_unidad, $es_caja, $cantidad_por_empaque, $id_presentacion]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Presentación actualizada correctamente'];
        redirect('presentaciones.php');
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al actualizar la presentación: ' . $e->getMessage()];
    }
}

$tituloPagina = "Editar Presentación";
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Presentación</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="presentaciones.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?>">
            <?= $_SESSION['mensaje']['texto'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <form method="POST">
                <div class="mb-3">
                    <label for="id_producto" class="form-label">Producto</label>
                    <select class="form-select" id="id_producto" name="id_producto" required>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?= $producto['id_producto'] ?>" <?= $producto['id_producto'] == $presentacion['id_producto'] ? 'selected' : '' ?>>
                                <?= $producto['nombre_producto'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="id_unidad" class="form-label">Unidad de Medida</label>
                    <select class="form-select" id="id_unidad" name="id_unidad" required>
                        <?php foreach ($unidades as $unidad): ?>
                            <option value="<?= $unidad['id_unidad'] ?>" <?= $unidad['id_unidad'] == $presentacion['id_unidad'] ? 'selected' : '' ?>>
                                <?= $unidad['nombre_unidad'] ?> (<?= $unidad['abreviacion'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="cantidad_por_unidad" class="form-label">Cantidad por Unidad</label>
                    <input type="number" class="form-control" id="cantidad_por_unidad" name="cantidad_por_unidad" 
                           value="<?= $presentacion['cantidad_por_unidad'] ?>" min="1" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="es_caja" name="es_caja" <?= $presentacion['es_caja'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="es_caja">Es una caja/empaque mayor</label>
                </div>
                <div class="mb-3" id="empaqueContainer" style="<?= $presentacion['es_caja'] ? '' : 'display: none;' ?>">
                    <label for="cantidad_por_empaque" class="form-label">Cantidad por empaque (unidades individuales)</label>
                    <input type="number" class="form-control" id="cantidad_por_empaque" name="cantidad_por_empaque" 
                           value="<?= $presentacion['cantidad_por_empaque'] ?>" min="1" <?= $presentacion['es_caja'] ? 'required' : '' ?>>
                </div>
                <button type="submit" name="editar_presentacion" class="btn btn-primary">Actualizar Presentación</button>
            </form>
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