<?php
require_once __DIR__ . '/../config/database.php';

class Restaurante {
    private $conn;
    private $table = 'reservas_restaurante';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function crear($nombre, $telefono, $fecha, $personas) {
        $query = "INSERT INTO " . $this->table . " (nombre, telefono, fecha, personas) VALUES (:nombre, :telefono, :fecha, :personas)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':telefono' => $telefono,
            ':fecha' => $fecha,
            ':personas' => $personas
        ]);
    }

    public function obtenerTodas() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminar($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
    public function obtenerPorId($id) {
    $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function actualizar($id, $nombre, $telefono, $fecha, $personas) {
    $sql = "UPDATE " . $this->table . " SET nombre = :nombre, telefono = :telefono, fecha = :fecha, personas = :personas WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        ':id' => $id,
        ':nombre' => $nombre,
        ':telefono' => $telefono,
        ':fecha' => $fecha,
        ':personas' => $personas
    ]);
}

    public function obtenerDesde($fechaInicio) {
        $sql = "SELECT * FROM " . $this->table . " WHERE creado_en >= :inicio ORDER BY creado_en DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':inicio' => $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        return $this->obtenerTodas();
    }

    public function getOne($id) {
        return $this->obtenerPorId($id);
    }

    public function create($data) {
        $nombre   = $data['nombre'] ?? '';
        $telefono = $data['telefono'] ?? '';
        $fecha    = $data['fecha'] ?? '';
        $personas = $data['personas'] ?? '';
        $sql = "INSERT INTO " . $this->table . " (nombre, telefono, fecha, personas) VALUES (:nombre, :telefono, :fecha, :personas)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nombre'   => $nombre,
            ':telefono' => $telefono,
            ':fecha'    => $fecha,
            ':personas' => $personas
        ]);
        $datos = $data;
        $datos['afectados'] = $stmt->rowCount();
        $datos['id'] = $this->conn->lastInsertId();
        return $datos;
    }

    public function update($id, $data) {
        $afectados = 0;
        if (is_numeric($id)) {
            $actual   = $this->obtenerPorId($id);
            $nombre   = $data['nombre'] ?? $actual['nombre'] ?? '';
            $telefono = $data['telefono'] ?? $actual['telefono'] ?? '';
            $fecha    = $data['fecha'] ?? $actual['fecha'] ?? '';
            $personas = $data['personas'] ?? $actual['personas'] ?? '';
            $sql = "UPDATE " . $this->table . " SET nombre = :nombre, telefono = :telefono, fecha = :fecha, personas = :personas WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nombre'   => $nombre,
                ':telefono' => $telefono,
                ':fecha'    => $fecha,
                ':personas' => $personas,
                ':id'       => $id
            ]);
            $afectados = $stmt->rowCount();
        }
        return $afectados;
    }

    public function delete($id) {
        $afectados = 0;
        if (is_numeric($id)) {
            $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $afectados = $stmt->rowCount();
        }
        return $afectados;
    }
}