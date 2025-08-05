<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Crear Nuevo Usuario";

// Obtener roles disponibles
$stmt = $conn->prepare("SELECT * FROM roles WHERE id_rol != 1 OR ? = 1"); // Solo admin puede crear otros admins
$stmt->execute([usuarioActual()['id_rol']]);
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $email = sanitizar($_POST['email']);
    $password = sanitizar($_POST['password']);
    $confirm_password = sanitizar($_POST['confirm_password']);
    $id_rol = (int)$_POST['id_rol'];
    $telefono = sanitizar($_POST['telefono']);
    $cedula = sanitizar($_POST['cedula']);
    $direccion = sanitizar($_POST['direccion']);
    
    // Validaciones
    if ($password !== $confirm_password) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Las contraseñas no coinciden'];
    } elseif (strlen($password) < 8) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'La contraseña debe tener al menos 8 caracteres'];
    } else {
        try {
            // Verificar si el email ya existe
            $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'El email ya está registrado'];
            } else {
                // Hash de la contraseña
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Insertar nuevo usuario
                $stmt = $conn->prepare("INSERT INTO usuarios (id_rol, nombre, email, password, telefono, cedula, direccion) 
                                       VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id_rol, $nombre, $email, $password_hash, $telefono, $cedula, $direccion]);
                
                $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario creado correctamente'];
                redirect('usuarios.php');
            }
        } catch (PDOException $e) {
            $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al crear el usuario: ' . $e->getMessage()];
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Crear Nuevo Usuario</h1>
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

    <div class="card">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                
                <div class="col-md-6">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    <div class="form-text">Mínimo 8 caracteres</div>
                </div>
                
                <div class="col-md-6">
                    <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="col-md-6">
                    <label for="id_rol" class="form-label">Rol</label>
                    <select class="form-select" id="id_rol" name="id_rol" required>
                        <?php foreach ($roles as $rol): ?>
                            <option value="<?= $rol['id_rol'] ?>" <?= $rol['id_rol'] == 2 ? 'selected' : '' ?>>
                                <?= $rol['nombre_rol'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" required>
                </div>
                
                <div class="col-md-6">
                    <label for="cedula" class="form-label">Cédula</label>
                    <input type="text" class="form-control" id="cedula" name="cedula" required>
                </div>
                
                <div class="col-md-6">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion">
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                    <button type="reset" class="btn btn-outline-secondary">Limpiar Formulario</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>