
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);

$tiendas = $tiendaModel->getAll();

$pagina = "Listado de Tiendas";

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h5>Tiendas registradas</h5>

        <a href="crear.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Nueva tienda
        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>Código postal</th>
                    <th>Términos</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($tiendas as $tienda): ?>

                    <tr>

                        <td><?= e($tienda['id_tienda']) ?></td>

                        <td><?= e($tienda['nombre_tienda']) ?></td>

                        <td><?= e($tienda['direcc_tienda']) ?></td>

                        <td><?= e($tienda['ciudad']) ?></td>

                        <td><?= e($tienda['estado']) ?></td>

                        <td><?= e($tienda['pais']) ?></td>

                        <td><?= e($tienda['cod_postal']) ?></td>

                        <td><?= e($tienda['terminos']) ?></td>

                        <td>

                            <a href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="eliminar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                               class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($tiendas)): ?>

                    <tr>
                        <td colspan="9" class="text-center">
                            No hay tiendas registradas.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
