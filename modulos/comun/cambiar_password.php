<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta();

$usuario = usuarioActual();
$tituloPagina = "Cambiar Contraseña";

// Cambiar contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_actual = sanitizar($_POST['password_actual']);
    $nuevo_password = sanitizar($_POST['nuevo_password']);
    $confirmar_password = sanitizar($_POST['confirmar_password']);
    
    // Verificar contraseña actual
    if (!password_verify($password_actual, $usuario['password'])) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'La contraseña actual es incorrecta'];
    } elseif ($nuevo_password !== $confirmar_password) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Las contraseñas no coinciden'];
    } else {
        try {
            $nuevo_password_hash = password_hash($nuevo_password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");
            $stmt->execute([$nuevo_password_hash, $usuario['id_usuario']]);
            
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Contraseña cambiada correctamente'];
            redirect('cambiar_password.php');
        } catch (PDOException $e) {
            $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al cambiar la contraseña: ' . $e->getMessage()];
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Cambiar Contraseña</h1>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?>">
            <?= $_SESSION['mensaje']['texto'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Cambio de Contraseña</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="password_actual" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control" id="password_actual" name="password_actual" required>
                        </div>
                        <div class="mb-3">
                            <label for="nuevo_password" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="nuevo_password" name="nuevo_password" required>
                            <div class="form-text">Mínimo 8 caracteres</div>
                        </div>
                        <div class="mb-3">
                            <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recomendaciones de Seguridad</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Usa una contraseña única que no hayas usado antes</li>
                        <li class="list-group-item">Combina letras mayúsculas, minúsculas, números y símbolos</li>
                        <li class="list-group-item">No compartas tu contraseña con nadie</li>
                        <li class="list-group-item">Cambia tu contraseña periódicamente</li>
                        <li class="list-group-item">No uses información personal como fechas o nombres</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>