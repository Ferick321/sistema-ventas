<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (estaLogueado()) {
    redirect('index.php');
}

$mensaje = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizar($_POST['email']);
    $password = sanitizar($_POST['password']);
    
    try {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($usuario && password_verify($password, $usuario['password'])) {
            $stmt = $conn->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = ?");
            $stmt->execute([$usuario['id_usuario']]);

            $_SESSION['usuario'] = $usuario;
            try {
    $stmt = $conn->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = ?");
    $stmt->execute([$usuario['id_usuario']]);
} catch (PDOException $e) {
    // No es crítico si falla, puedes registrar el error si lo deseas
    error_log("Error al actualizar último acceso: " . $e->getMessage());
}
            redirect('index.php');
        } else {
            $mensaje = 'Credenciales incorrectas';
        }
    } catch (PDOException $e) {
        $mensaje = 'Error al iniciar sesión: ' . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - <?= APP_NAME ?></title>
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
                            <h3>Iniciar Sesión</h3>
                        </div>
                        
                        <?php if ($mensaje): ?>
                            <div class="alert alert-danger"><?= $mensaje ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Ingresar</button>
                            </div>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <a href="registro.php">Registrar nuevo usuario</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>