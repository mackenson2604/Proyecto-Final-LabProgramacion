<?php include __DIR__ . '/includes/header.php'; ?>

<h1>Bienvenido a BookManager</h1>
<p>Sistema de gestión de librería</p>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tiendas</h5>
                <p class="card-text">Gestiona la red de distribución</p>
                <a href="views/tiendas/index.php" class="btn btn-primary">Ir a Tiendas</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Títulos</h5>
                <p class="card-text">Gestiona el inventario de libros</p>
                <a href="views/titulos/index.php" class="btn btn-primary">Ir a Títulos</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>