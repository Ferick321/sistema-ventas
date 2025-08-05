<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

$tituloPagina = "Crear Nueva Categoría";

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $descripcion = sanitizar($_POST['descripcion']);
    
    try {
        $stmt = $conn->prepare("INSERT INTO categorias (nombre_categoria, descripcion) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Categoría creada correctamente'];
        redirect('categorias.php');
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            $error = 'Ya existe una categoría con ese nombre';
        } else {
            $error = 'Error al crear la categoría: ' . $e->getMessage();
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Crear Nueva Categoría</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="categorias.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Categorías
            </a>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre de la Categoría</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                            <div class="form-text">Ejemplo: Gelatinas, Chupetes, etc.</div>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                            <div class="form-text">Opcional</div>
                        </div>
                        <button type="submit" class="btn btn-primary">Crear Categoría</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Instrucciones</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">1. El nombre debe ser único y descriptivo</li>
                        <li class="list-group-item">2. Usa la descripción para detalles adicionales</li>
                        <li class="list-group-item">3. Las categorías no pueden eliminarse si tienen productos asociados</li>
                        <li class="list-group-item">4. Organiza tus productos por categorías lógicas</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>