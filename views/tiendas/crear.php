
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'id_tienda' => $_POST['id_tienda'] ?? '',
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
            $tiendaModel->create($datos);
            header('Location: index.php?mensaje=Tienda registrada correctamente');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo registrar la tienda. Verifica que el ID no esté repetido y que los datos estén completos.';
        }
    }
}

$pagina = 'Registrar tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card p-4">
    <h5 class="mb-3">Nueva tienda</h5>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID de tienda</label>
                <input type="text" name="id_tienda" maxlength="4" class="form-control" required>
            </div>

            <div class="col-md-8 mb-3">
                <label class="form-label">Nombre de la tienda</label>
                <input type="text" name="nombre_tienda" maxlength="40" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" maxlength="40" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" maxlength="15" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" maxlength="2" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">País</label>
                <input type="text" name="pais" maxlength="3" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Código postal</label>
                <input type="text" name="cod_postal" maxlength="5" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Términos</label>
                <select name="terminos" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <option value="Net 30">Net 30</option>
                    <option value="Net 60">Net 60</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar tienda
        </button>

        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
