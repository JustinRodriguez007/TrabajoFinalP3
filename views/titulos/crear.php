
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'id_titulo' => trim($_POST['id_titulo'] ?? ''),
        'titulo' => trim($_POST['titulo'] ?? ''),
        'tipo' => trim($_POST['tipo'] ?? ''),
        'id_pub' => trim($_POST['id_pub'] ?? ''),
        'precio' => trim($_POST['precio'] ?? ''),
        'avance' => trim($_POST['avance'] ?? ''),
        'total_ventas' => trim($_POST['total_ventas'] ?? ''),
        'notas' => trim($_POST['notas'] ?? ''),
        'fecha_pub' => trim($_POST['fecha_pub'] ?? ''),
        'contrato' => trim($_POST['contrato'] ?? '')
    ];

    if ($datos['id_titulo'] === '' || $datos['titulo'] === '' ||
        $datos['tipo'] === '' || $datos['id_pub'] === '' ||
        $datos['fecha_pub'] === '' || $datos['contrato'] === '') {
        $error = 'Completa todos los campos obligatorios.';
    } elseif ($datos['precio'] !== '' &&
        (!is_numeric($datos['precio']) || (float)$datos['precio'] < 0)) {
        $error = 'El precio debe ser un número igual o mayor que cero.';
    } else {
        try {
            $tituloModel->create($datos);
            header('Location: index.php?mensaje=Titulo registrado correctamente');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo registrar el título. Verifica que el ID no esté repetido y que los datos sean correctos.';
        }
    }
}

$pagina = 'Registrar título';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card p-4">
    <h5 class="mb-3">Nuevo título</h5>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID del título *</label>
                <input type="text" name="id_titulo" maxlength="6" class="form-control" required>
            </div>

            <div class="col-md-8 mb-3">
                <label class="form-label">Nombre del título *</label>
                <input type="text" name="titulo" maxlength="60" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tipo *</label>
                <input type="text" name="tipo" maxlength="15" class="form-control" required>
            </div>

            <div class="col-md-8 mb-3">
                <label class="form-label">Publicador *</label>
                <select name="id_pub" class="form-select" required>
                    <option value="">Seleccionar publicador</option>
                    <?php foreach ($publicadores as $publicador): ?>
                        <option value="<?= e($publicador['id_pub']) ?>">
                            <?= e($publicador['nombre_pub']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Precio</label>
                <input type="number" name="precio" min="0" step="0.01" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Avance</label>
                <input type="number" name="avance" min="0" step="0.01" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Total de ventas</label>
                <input type="number" name="total_ventas" min="0" step="1" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de publicación *</label>
                <input type="date" name="fecha_pub" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Contrato *</label>
                <select name="contrato" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Notas</label>
                <textarea name="notas" maxlength="255" class="form-control" rows="3"></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar título
        </button>

        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
