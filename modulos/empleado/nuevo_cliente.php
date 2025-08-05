<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([2]); // Solo empleado

$tituloPagina = "Registrar Nuevo Cliente";

// Procesar formulario de nuevo cliente
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $cedula = sanitizar($_POST['cedula']);
    $direccion = sanitizar($_POST['direccion']);
    $email = sanitizar($_POST['email']);
    $telefono = sanitizar($_POST['telefono']);
    
    try {
        // Registrar el cliente
        $id_cliente = registrarCliente([
            'nombre' => $nombre,
            'cedula' => $cedula,
            'direccion' => $direccion,
            'email' => $email,
            'telefono' => $telefono
        ]);
        
        if ($id_cliente) {
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Cliente registrado correctamente'];
            
            // Redirigir según el origen
            if (isset($_GET['origen']) && $_GET['origen'] == 'venta') {
                redirect("../ventas/nueva_venta.php?cliente=$id_cliente");
            } else {
                redirect("clientes.php");
            }
        } else {
            $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'La cédula ya está registrada'];
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al registrar el cliente: ' . $e->getMessage()];
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Registrar Nuevo Cliente</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="clientes.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Clientes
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
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre Completo *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                        <div class="invalid-feedback">
                            Por favor ingrese el nombre del cliente.
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="cedula" class="form-label">Cédula *</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" required>
                        <div class="invalid-feedback">
                            Por favor ingrese la cédula del cliente.
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                        <div class="invalid-feedback">
                            Por favor ingrese un email válido.
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono/WhatsApp *</label>
                        <div class="input-group">
                            <span class="input-group-text">+593</span>
                            <input type="text" class="form-control" id="telefono" name="telefono" required>
                            <div class="invalid-feedback">
                                Por favor ingrese un número de teléfono válido.
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Cliente
                        </button>
                        <button type="reset" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-eraser"></i> Limpiar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
// Validación del formulario
(function () {
    'use strict'
    
    // Seleccionar todos los formularios que necesitan validación
    const forms = document.querySelectorAll('.needs-validation')
    
    // Validar cada campo al enviar el formulario
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            
            form.classList.add('was-validated')
        }, false)
    })
    
    // Validar cédula (solo números)
    document.getElementById('cedula').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Validar teléfono (solo números)
    document.getElementById('telefono').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
})()
</script>

<?php require_once '../../includes/footer.php'; ?>