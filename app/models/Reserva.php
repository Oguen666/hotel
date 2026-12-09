<?php
require_once __DIR__ . '/../config/database.php';

class Reserva {
    private $conn;
    private $table = 'reservas_hotel';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function crear($nombre, $correo, $habitacion, $fecha_entrada) {
        $query = "INSERT INTO " . $this->table . " (nombre, correo, habitacion, fecha_entrada) VALUES (:nombre, :correo, :habitacion, :fecha_entrada)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':habitacion' => $habitacion,
            ':fecha_entrada' => $fecha_entrada
        ]);
    }

    public function crearPendiente($nombre, $correo, $habitacion, $habitacion_id, $fecha_entrada, $fecha_salida, $precio_noche, $noches, $total, $moneda) {
        $query = "INSERT INTO " . $this->table . "
                  (nombre, correo, habitacion, habitacion_id, fecha_entrada, fecha_salida, precio_noche, noches, total, moneda, estado_pago)
                  VALUES
                  (:nombre, :correo, :habitacion, :habitacion_id, :fecha_entrada, :fecha_salida, :precio_noche, :noches, :total, :moneda, 'pendiente')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':nombre'         => $nombre,
            ':correo'         => $correo,
            ':habitacion'     => $habitacion,
            ':habitacion_id'  => $habitacion_id,
            ':fecha_entrada'  => $fecha_entrada,
            ':fecha_salida'   => $fecha_salida,
            ':precio_noche'   => $precio_noche,
            ':noches'         => $noches,
            ':total'          => $total,
            ':moneda'         => $moneda,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function actualizarOrdenPaypal($id, $orden) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET paypal_order_id = :orden WHERE id = :id");
        return $stmt->execute([':id' => $id, ':orden' => $orden]);
    }

    public function obtenerPorPaypalOrder($orden) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE paypal_order_id = :orden LIMIT 1");
        $stmt->execute([':orden' => $orden]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function marcarPagado($id, $captura, $pagado_en) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . "
            SET estado_pago = 'pagado', paypal_capture_id = :captura, pagado_en = :pagado_en
            WHERE id = :id AND estado_pago = 'pendiente'");
        $stmt->execute([
            ':id'        => $id,
            ':captura'   => $captura,
            ':pagado_en' => $pagado_en,
        ]);
        return $stmt->rowCount() > 0;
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

public function actualizar($id, $nombre, $correo, $habitacion, $fecha) {
    $sql = "UPDATE " . $this->table . " SET nombre = :nombre, correo = :correo, habitacion = :habitacion, fecha_entrada = :fecha WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
        ':id' => $id,
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':habitacion' => $habitacion,
        ':fecha' => $fecha
    ]);
}

    public function obtenerPorHabitacion() {
        $sql = "SELECT habitacion, COUNT(*) AS total
                FROM " . $this->table . "
                GROUP BY habitacion
                ORDER BY total DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerConIngresoEstimado() {
        $sql = "SELECT r.*, COALESCE(r.total, h.precio, 0) AS ingreso_estimado
                FROM " . $this->table . " r
                LEFT JOIN habitaciones h ON h.nombre LIKE CONCAT('%', r.habitacion, '%')
                ORDER BY r.id DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerDesde($fechaInicio) {
        $sql = "SELECT r.*, COALESCE(r.total, h.precio, 0) AS ingreso_estimado
                FROM " . $this->table . " r
                LEFT JOIN habitaciones h ON h.nombre LIKE CONCAT('%', r.habitacion, '%')
                WHERE r.creado_en >= :inicio
                ORDER BY r.creado_en DESC";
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
        $nombre        = $data['nombre'] ?? '';
        $correo        = $data['correo'] ?? '';
        $habitacion    = $data['habitacion'] ?? '';
        $fecha_entrada = $data['fecha_entrada'] ?? '';
        $sql = "INSERT INTO " . $this->table . " (nombre, correo, habitacion, fecha_entrada) VALUES (:nombre, :correo, :habitacion, :fecha_entrada)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nombre'        => $nombre,
            ':correo'        => $correo,
            ':habitacion'    => $habitacion,
            ':fecha_entrada' => $fecha_entrada
        ]);
        $datos = $data;
        $datos['afectados'] = $stmt->rowCount();
        $datos['id'] = $this->conn->lastInsertId();
        return $datos;
    }

    public function update($id, $data) {
        $afectados = 0;
        if (is_numeric($id)) {
            $actual        = $this->obtenerPorId($id);
            $nombre        = $data['nombre'] ?? $actual['nombre'] ?? '';
            $correo        = $data['correo'] ?? $actual['correo'] ?? '';
            $habitacion    = $data['habitacion'] ?? $actual['habitacion'] ?? '';
            $fecha_entrada = $data['fecha_entrada'] ?? $actual['fecha_entrada'] ?? '';
            $sql = "UPDATE " . $this->table . " SET nombre = :nombre, correo = :correo, habitacion = :habitacion, fecha_entrada = :fecha_entrada WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nombre'        => $nombre,
                ':correo'        => $correo,
                ':habitacion'    => $habitacion,
                ':fecha_entrada' => $fecha_entrada,
                ':id'            => $id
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