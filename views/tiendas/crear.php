<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiendaModel->create($_POST);
    header("Location: index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h2>Nueva Tienda</h2>
<form method="POST" class="w-50">
    <div class="mb-3">
        <label class="form-label">ID Tienda (Código)</label>
        <input type="text" name="id_tienda" class="form-control" maxlength="4" required placeholder="Ej: 9999">
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre de la Tienda</label>
        <input type="text" name="nombre_tienda" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direcc_tienda" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Ciudad</label>
        <input type="text" name="ciudad" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <input type="text" name="estado" class="form-control" maxlength="2" required placeholder="Ej: CA">
    </div>
    <div class="mb-3">
        <label class="form-label">País</label>
        <input type="text" name="pais" class="form-control" maxlength="3" value="USA" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Código Postal</label>
        <input type="text" name="cod_postal" class="form-control" maxlength="5" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Términos</label>
        <select name="terminos" class="form-select" required>
            <option value="Net 30">Net 30</option>
            <option value="Net 60">Net 60</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>