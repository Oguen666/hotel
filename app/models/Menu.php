<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/imagenes.php';

class Menu {
    private $conn;
    private $table = 'menu_restaurante';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function crear($nombre, $descripcion, $categoria, $precio, $imagen) {
        $query = "INSERT INTO " . $this->table . " (nombre, descripcion, categoria, precio, imagen) VALUES (:nombre, :descripcion, :categoria, :precio, :imagen)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':categoria'   => $categoria,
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

    public function actualizar($id, $nombre, $descripcion, $categoria, $precio, $imagen) {
        $sql = "UPDATE " . $this->table . " SET nombre = :nombre, descripcion = :descripcion, categoria = :categoria, precio = :precio, imagen = :imagen WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':categoria'   => $categoria,
            ':precio'      => $precio,
            ':imagen'      => $imagen
        ]);
    }

    public function obtenerPorCategoria() {
        $sql = "SELECT categoria, COUNT(*) AS total
                FROM " . $this->table . "
                GROUP BY categoria
                ORDER BY total DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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
        $categoria   = $data['categoria'] ?? '';
        $precio      = $data['precio'] ?? '';
        $imagen      = $this->resolverImagen($data, '/images/comida.jpg');
        $sql = "INSERT INTO " . $this->table . " (nombre, descripcion, categoria, precio, imagen) VALUES (:nombre, :descripcion, :categoria, :precio, :imagen)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':categoria'   => $categoria,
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
            $categoria   = $data['categoria'] ?? $actual['categoria'] ?? '';
            $precio      = $data['precio'] ?? $actual['precio'] ?? '';
            $imagen      = $this->resolverImagen($data, $actual['imagen'] ?? '');
            $sql = "UPDATE " . $this->table . " SET nombre = :nombre, descripcion = :descripcion, categoria = :categoria, precio = :precio, imagen = :imagen WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nombre'      => $nombre,
                ':descripcion' => $descripcion,
                ':categoria'   => $categoria,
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