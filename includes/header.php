
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($valor)
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$pagina = $pagina ?? 'BookManager';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pagina) ?> - BookManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #172554;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background-color: #1d4ed8;
        }

        .card {
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar p-3">

            <h4 class="text-white mb-4">
                <i class="bi bi-book-half"></i> BookManager
            </h4>

            <a href="/bookmanager/index.php">
                <i class="bi bi-house me-2"></i> Inicio
            </a>

            <a href="/bookmanager/views/tiendas/index.php">
                <i class="bi bi-shop me-2"></i> Tiendas
            </a>

            <a href="/bookmanager/views/titulos/index.php">
                <i class="bi bi-book me-2"></i> Títulos
            </a>

        </aside>

        <main class="col-md-10 p-4">

            <div class="mb-4">
                <h3><?= e($pagina) ?></h3>
                <p class="text-muted">
                    Sistema de gestión de librería
                </p>
            </div>

            <?php if (!empty($_GET['mensaje'])): ?>
                <div class="alert alert-success">
                    <?= e($_GET['mensaje']) ?>
                </div>
            <?php endif; ?>
