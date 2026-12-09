<?php
require_once __DIR__ . '/../config/database.php';

class Rol {
    private $conn;
    private $table = 'roles';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function obtenerTodas() {
        $sql = "SELECT r.id, r.rol, GROUP_CONCAT(p.permiso SEPARATOR ', ') AS permisos
                FROM " . $this->table . " r
                LEFT JOIN rol_permiso rp ON rp.id_rol = r.id
                LEFT JOIN permisos p ON p.id = rp.id_permiso
                GROUP BY r.id, r.rol
                ORDER BY r.id ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($rol, $permisos_ids = []) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (rol) VALUES (:rol)");
        $stmt->execute([':rol' => $rol]);
        $id_rol = $this->conn->lastInsertId();
        $this->asignarPermisos($id_rol, $permisos_ids);
        return $id_rol;
    }

    public function actualizar($id, $rol, $permisos_ids = []) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET rol = :rol WHERE id = :id");
        $stmt->execute([':id' => $id, ':rol' => $rol]);
        $this->asignarPermisos($id, $permisos_ids);
        return true;
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM rol_permiso WHERE id_rol = :id");
        $stmt->execute([':id' => $id]);

        $stmt = $this->conn->prepare("DELETE FROM usuario_rol WHERE id_rol = :id");
        $stmt->execute([':id' => $id]);

        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function obtenerPermisos($id_rol) {
        $sql = "SELECT p.id, p.permiso FROM permisos p
                JOIN rol_permiso rp ON p.id = rp.id_permiso
                WHERE rp.id_rol = :id_rol";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_rol' => $id_rol]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignarPermisos($id_rol, $permisos_ids = []) {
        $stmt = $this->conn->prepare("DELETE FROM rol_permiso WHERE id_rol = :id_rol");
        $stmt->execute([':id_rol' => $id_rol]);

        if (!empty($permisos_ids)) {
            $stmt = $this->conn->prepare("INSERT INTO rol_permiso (id_rol, id_permiso) VALUES (:id_rol, :id_permiso)");
            foreach ($permisos_ids as $id_permiso) {
                if (is_numeric($id_permiso)) {
                    $stmt->execute([
                        ':id_rol'     => $id_rol,
                        ':id_permiso' => $id_permiso
                    ]);
                }
            }
        }
        return true;
    }
}
