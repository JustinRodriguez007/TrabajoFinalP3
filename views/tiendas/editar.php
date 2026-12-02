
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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre_tienda' => $_POST['nombre_tienda'] ?? '',
        'direcc_tienda' => $_POST['direcc_tienda'] ?? '',
        'ciudad' => $_POST['ciudad'] ?? '',
        'estado' => $_POST['estado'] ?? '',
        'pais' => $_POST['pais'] ?? '',
        'cod_postal' => $_POST['cod_postal'] ?? '',
        'terminos' => $_POST['terminos'] ?? ''
    ];

    if (trim($datos['nombre_tienda']) === '') {
        $error = 'El nombre de la tienda es obligatorio.';
    } else {
        try {
            $tiendaModel->update($id, $datos);
            header('Location: index.php?mensaje=Tienda actualizada correctamente');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo actualizar la tienda. Revisa los datos.';
        }
    }

    $tienda = array_merge($tienda, $datos);
}

$pagina = 'Editar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card p-4">
    <h5 class="mb-3">Editar tienda: <?= e($tienda['id_tienda']) ?></h5>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID de tienda</label>
                <input type="text" class="form-control" value="<?= e($tienda['id_tienda']) ?>" disabled>
            </div>

            <div class="col-md-8 mb-3">
                <label class="form-label">Nombre de la tienda</label>
                <input type="text" name="nombre_tienda" maxlength="40" class="form-control" value="<?= e($tienda['nombre_tienda']) ?>" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" maxlength="40" class="form-control" value="<?= e($tienda['direcc_tienda']) ?>" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" maxlength="15" class="form-control" value="<?= e($tienda['ciudad']) ?>" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" maxlength="2" class="form-control" value="<?= e($tienda['estado']) ?>" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">País</label>
                <input type="text" name="pais" maxlength="3" class="form-control" value="<?= e($tienda['pais']) ?>" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Código postal</label>
                <input type="text" name="cod_postal" maxlength="5" class="form-control" value="<?= e($tienda['cod_postal']) ?>" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Términos</label>
                <select name="terminos" class="form-select" required>
                    <option value="Net 30" <?= $tienda['terminos'] === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                    <option value="Net 60" <?= $tienda['terminos'] === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Actualizar tienda
        </button>

        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
