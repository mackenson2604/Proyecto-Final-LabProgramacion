<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? null;
$tienda = $tiendaModel->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiendaModel->update($id, $_POST);
    header("Location: index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h2>Editar Tienda</h2>
<form method="POST" class="w-50">
    <div class="mb-3">
        <label class="form-label">ID Tienda</label>
        <input type="text" class="form-control" value="<?= $tienda['id_tienda'] ?>" disabled>
        <small class="text-muted">El ID no se puede editar.</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre de la Tienda</label>
        <input type="text" name="nombre_tienda" class="form-control" value="<?= $tienda['nombre_tienda'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direcc_tienda" class="form-control" value="<?= $tienda['direcc_tienda'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control" value="<?= $tienda['ciudad'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <input type="text" name="estado" class="form-control" maxlength="2" value="<?= $tienda['estado'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">País</label>
        <input type="text" name="pais" class="form-control" maxlength="3" value="<?= $tienda['pais'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Código Postal</label>
        <input type="text" name="cod_postal" class="form-control" maxlength="5" value="<?= $tienda['cod_postal'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Términos</label>
        <input type="text" name="terminos" class="form-control" value="<?= $tienda['terminos'] ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>