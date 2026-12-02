
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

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
    $datos = [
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

    if ($datos['titulo'] === '' || $datos['tipo'] === '' ||
        $datos['id_pub'] === '' || $datos['fecha_pub'] === '' ||
        $datos['contrato'] === '') {
        $error = 'Completa todos los campos obligatorios.';
    } elseif ($datos['precio'] !== '' &&
        (!is_numeric($datos['precio']) || (float)$datos['precio'] < 0)) {
        $error = 'El precio debe ser un número igual o mayor que cero.';
    } else {
        try {
            $tituloModel->update($id, $datos);
            header('Location: index.php?mensaje=Titulo actualizado correctamente');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo actualizar el título. Verifica los datos.';
        }
    }

    $titulo = array_merge($titulo, $datos);
}

$pagina = 'Editar título';
require_once __DIR__ . '/../../includes/header.php';

$fechaFormulario = !empty($titulo['fecha_pub'])
    ? date('Y-m-d', strtotime($titulo['fecha_pub']))
    : '';
?>

<div class="card p-4">
    <h5 class="mb-3">Editar título: <?= e($titulo['id_titulo']) ?></h5>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">ID del título</label>
                <input type="text" class="form-control"
                       value="<?= e($titulo['id_titulo']) ?>" disabled>
            </div>

            <div class="col-md-8 mb-3">
                <label class="form-label">Nombre del título *</label>
                <input type="text" name="titulo" maxlength="60"
                       class="form-control" value="<?= e($titulo['titulo']) ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tipo *</label>
                <input type="text" name="tipo" maxlength="15"
                       class="form-control" value="<?= e($titulo['tipo']) ?>" required>
            </div>

            <div class="col-md-8 mb-3">
                <label class="form-label">Publicador *</label>
                <select name="id_pub" class="form-select" required>
                    <option value="">Seleccionar publicador</option>
                    <?php foreach ($publicadores as $publicador): ?>
                        <option value="<?= e($publicador['id_pub']) ?>"
                            <?= $titulo['id_pub'] === $publicador['id_pub'] ? 'selected' : '' ?>>
                            <?= e($publicador['nombre_pub']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Precio</label>
                <input type="number" name="precio" min="0" step="0.01"
                       class="form-control" value="<?= e($titulo['precio'] ?? '') ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Avance</label>
                <input type="number" name="avance" min="0" step="0.01"
                       class="form-control" value="<?= e($titulo['avance'] ?? '') ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Total de ventas</label>
                <input type="number" name="total_ventas" min="0" step="1"
                       class="form-control" value="<?= e($titulo['total_ventas'] ?? '') ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de publicación *</label>
                <input type="date" name="fecha_pub" class="form-control"
                       value="<?= e($fechaFormulario) ?>" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Contrato *</label>
                <select name="contrato" class="form-select" required>
                    <option value="1" <?= $titulo['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
                    <option value="0" <?= $titulo['contrato'] === '0' ? 'selected' : '' ?>>No</option>
                </select>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Notas</label>
                <textarea name="notas" maxlength="255" class="form-control"
                          rows="3"><?= e($titulo['notas'] ?? '') ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Actualizar título
        </button>

        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
