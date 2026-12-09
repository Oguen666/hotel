<?php
require_once __DIR__ . '/../config/database.php';

class Permiso {
    private $conn;
    private $table = 'permisos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function obtenerTodas() {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY id ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($permiso) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (permiso) VALUES (:permiso)");
        return $stmt->execute([':permiso' => $permiso]);
    }

    public function actualizar($id, $permiso) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET permiso = :permiso WHERE id = :id");
        return $stmt->execute([':id' => $id, ':permiso' => $permiso]);
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM rol_permiso WHERE id_permiso = :id");
        $stmt->execute([':id' => $id]);

        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
