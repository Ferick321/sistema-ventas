<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta();

$usuario = usuarioActual();
$tituloPagina = "Mi Perfil";

// Actualizar perfil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $telefono = sanitizar($_POST['telefono']);
    $direccion = sanitizar($_POST['direccion']);
    
    try {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, telefono = ?, direccion = ? WHERE id_usuario = ?");
        $stmt->execute([$nombre, $telefono, $direccion, $usuario['id_usuario']]);
        
        // Actualizar datos en sesión
        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['telefono'] = $telefono;
        $_SESSION['usuario']['direccion'] = $direccion;
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Perfil actualizado correctamente'];
        redirect('perfil.php');
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al actualizar el perfil: ' . $e->getMessage()];
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Mi Perfil</h1>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?>">
            <?= $_SESSION['mensaje']['texto'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Información Personal</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $usuario['nombre'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="<?= $usuario['email'] ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" value="<?= $usuario['telefono'] ?>">
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" value="<?= $usuario['direccion'] ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Información del Sistema</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Rol
                            <span class="badge bg-primary rounded-pill">
                                <?php 
                                $stmt = $conn->prepare("SELECT nombre_rol FROM roles WHERE id_rol = ?");
                                $stmt->execute([$usuario['id_rol']]);
                                $rol = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo $rol['nombre_rol'];
                                ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Fecha de Registro
                            <span><?= date('d/m/Y H:i', strtotime($usuario['fecha_registro'])) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Último Acceso
                            <span><?= date('d/m/Y H:i') ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>