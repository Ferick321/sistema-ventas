<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

// Verificar si se recibió un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'ID de usuario no válido'];
    redirect('usuarios.php');
}

$id_usuario = (int)$_GET['id'];
$tituloPagina = "Cambiar Contraseña de Usuario";

// Obtener información del usuario
try {
    $stmt = $conn->prepare("SELECT nombre FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$usuario) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Usuario no encontrado'];
        redirect('usuarios.php');
    }
} catch (PDOException $e) {
    $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Error al obtener datos del usuario: ' . $e->getMessage()];
    redirect('usuarios.php');
}

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_password = sanitizar($_POST['nuevo_password']);
    $confirmar_password = sanitizar($_POST['confirmar_password']);
    
    if ($nuevo_password !== $confirmar_password) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Las contraseñas no coinciden'];
    } elseif (strlen($nuevo_password) < 8) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'La contraseña debe tener al menos 8 caracteres'];
    } else {
        try {
            $nuevo_password_hash = password_hash($nuevo_password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");
            $stmt->execute([$nuevo_password_hash, $id_usuario]);
            
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Contraseña cambiada correctamente para el usuario ' . $usuario['nombre']];
            redirect('usuarios.php');
        } catch (PDOException $e) {
            $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Error al cambiar la contraseña: ' . $e->getMessage()];
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Cambiar Contraseña de Usuario</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="editar_usuario.php?id=<?= $id_usuario ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Editar Usuario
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
            <div class="card">
                <div class="card-header">
                    <h5>Cambiar Contraseña para <?= htmlspecialchars($usuario['nombre']) ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST">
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
                        <li class="list-group-item">La contraseña debe tener al menos 8 caracteres</li>
                        <li class="list-group-item">Se recomienda usar una combinación de letras, números y símbolos</li>
                        <li class="list-group-item">Evitar contraseñas obvias como "123456" o "password"</li>
                        <li class="list-group-item">Considera usar una frase fácil de recordar pero difícil de adivinar</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>