<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/funciones.php';

protegerRuta([1]); // Solo admin

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('categorias.php');
}

$id_categoria = $_GET['id'];
$tituloPagina = "Editar Categoría";

// Obtener datos de la categoría
$stmt = $conn->prepare("SELECT * FROM categorias WHERE id_categoria = ?");
$stmt->execute([$id_categoria]);
$categoria = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$categoria) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Categoría no encontrada'];
    redirect('categorias.php');
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $descripcion = sanitizar($_POST['descripcion']);
    
    try {
        $stmt = $conn->prepare("UPDATE categorias SET nombre_categoria = ?, descripcion = ? WHERE id_categoria = ?");
        $stmt->execute([$nombre, $descripcion, $id_categoria]);
        
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Categoría actualizada correctamente'];
        redirect('categorias.php');
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            $error = 'Ya existe una categoría con ese nombre';
        } else {
            $error = 'Error al actualizar la categoría: ' . $e->getMessage();
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Editar Categoría</h1>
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
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $categoria['nombre_categoria'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= $categoria['descripcion'] ?? '' ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Información de la Categoría</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <strong>ID:</strong> <?= $categoria['id_categoria'] ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Productos asociados:</strong> 
                            <?php
                            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM productos WHERE id_categoria = ?");
                            $stmt->execute([$id_categoria]);
                            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                            echo $total;
                            ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Última modificación:</strong> <?= date('d/m/Y H:i') ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>