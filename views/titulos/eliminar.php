
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';

if ($id === '') {
    header('Location: index.php?mensaje=ID no válido');
    exit;
}

$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header('Location: index.php?mensaje=Titulo no encontrado');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header('Location: index.php?mensaje=Titulo eliminado correctamente');
        exit;
    } catch (PDOException $e) {
        $error = 'No se pudo eliminar el título.';
    }
}

$pagina = 'Eliminar título';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card p-4">
    <h5 class="text-danger mb-3">
        <i class="bi bi-exclamation-triangle"></i> Confirmar eliminación
    </h5>

    <p>¿Seguro que deseas eliminar este título?</p>

    <div class="alert alert-warning">
        <strong><?= e($titulo['titulo']) ?></strong>
        <br>
        ID: <?= e($titulo['id_titulo']) ?>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash"></i> Sí, eliminar
        </button>

        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
