<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/funciones.php';

if (estaLogueado()) {
    redirect('index.php');
}

$mensaje = '';
$roles = obtenerRoles();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $email = sanitizar($_POST['email']);
    $password = sanitizar($_POST['password']);
    $confirm_password = sanitizar($_POST['confirm_password']);
    $id_rol = (int)$_POST['id_rol'];
    $telefono = sanitizar($_POST['telefono']);
    $cedula = sanitizar($_POST['cedula']);
    $direccion = sanitizar($_POST['direccion']);
    
    if ($password !== $confirm_password) {
        $mensaje = 'Las contraseñas no coinciden';
    } else {
        try {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO usuarios (id_rol, nombre, email, password, telefono, cedula, direccion) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_rol, $nombre, $email, $password_hash, $telefono, $cedula, $direccion]);
            
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario registrado correctamente. Ahora puedes iniciar sesión.'];
            redirect('login.php');
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $mensaje = 'El email ya está registrado';
            } else {
                $mensaje = 'Error al registrar el usuario: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h3>Registro de Usuario</h3>
                        </div>
                        
                        <?php if ($mensaje): ?>
                            <div class="alert alert-danger"><?= $mensaje ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_rol" class="form-label">Rol</label>
                                <select class="form-select" id="id_rol" name="id_rol" required>
                                    <?php foreach ($roles as $rol): ?>
                                        <option value="<?= $rol['id_rol'] ?>"><?= $rol['nombre_rol'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" required>
                            </div>
                            <div class="mb-3">
                                <label for="cedula" class="form-label">Cédula</label>
                                <input type="text" class="form-control" id="cedula" name="cedula" required>
                            </div>
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Registrarse</button>
                            </div>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>