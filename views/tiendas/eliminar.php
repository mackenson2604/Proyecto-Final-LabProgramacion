<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = $_POST['id'] ?? null;

if ($id) {
    $tiendaModel->delete($id);
}

$base_url = (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) ? '/bookmanager' : ''; 
header("Location: " . $base_url . "/views/tiendas/index.php");
exit;
?>