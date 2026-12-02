
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$tiendas = $tiendaModel->getAll();
$titulos = $tituloModel->getAll();

$totalTiendas = count($tiendas);
$totalTitulos = count($titulos);

$pagina = 'Panel principal';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Tiendas registradas</p>
                    <h2 class="fw-bold"><?= $totalTiendas ?></h2>
                    <a href="views/tiendas/index.php" class="btn btn-primary mt-2">
                        Administrar tiendas
                    </a>
                </div>

                <i class="bi bi-shop fs-1 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Títulos registrados</p>
                    <h2 class="fw-bold"><?= $totalTitulos ?></h2>
                    <a href="views/titulos/index.php" class="btn btn-success mt-2">
                        Administrar títulos
                    </a>
                </div>

                <i class="bi bi-book fs-1 text-success"></i>
            </div>
        </div>
    </div>

</div>

<div class="card p-4 mt-4">
    <h5 class="mb-3">Bienvenido a BookManager</h5>

    <p class="text-muted">
        Sistema de gestión de librería desarrollado con PHP,
        programación orientada a objetos, MySQL y PDO.
    </p>

    <div class="d-flex gap-2 flex-wrap">
        <a href="views/tiendas/crear.php" class="btn btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Registrar tienda
        </a>

        <a href="views/titulos/crear.php" class="btn btn-outline-success">
            <i class="bi bi-plus-circle"></i> Registrar título
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
