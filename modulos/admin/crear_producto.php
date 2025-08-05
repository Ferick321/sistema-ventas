<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Crear Producto";

// Obtener categorías para el select
$categorias = obtenerCategorias();
$unidades = obtenerUnidadesMedida();

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $descripcion = sanitizar($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $id_categoria = (int)$_POST['id_categoria'];
    $stock = (int)$_POST['stock'];
    $fecha_elaboracion = $_POST['fecha_elaboracion'];
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    
    // Procesar imagen
    $imagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombreArchivo = uniqid() . '_' . basename($_FILES['imagen']['name']);
        $rutaDestino = '../../assets/img/productos/' . $nombreArchivo;
        
        // Verificar tipo de archivo
        $extension = strtolower(pathinfo($rutaDestino, PATHINFO_EXTENSION));
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($extension, $extensionesPermitidas)) {
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                $imagen = $nombreArchivo;
            } else {
                $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al subir la imagen'];
            }
        } else {
            $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Formato de imagen no permitido'];
        }
    }
    
    // Validar fechas
    if ($fecha_vencimiento && strtotime($fecha_vencimiento) < strtotime($fecha_elaboracion)) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'La fecha de vencimiento debe ser posterior a la de elaboración'];
    } else {
        try {
            $conn->beginTransaction();
            
            // Insertar producto
            $stmt = $conn->prepare("INSERT INTO productos (id_categoria, nombre_producto, descripcion, precio, imagen, stock, fecha_elaboracion, fecha_vencimiento) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $id_categoria,
                $nombre,
                $descripcion,
                $precio,
                $imagen,
                $stock,
                $fecha_elaboracion,
                $fecha_vencimiento
            ]);
            $id_producto = $conn->lastInsertId();
            
            // Insertar presentación por defecto (unidad)
            $stmt = $conn->prepare("INSERT INTO presentaciones_producto (id_producto, id_unidad, cantidad_por_unidad, es_caja, cantidad_por_empaque)
                                  VALUES (?, 1, 1, 0, NULL)");
            $stmt->execute([$id_producto]);
            
            $conn->commit();
            
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Producto creado correctamente'];
            redirect('productos.php');
        } catch (PDOException $e) {
            $conn->rollBack();
            $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al crear el producto: ' . $e->getMessage()];
        }
    }
}

// Función para obtener unidades de medida
function obtenerUnidadesMedida() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM unidades_medida");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Crear Nuevo Producto</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="productos.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Productos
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
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre del Producto</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="col-md-6">
                    <label for="id_categoria" class="form-label">Categoría</label>
                    <select class="form-select" id="id_categoria" name="id_categoria" required>
                        <option value="">Seleccione una categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= $categoria['id_categoria'] ?>"><?= $categoria['nombre_categoria'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                </div>
                <div class="col-md-4">
                    <label for="precio" class="form-label">Precio</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="stock" class="form-label">Stock Inicial</label>
                    <input type="number" class="form-control" id="stock" name="stock" min="0" value="0" required>
                </div>
                <div class="col-md-4">
                    <label for="imagen" class="form-label">Imagen (Opcional)</label>
                    <input class="form-control" type="file" id="imagen" name="imagen" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label for="fecha_elaboracion" class="form-label">Fecha de Elaboración</label>
                    <input type="date" class="form-control" id="fecha_elaboracion" name="fecha_elaboracion" required>
                </div>
                <div class="col-md-6">
                    <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento (Opcional)</label>
                    <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento">
                </div>
                
                <!-- Sección para presentaciones del producto -->
                <div class="col-12 mt-4">
                    <h5 class="mb-3">Presentaciones del Producto</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Unidad de Medida</th>
                                    <th>Cantidad por Unidad</th>
                                    <th>¿Es Caja?</th>
                                    <th>Cantidad por Empaque</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="presentaciones-tbody">
                                <tr>
                                    <td>
                                        <select class="form-select" name="presentaciones[0][id_unidad]" required>
                                            <?php foreach ($unidades as $unidad): ?>
                                                <option value="<?= $unidad['id_unidad'] ?>"><?= $unidad['nombre_unidad'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="presentaciones[0][cantidad_por_unidad]" min="1" value="1" required>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input es-caja" name="presentaciones[0][es_caja]" value="1">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control cantidad-empaque" name="presentaciones[0][cantidad_por_empaque]" min="1" disabled>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger eliminar-presentacion" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" id="agregar-presentacion" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus"></i> Agregar Presentación
                    </button>
                </div>
                
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                    <button type="reset" class="btn btn-outline-secondary">Limpiar Formulario</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar presentaciones del producto
    const tbody = document.getElementById('presentaciones-tbody');
    const btnAgregar = document.getElementById('agregar-presentacion');
    let contadorPresentaciones = 1;
    
    // Agregar nueva presentación
    btnAgregar.addEventListener('click', function() {
        const nuevaFila = document.createElement('tr');
        nuevaFila.innerHTML = `
            <td>
                <select class="form-select" name="presentaciones[${contadorPresentaciones}][id_unidad]" required>
                    <?php foreach ($unidades as $unidad): ?>
                        <option value="<?= $unidad['id_unidad'] ?>"><?= $unidad['nombre_unidad'] ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="number" class="form-control" name="presentaciones[${contadorPresentaciones}][cantidad_por_unidad]" min="1" value="1" required>
            </td>
            <td class="text-center">
                <input type="checkbox" class="form-check-input es-caja" name="presentaciones[${contadorPresentaciones}][es_caja]" value="1">
            </td>
            <td>
                <input type="number" class="form-control cantidad-empaque" name="presentaciones[${contadorPresentaciones}][cantidad_por_empaque]" min="1" disabled>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger eliminar-presentacion">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        
        tbody.appendChild(nuevaFila);
        contadorPresentaciones++;
        
        // Habilitar botones de eliminar en todas las filas excepto la primera
        document.querySelectorAll('.eliminar-presentacion').forEach((btn, index) => {
            btn.disabled = index === 0;
        });
    });
    
    // Manejar cambio en checkbox "Es caja"
    tbody.addEventListener('change', function(e) {
        if (e.target.classList.contains('es-caja')) {
            const fila = e.target.closest('tr');
            const inputEmpaque = fila.querySelector('.cantidad-empaque');
            inputEmpaque.disabled = !e.target.checked;
            if (!e.target.checked) {
                inputEmpaque.value = '';
            }
        }
    });
    
    // Eliminar presentación
    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('eliminar-presentacion') || e.target.closest('.eliminar-presentacion')) {
            const btn = e.target.classList.contains('eliminar-presentacion') ? e.target : e.target.closest('.eliminar-presentacion');
            if (!btn.disabled && tbody.querySelectorAll('tr').length > 1) {
                btn.closest('tr').remove();
            }
        }
    });
    
    // Establecer fecha de elaboración por defecto como hoy
    document.getElementById('fecha_elaboracion').valueAsDate = new Date();
});
</script>

<?php require_once '../../includes/footer.php'; ?>