<?php
class Titulo {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM titulos ORDER BY titulo ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($datos) {
        $stmt = $this->db->prepare("INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, fecha_pub, notas, contrato) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $datos['id_titulo'],
            $datos['titulo'],
            $datos['tipo'],
            $datos['id_pub'],
            $datos['precio'],
            $datos['fecha_pub'] . ' 12:00:00', // Agregamos hora para el datetime
            $datos['notas'] ?? '',             // Evitamos error de NOT NULL
            $datos['contrato'] ?? '1'          // Evitamos error de NOT NULL
        ]);
    }

    public function update($id, $datos) {
        $stmt = $this->db->prepare("UPDATE titulos SET titulo = ?, tipo = ?, id_pub = ?, precio = ?, fecha_pub = ?, notas = ?, contrato = ? WHERE id_titulo = ?");
        return $stmt->execute([
            $datos['titulo'],
            $datos['tipo'],
            $datos['id_pub'],
            $datos['precio'],
            $datos['fecha_pub'] . ' 12:00:00',
            $datos['notas'] ?? '',
            $datos['contrato'] ?? '1',
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = ?");
        return $stmt->execute([$id]);
    }
}
?>