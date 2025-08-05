<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$usuario = usuarioActual();
$tituloPagina = "Nueva Venta";

// Obtener productos disponibles
$productos = obtenerProductos();

// Procesar formulario de venta
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cliente = isset($_POST['id_cliente']) && !empty($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : null;
    $productos_venta = [];
    
    // Recoger productos de la venta
    foreach ($_POST['productos'] as $producto) {
        if ($producto['id_producto'] && $producto['cantidad'] > 0) {
            $productos_venta[] = [
                'id_producto' => (int)$producto['id_producto'],
                'cantidad' => (int)$producto['cantidad'],
                'precio' => (float)$producto['precio']
            ];
        }
    }
    
    if (empty($productos_venta)) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Debe seleccionar al menos un producto'];
    } else {
        try {
            $conn->beginTransaction();
            
            // Registrar la venta (permitiendo id_cliente NULL)
            $stmt = $conn->prepare("INSERT INTO ventas (id_empleado, id_cliente, total) VALUES (?, ?, ?)");
            
            // Calcular total
            $total = array_reduce($productos_venta, function($carry, $item) {
                return $carry + ($item['cantidad'] * $item['precio']);
            }, 0);
            
            $stmt->execute([$usuario['id_usuario'], $id_cliente, $total]);
            $id_venta = $conn->lastInsertId();
            
            // Registrar detalles de venta
            foreach ($productos_venta as $producto) {
                $stmt = $conn->prepare("INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt->execute([$id_venta, $producto['id_producto'], $producto['cantidad'], $producto['precio']]);
                
                // Actualizar stock
                $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
                $stmt->execute([$producto['cantidad'], $producto['id_producto']]);
            }
            
            $conn->commit();
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Venta registrada correctamente'];
            redirect("ventas.php");
            
        } catch (PDOException $e) {
            $conn->rollBack();
            $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al registrar la venta: ' . $e->getMessage()];
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<!-- Resto del código HTML del formulario de venta -->

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Nueva Venta</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="ventas.php" class="btn btn-sm btn-outline-secondary">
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

    <form method="POST" id="form-venta">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Información del Cliente</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="id_cliente" class="form-label">Seleccionar Cliente</label>
                            <select class="form-select" id="id_cliente" name="id_cliente">
                                <option value="">Venta sin cliente</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?= $cliente['id_cliente'] ?>" <?= isset($_POST['id_cliente']) && $_POST['id_cliente'] == $cliente['id_cliente'] ? 'selected' : '' ?>>
                                        <?= $cliente['nombre'] ?> (<?= $cliente['cedula'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="text-end">
                            <a href="../empleado/nuevo_cliente.php" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-plus-circle"></i> Nuevo Cliente
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Resumen de Venta</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="total" class="form-label">Total</label>
                            <input type="text" class="form-control text-end fw-bold" id="total" name="total" value="$0.00" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save"></i> Registrar Venta
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Productos</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="agregar-producto">
                        <i class="bi bi-plus-circle"></i> Agregar Producto
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="productos-tabla">
                        <thead>
                            <tr>
                                <th width="40%">Producto</th>
                                <th width="15%">Precio Unitario</th>
                                <th width="15%">Cantidad</th>
                                <th width="15%">Subtotal</th>
                                <th width="15%">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="producto-fila">
                                <td>
                                    <select class="form-select producto-select" name="productos[0][id_producto]" required>
                                        <option value="">Seleccionar producto</option>
                                        <?php foreach ($productos as $producto): ?>
                                            <option value="<?= $producto['id_producto'] ?>" 
                                                data-precio="<?= $producto['precio'] ?>"
                                                <?= isset($_POST['productos'][0]['id_producto']) && $_POST['productos'][0]['id_producto'] == $producto['id_producto'] ? 'selected' : '' ?>>
                                                <?= $producto['nombre_producto'] ?> - $<?= number_format($producto['precio'], 2) ?> (Stock: <?= $producto['stock'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" class="form-control precio" name="productos[0][precio]" 
                                        value="<?= isset($_POST['productos'][0]['precio']) ? $_POST['productos'][0]['precio'] : '' ?>" 
                                        step="0.01" min="0.01" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control cantidad" name="productos[0][cantidad]" 
                                        value="<?= isset($_POST['productos'][0]['cantidad']) ? $_POST['productos'][0]['cantidad'] : 1 ?>" 
                                        min="1" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control subtotal" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-danger eliminar-fila" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</main>

<?php require_once '../../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calcular total inicial
    calcularTotal();
    
    // Agregar evento para cambiar precio cuando se selecciona producto
    document.querySelectorAll('.producto-select').forEach(select => {
        select.addEventListener('change', function() {
            const precioInput = this.closest('tr').querySelector('.precio');
            const precio = this.options[this.selectedIndex].getAttribute('data-precio');
            precioInput.value = precio;
            calcularTotal();
        });
    });
    
    // Agregar evento para calcular total cuando cambia cantidad o precio
    document.querySelectorAll('.cantidad, .precio').forEach(input => {
        input.addEventListener('change', calcularTotal);
    });
    
    // Agregar nueva fila de producto
    document.getElementById('agregar-producto').addEventListener('click', function() {
        const tabla = document.getElementById('productos-tabla');
        const tbody = tabla.querySelector('tbody');
        const filas = tbody.querySelectorAll('tr');
        const nuevaFila = filas[0].cloneNode(true);
        
        // Limpiar valores
        nuevaFila.querySelector('.producto-select').selectedIndex = 0;
        nuevaFila.querySelector('.precio').value = '';
        nuevaFila.querySelector('.cantidad').value = 1;
        nuevaFila.querySelector('.subtotal').value = '';
        
        // Actualizar nombres de los inputs
        const index = filas.length;
        nuevaFila.querySelector('.producto-select').name = `productos[${index}][id_producto]`;
        nuevaFila.querySelector('.precio').name = `productos[${index}][precio]`;
        nuevaFila.querySelector('.cantidad').name = `productos[${index}][cantidad]`;
        
        // Habilitar botón de eliminar
        nuevaFila.querySelector('.eliminar-fila').disabled = false;
        nuevaFila.querySelector('.eliminar-fila').addEventListener('click', function() {
            if (tbody.querySelectorAll('tr').length > 1) {
                this.closest('tr').remove();
                calcularTotal();
            }
        });
        
        // Agregar eventos
        nuevaFila.querySelector('.producto-select').addEventListener('change', function() {
            const precioInput = this.closest('tr').querySelector('.precio');
            const precio = this.options[this.selectedIndex].getAttribute('data-precio');
            precioInput.value = precio;
            calcularTotal();
        });
        
        nuevaFila.querySelector('.cantidad').addEventListener('change', calcularTotal);
        nuevaFila.querySelector('.precio').addEventListener('change', calcularTotal);
        
        tbody.appendChild(nuevaFila);
    });
    
    // Función para calcular el total
    function calcularTotal() {
        const filas = document.querySelectorAll('.producto-fila');
        let total = 0;
        
        filas.forEach(fila => {
            const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
            const precio = parseFloat(fila.querySelector('.precio').value) || 0;
            const subtotal = cantidad * precio;
            
            fila.querySelector('.subtotal').value = subtotal.toFixed(2);
            total += subtotal;
        });
        
        document.getElementById('total').value = `$${total.toFixed(2)}`;
    }
});
</script>