<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = $_POST['id'] ?? null;

if ($id) {
    $tituloModel->delete($id);
}

$base_url = (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) ? '/bookmanager' : ''; 
header("Location: " . $base_url . "/views/titulos/index.php");
exit;
?>