<?php
require_once __DIR__ . '/../config/database.php';

class Evento {
    private $conn;
    private $table = 'reservas_eventos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function crear($organizador, $tipo, $fecha, $invitados, $descripcion = '') {
        $query = "INSERT INTO " . $this->table . " (nombre_organizador, tipo_evento, fecha_evento, num_invitados, descripcion, estado) VALUES (:organizador, :tipo, :fecha, :invitados, :descripcion, 'pendiente')";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':organizador' => $organizador,
            ':tipo' => $tipo,
            ':fecha' => $fecha,
            ':invitados' => $invitados,
            ':descripcion' => $descripcion
        ]);
    }

    public function crearAutorizado($organizador, $tipo, $fecha, $invitados, $descripcion = '') {
        $query = "INSERT INTO " . $this->table . " (nombre_organizador, tipo_evento, fecha_evento, num_invitados, descripcion, estado) VALUES (:organizador, :tipo, :fecha, :invitados, :descripcion, 'autorizado')";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':organizador' => $organizador,
            ':tipo' => $tipo,
            ':fecha' => $fecha,
            ':invitados' => $invitados,
            ':descripcion' => $descripcion
        ]);
    }

    public function obtenerTodas() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY FIELD(estado, 'pendiente', 'autorizado', 'rechazado'), id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerAutorizadas() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE estado = 'autorizado' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPendientes() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE estado = 'pendiente' ORDER BY fecha_evento ASC, id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function autorizar($id) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET estado = 'autorizado' WHERE id = :id AND estado = 'pendiente'");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function rechazar($id) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET estado = 'rechazado' WHERE id = :id AND estado = 'pendiente'");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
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

public function actualizar($id, $organizador, $tipo, $fecha, $invitados, $descripcion = '') {
    $sql = "UPDATE " . $this->table . " SET nombre_organizador = :org, tipo_evento = :tipo, fecha_evento = :fecha, num_invitados = :inv, descripcion = :descripcion WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        ':id' => $id,
        ':org' => $organizador,
        ':tipo' => $tipo,
        ':fecha' => $fecha,
        ':inv' => $invitados,
        ':descripcion' => $descripcion
    ]);
}

    public function obtenerInvitadosPorTipo() {
        $sql = "SELECT tipo_evento, COALESCE(SUM(num_invitados), 0) AS total_invitados
                FROM " . $this->table . "
                WHERE estado = 'autorizado'
                GROUP BY tipo_evento
                ORDER BY total_invitados DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerDesde($fechaInicio) {
        $sql = "SELECT * FROM " . $this->table . " WHERE estado = 'autorizado' AND creado_en >= :inicio ORDER BY creado_en DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':inicio' => $fechaInicio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        return $this->obtenerAutorizadas();
    }

    public function getOne($id) {
        return $this->obtenerPorId($id);
    }

    public function create($data) {
        $organizador = $data['nombre_organizador'] ?? '';
        $tipo        = $data['tipo_evento'] ?? '';
        $fecha       = $data['fecha_evento'] ?? '';
        $invitados   = $data['num_invitados'] ?? '';
        $descripcion = $data['descripcion'] ?? '';
        $sql = "INSERT INTO " . $this->table . " (nombre_organizador, tipo_evento, fecha_evento, num_invitados, descripcion, estado) VALUES (:organizador, :tipo, :fecha, :invitados, :descripcion, 'pendiente')";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':organizador' => $organizador,
            ':tipo'        => $tipo,
            ':fecha'       => $fecha,
            ':invitados'   => $invitados,
            ':descripcion' => $descripcion
        ]);
        $datos = $data;
        $datos['afectados'] = $stmt->rowCount();
        $datos['id'] = $this->conn->lastInsertId();
        return $datos;
    }

    public function update($id, $data) {
        $afectados = 0;
        if (is_numeric($id)) {
            $actual      = $this->obtenerPorId($id);
            $organizador = $data['nombre_organizador'] ?? $actual['nombre_organizador'] ?? '';
            $tipo        = $data['tipo_evento'] ?? $actual['tipo_evento'] ?? '';
            $fecha       = $data['fecha_evento'] ?? $actual['fecha_evento'] ?? '';
            $invitados   = $data['num_invitados'] ?? $actual['num_invitados'] ?? '';
            $descripcion = $data['descripcion'] ?? $actual['descripcion'] ?? '';
            $sql = "UPDATE " . $this->table . " SET nombre_organizador = :org, tipo_evento = :tipo, fecha_evento = :fecha, num_invitados = :inv, descripcion = :descripcion WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':org'         => $organizador,
                ':tipo'        => $tipo,
                ':fecha'       => $fecha,
                ':inv'         => $invitados,
                ':descripcion' => $descripcion,
                ':id'          => $id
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

