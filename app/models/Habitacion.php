<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/imagenes.php';

class Habitacion {
    private $conn;
    private $table = 'habitaciones';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function crear($nombre, $descripcion, $capacidad, $precio, $imagen) {
        $query = "INSERT INTO " . $this->table . " (nombre, descripcion, capacidad, precio, imagen) VALUES (:nombre, :descripcion, :capacidad, :precio, :imagen)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':capacidad'   => $capacidad,
            ':precio'      => $precio,
            ':imagen'      => $imagen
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

    public function actualizar($id, $nombre, $descripcion, $capacidad, $precio, $imagen) {
        $sql = "UPDATE " . $this->table . " SET nombre = :nombre, descripcion = :descripcion, capacidad = :capacidad, precio = :precio, imagen = :imagen WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':capacidad'   => $capacidad,
            ':precio'      => $precio,
            ':imagen'      => $imagen
        ]);
    }

    public function obtenerPrecioPorNombreReserva($nombreReserva) {
        $stmt = $this->conn->prepare("SELECT precio FROM " . $this->table . " WHERE nombre LIKE :nombre LIMIT 1");
        $stmt->execute([':nombre' => '%' . $nombreReserva . '%']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (float)$row['precio'] : 0.0;
    }

    public function obtenerPorNombreExacto($nombre) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE LOWER(nombre) = LOWER(:nombre) LIMIT 1");
        $stmt->execute([':nombre' => $nombre]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        return $this->obtenerTodas();
    }

    public function getOne($id) {
        return $this->obtenerPorId($id);
    }

    public function create($data) {
        $nombre      = $data['nombre'] ?? '';
        $descripcion = $data['descripcion'] ?? '';
        $capacidad   = $data['capacidad'] ?? '';
        $precio      = $data['precio'] ?? '';
        $imagen      = $this->resolverImagen($data, '');
        $sql = "INSERT INTO " . $this->table . " (nombre, descripcion, capacidad, precio, imagen) VALUES (:nombre, :descripcion, :capacidad, :precio, :imagen)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':capacidad'   => $capacidad,
            ':precio'      => $precio,
            ':imagen'      => $imagen
        ]);
        $datos = $data;
        $datos['imagen'] = $imagen;
        $datos['afectados'] = $stmt->rowCount();
        $datos['id'] = $this->conn->lastInsertId();
        return $datos;
    }

    public function update($id, $data) {
        $afectados = 0;
        if (is_numeric($id)) {
            $actual      = $this->obtenerPorId($id);
            $nombre      = $data['nombre'] ?? $actual['nombre'] ?? '';
            $descripcion = $data['descripcion'] ?? $actual['descripcion'] ?? '';
            $capacidad   = $data['capacidad'] ?? $actual['capacidad'] ?? '';
            $precio      = $data['precio'] ?? $actual['precio'] ?? '';
            $imagen      = $this->resolverImagen($data, $actual['imagen'] ?? '');
            $sql = "UPDATE " . $this->table . " SET nombre = :nombre, descripcion = :descripcion, capacidad = :capacidad, precio = :precio, imagen = :imagen WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nombre'      => $nombre,
                ':descripcion' => $descripcion,
                ':capacidad'   => $capacidad,
                ':precio'      => $precio,
                ':imagen'      => $imagen,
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

    private function resolverImagen($data, $actual) {
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $nueva = subirImagen($_FILES['imagen']);
            if ($nueva) {
                return $nueva;
            }
        }
        if (isset($data['imagen']) && is_string($data['imagen']) && trim($data['imagen']) !== '') {
            return trim($data['imagen']);
        }
        return $actual;
    }
}