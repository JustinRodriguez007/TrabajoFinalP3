
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';

if ($id === '') {
    header('Location: index.php?mensaje=ID de tienda no válido');
    exit;
}

$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?mensaje=Tienda no encontrada');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header('Location: index.php?mensaje=Tienda eliminada correctamente');
        exit;
    } catch (PDOException $e) {
        $error = 'No se pudo eliminar la tienda.';
    }
}

$pagina = 'Eliminar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card p-4">
    <h5 class="text-danger mb-3">
        <i class="bi bi-exclamation-triangle"></i> Confirmar eliminación
    </h5>

    <p>¿Seguro que deseas eliminar esta tienda?</p>

    <div class="alert alert-warning">
        <strong><?= e($tienda['nombre_tienda']) ?></strong>
        <br>
        ID: <?= e($tienda['id_tienda']) ?>
    </div>

    <?php if (!empty($error)): ?>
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
