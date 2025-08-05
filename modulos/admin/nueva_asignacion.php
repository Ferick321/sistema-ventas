<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Nueva Asignación";

// Obtener empleados (solo rol empleado)
$stmt = $conn->prepare("SELECT id_usuario, nombre FROM usuarios WHERE id_rol = 2 ORDER BY nombre");
$stmt->execute();
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener productos activos con sus presentaciones
$stmt = $conn->prepare("SELECT p.id_producto, p.nombre_producto, pr.id_presentacion, pr.cantidad_por_unidad, um.nombre_unidad, pr.es_caja, pr.cantidad_por_empaque
                       FROM productos p
                       JOIN presentaciones_producto pr ON p.id_producto = pr.id_producto
                       JOIN unidades_medida um ON pr.id_unidad = um.id_unidad
                       WHERE p.estado = 1
                       ORDER BY p.nombre_producto");
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_empleado = $_POST['id_empleado'];
    $id_producto = $_POST['id_producto'];
    $id_presentacion = $_POST['id_presentacion'];
    $cantidad = $_POST['cantidad'];
    
    try {
        $conn->beginTransaction();
        
        // Registrar la asignación
        $stmt = $conn->prepare("INSERT INTO asignaciones (id_empleado, id_producto, id_presentacion, cantidad_asignada) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_empleado, $id_producto, $id_presentacion, $cantidad]);
        
        // Actualizar el stock del producto (reducir)
        $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
        $stmt->execute([$cantidad, $id_producto]);
        
        $conn->commit();
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Asignación registrada correctamente'];
        redirect('asignaciones.php');
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al registrar la asignación: ' . $e->getMessage()];
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Nueva Asignación</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="asignaciones.php" class="btn btn-sm btn-outline-secondary">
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

    <div class="card">
        <div class="card-body">
            <form method="POST" class="needs-validation" novalidate>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="id_empleado" class="form-label">Empleado</label>
                        <select class="form-select" id="id_empleado" name="id_empleado" required>
                            <option value="">Seleccionar empleado...</option>
                            <?php foreach ($empleados as $empleado): ?>
                                <option value="<?= $empleado['id_usuario'] ?>"><?= $empleado['nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Por favor selecciona un empleado.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="id_producto" class="form-label">Producto</label>
                        <select class="form-select" id="id_producto" name="id_producto" required>
                            <option value="">Seleccionar producto...</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?= $producto['id_producto'] ?>" data-presentaciones='<?= json_encode($productos) ?>'>
                                    <?= $producto['nombre_producto'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Por favor selecciona un producto.
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="id_presentacion" class="form-label">Presentación</label>
                        <select class="form-select" id="id_presentacion" name="id_presentacion" required>
                            <option value="">Primero selecciona un producto</option>
                        </select>
                        <div class="invalid-feedback">
                            Por favor selecciona una presentación.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
                        <div class="invalid-feedback">
                            Por favor ingresa una cantidad válida.
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6>Detalles de la Presentación</h6>
                            </div>
                            <div class="card-body" id="detalles-presentacion">
                                <p class="text-muted">Selecciona un producto y presentación para ver los detalles</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Registrar Asignación</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar cambio de producto
    document.getElementById('id_producto').addEventListener('change', function() {
        const productoId = this.value;
        const presentacionSelect = document.getElementById('id_presentacion');
        const detallesDiv = document.getElementById('detalles-presentacion');
        
        // Limpiar opciones
        presentacionSelect.innerHTML = '<option value="">Seleccionar presentación...</option>';
        detallesDiv.innerHTML = '<p class="text-muted">Selecciona una presentación para ver los detalles</p>';
        
        if (!productoId) return;
        
        // Obtener las presentaciones del producto seleccionado
        const productos = <?= json_encode($productos) ?>;
        const presentaciones = productos.filter(p => p.id_producto == productoId);
        
        // Llenar el select de presentaciones
        presentaciones.forEach(presentacion => {
            const option = document.createElement('option');
            option.value = presentacion.id_presentacion;
            option.textContent = `${presentacion.cantidad_por_unidad} ${presentacion.nombre_unidad}`;
            if (presentacion.es_caja) {
                option.textContent += ` (Caja de ${presentacion.cantidad_por_empaque} empaques)`;
            }
            option.dataset.presentacion = JSON.stringify(presentacion);
            presentacionSelect.appendChild(option);
        });
    });
    
    // Manejar cambio de presentación
    document.getElementById('id_presentacion').addEventListener('change', function() {
        const presentacionData = this.options[this.selectedIndex]?.dataset.presentacion;
        const detallesDiv = document.getElementById('detalles-presentacion');
        
        if (!presentacionData) {
            detallesDiv.innerHTML = '<p class="text-muted">Selecciona una presentación para ver los detalles</p>';
            return;
        }
        
        const presentacion = JSON.parse(presentacionData);
        let detallesHTML = `
            <p><strong>Tipo:</strong> ${presentacion.es_caja ? 'Caja' : 'Unidad'}</p>
            <p><strong>Contenido:</strong> ${presentacion.cantidad_por_unidad} ${presentacion.nombre_unidad}</p>
        `;
        
        if (presentacion.es_caja) {
            detallesHTML += `<p><strong>Empaques por caja:</strong> ${presentacion.cantidad_por_empaque}</p>`;
        }
        
        detallesDiv.innerHTML = detallesHTML;
    });
    
    // Validación de formulario
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>