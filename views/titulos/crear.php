<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../models/Publicador.php'; 

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$publicadorModel = new Publicador($db);


$publicadores = $publicadorModel->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloModel->create($_POST);
    header("Location: index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h2>Nuevo Título</h2>
<form method="POST" class="w-50">
    
    
    <div class="mb-3">
        <label class="form-label">ID del Título (Código)</label>
        <input type="text" name="id_titulo" class="form-control" required placeholder="Ej: BU1032">
        <small class="text-muted">Debe ser un código único.</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Título del Libro</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select" required>
            <option value="business">Business</option>
            <option value="psychology">Psychology</option>
            <option value="mod_cook">Modern Cooking</option>
            <option value="trad_cook">Traditional Cooking</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de Publicación</label>
        <input type="date" name="fecha_pub" class="form-control" required>
    </div>
    
   
    <div class="mb-3">
        <label class="form-label">Publicador (Editorial)</label>
        <select name="id_pub" class="form-select" required>
            <option value="">Seleccione un publicador...</option>
            <?php foreach ($publicadores as $pub): ?>
                <option value="<?= $pub['id_pub'] ?>"><?= $pub['nombre_pub'] ?> (ID: <?= $pub['id_pub'] ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . '/../../includes/footer.php'; ?>