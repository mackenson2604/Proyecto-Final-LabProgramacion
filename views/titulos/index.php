<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$titulos = $tituloModel->getAll();

include __DIR__ . '/../../includes/header.php';
?>

<h2>Listado de Títulos</h2>
<a href="crear.php" class="btn btn-success mb-3">➕ Nuevo Título</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Tipo</th>
            <th>Precio</th>
            <th>Fecha Pub.</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($titulos as $titulo): ?>
        <tr>
            <td><?= $titulo['id_titulo'] ?></td>
            <td><?= $titulo['titulo'] ?></td>
            <td><?= $titulo['tipo'] ?></td>
            <td>$<?= $titulo['precio'] !== null ? number_format($titulo['precio'], 2) : '0.00' ?></td>
            <td><?= $titulo['fecha_pub'] ?></td>
            <td>
                <!-- Botón Editar -->
                <a href="editar.php?id=<?= $titulo['id_titulo'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                
                <!-- Botón Eliminar (Formulario POST) -->
                <form action="borrar_titulo.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este título?');">
                    <input type="hidden" name="id" value="<?= $titulo['id_titulo'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/footer.php'; ?>