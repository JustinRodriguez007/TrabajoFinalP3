
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$pagina = 'Listado de títulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Títulos registrados</h5>
        <a href="crear.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo título
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Publicador</th>
                    <th>Precio</th>
                    <th>Fecha publicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($titulos as $titulo): ?>
                    <tr>
                        <td><?= e($titulo['id_titulo']) ?></td>
                        <td><?= e($titulo['titulo']) ?></td>
                        <td><?= e($titulo['tipo']) ?></td>
                        <td><?= e($titulo['nombre_pub'] ?? 'Sin publicador') ?></td>
                        <td>
                            <?= $titulo['precio'] !== null
                                ? '$' . number_format((float)$titulo['precio'], 2)
                                : 'No definido' ?>
                        </td>
                        <td><?= e($titulo['fecha_pub']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= urlencode($titulo['id_titulo']) ?>"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="eliminar.php?id=<?= urlencode($titulo['id_titulo']) ?>"
                               class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($titulos)): ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            No hay títulos registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
