<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? null;
$titulo = $tituloModel->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloModel->update($id, $_POST);
    header("Location: index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h2>Editar Título</h2>
<form method="POST" class="w-50">
    <div class="mb-3">
        <label class="form-label">Título del Libro</label>
        <input type="text" name="titulo" class="form-control" value="<?= $titulo['titulo'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select" required>
            <option value="business" <?= $titulo['tipo'] == 'business' ? 'selected' : '' ?>>Business</option>
            <option value="psychology" <?= $titulo['tipo'] == 'psychology' ? 'selected' : '' ?>>Psychology</option>
            <option value="mod_cook" <?= $titulo['tipo'] == 'mod_cook' ? 'selected' : '' ?>>Modern Cooking</option>
            <option value="trad_cook" <?= $titulo['tipo'] == 'trad_cook' ? 'selected' : '' ?>>Traditional Cooking</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control" value="<?= $titulo['precio'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de Publicación</label>
        <input type="date" name="fecha_pub" class="form-control" value="<?= $titulo['fecha_pub'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Publicador (ID)</label>
        <input type="text" name="id_pub" class="form-control" maxlength="4" value="<?= $titulo['id_pub'] ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>