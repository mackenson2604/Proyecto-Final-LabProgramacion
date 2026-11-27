<?php
class Tienda {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM tiendas");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($datos) {
        $stmt = $this->db->prepare("INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $datos['id_tienda'],
            $datos['nombre_tienda'],
            $datos['direcc_tienda'],
            $datos['ciudad'],
            $datos['estado'],
            $datos['pais'] ?? 'USA', 
            $datos['cod_postal'],
            $datos['terminos'] ?? 'Net 30'
        ]);
    }

    public function update($id, $datos) {
        $stmt = $this->db->prepare("UPDATE tiendas SET nombre_tienda = ?, direcc_tienda = ?, ciudad = ?, estado = ?, pais = ?, cod_postal = ?, terminos = ? WHERE id_tienda = ?");
        return $stmt->execute([
            $datos['nombre_tienda'],
            $datos['direcc_tienda'],
            $datos['ciudad'],
            $datos['estado'],
            $datos['pais'],
            $datos['cod_postal'],
            $datos['terminos'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = ?");
        return $stmt->execute([$id]);
    }
}
?>