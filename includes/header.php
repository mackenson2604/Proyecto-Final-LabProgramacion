<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 250px; min-height: 100vh;">
            
            <?php 
            
            $base_url = (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) ? '/bookmanager' : ''; 
            ?>

            <a href="<?= $base_url ?>/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                <span class="fs-4">📚 BookManager</span>
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="<?= $base_url ?>/index.php" class="nav-link text-white">Inicio</a>
                </li>
                <li>
                    <a href="<?= $base_url ?>/views/tiendas/index.php" class="nav-link text-white">Tiendas</a>
                </li>
                <li>
                    <a href="<?= $base_url ?>/views/titulos/index.php" class="nav-link text-white">Títulos</a>
                </li>
            </ul>
        </div>
        <!-- Contenido Principal -->
        <div class="container-fluid p-4">