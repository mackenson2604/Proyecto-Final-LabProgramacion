<?php

class Publicador {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores WHERE id_pub = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>