<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$tiendas = $tiendaModel->getAll();

include __DIR__ . '/../../includes/header.php';
?>

<h2>Listado de Tiendas</h2>
<a href="crear.php" class="btn btn-success mb-3">➕ Nueva Tienda</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Ciudad</th>
            <th>Estado</th>
            <th>País</th>
            <th>C.P.</th>
            <th>Términos</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tiendas as $tienda): ?>
        <tr>
            <td><?= $tienda['id_tienda'] ?></td>
            <td><?= $tienda['nombre_tienda'] ?></td>
            <td><?= $tienda['direcc_tienda'] ?></td>
            <td><?= $tienda['ciudad'] ?></td>
            <td><?= $tienda['estado'] ?></td>
            <td><?= $tienda['pais'] ?></td>
            <td><?= $tienda['cod_postal'] ?></td>
            <td><?= $tienda['terminos'] ?></td>
            <td>
                <a href="editar.php?id=<?= $tienda['id_tienda'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="eliminar.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar esta tienda?');">
                    <input type="hidden" name="id" value="<?= $tienda['id_tienda'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>