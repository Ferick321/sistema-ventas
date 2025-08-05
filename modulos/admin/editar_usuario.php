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
$tituloPagina = "Editar Usuario";

// Obtener información del usuario a editar
try {
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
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

// Obtener lista de roles
$roles = obtenerRoles();

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $email = sanitizar($_POST['email']);
    $id_rol = (int)$_POST['id_rol'];
    $telefono = sanitizar($_POST['telefono']);
    $cedula = sanitizar($_POST['cedula']);
    $direccion = sanitizar($_POST['direccion']);
    $estado = isset($_POST['estado']) ? 1 : 0;
    
    // Validar email único (excepto para el mismo usuario)
    try {
        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE email = ? AND id_usuario != ?");
        $stmt->execute([$email, $id_usuario]);
        
        if ($stmt->fetch()) {
            $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'El email ya está registrado por otro usuario'];
        } else {
            // Actualizar usuario
            $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, id_rol = ?, telefono = ?, cedula = ?, direccion = ?, estado = ? WHERE id_usuario = ?");
            $stmt->execute([$nombre, $email, $id_rol, $telefono, $cedula, $direccion, $estado, $id_usuario]);
            
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario actualizado correctamente'];
            redirect('usuarios.php');
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = ['tipo' => 'error', 'texto' => 'Error al actualizar usuario: ' . $e->getMessage()];
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Usuario</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="usuarios.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Usuarios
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
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_rol" class="form-label">Rol</label>
                            <select class="form-select" id="id_rol" name="id_rol" required>
                                <?php foreach ($roles as $rol): ?>
                                    <option value="<?= $rol['id_rol'] ?>" <?= $rol['id_rol'] == $usuario['id_rol'] ? 'selected' : '' ?>>
                                        <?= $rol['nombre_rol'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($usuario['telefono']) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Cédula</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" value="<?= htmlspecialchars($usuario['cedula']) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($usuario['direccion']) ?>">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="estado" name="estado" <?= $usuario['estado'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="estado">Usuario Activo</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Información Adicional</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Fecha de Registro
                            <span><?= date('d/m/Y H:i', strtotime($usuario['fecha_registro'])) ?></span>
                        </li>
                        <li class="list-group-item">
                            <a href="cambiar_password_admin.php?id=<?= $usuario['id_usuario'] ?>" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-shield-lock"></i> Cambiar Contraseña
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>