<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $conn;
    private $table = 'usuarios';

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($correo, $contrasena) {
        if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $hash = md5($contrasena);
            $sql = "SELECT * FROM " . $this->table . " WHERE correo = :correo AND contrasena = :contrasena";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':correo'     => $correo,
                ':contrasena' => $hash
            ]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario) {
                $_SESSION['id_usuario'] = $usuario['id'];
                $_SESSION['nombre']     = $usuario['nombre'];
                $_SESSION['correo']     = $usuario['correo'];
                $_SESSION['logueado']   = true;
                $_SESSION['roles']      = $this->getRoles($correo);
                $_SESSION['permisos']   = $this->getPermisos($correo);
                return true;
            }
        }
        $this->logout();
        return false;
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['id_usuario'], $_SESSION['nombre'], $_SESSION['correo'], $_SESSION['logueado'], $_SESSION['roles'], $_SESSION['permisos']);
        session_destroy();
    }

    public function getRoles($correo) {
        $sql = "SELECT r.rol FROM roles r
                JOIN usuario_rol ur ON r.id = ur.id_rol
                JOIN usuarios u ON ur.id_usuario = u.id
                WHERE u.correo = :correo";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'rol');
    }

    public function getPermisos($correo) {
        $sql = "SELECT DISTINCT p.permiso FROM permisos p
                JOIN rol_permiso rp ON p.id = rp.id_permiso
                JOIN roles r ON rp.id_rol = r.id
                JOIN usuario_rol ur ON r.id = ur.id_rol
                JOIN usuarios u ON ur.id_usuario = u.id
                WHERE u.correo = :correo";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'permiso');
    }

    public function estaLogueado() {
        return !empty($_SESSION['logueado']);
    }

    public function tieneRol($rol) {
        return isset($_SESSION['roles']) && in_array($rol, $_SESSION['roles']);
    }

    public function tienePermiso($permiso) {
        return isset($_SESSION['permisos']) && in_array($permiso, $_SESSION['permisos']);
    }

    public function checarSesion() {
        if (!$this->estaLogueado()) {
            header('Location: /login?error=sesion');
            exit;
        }
    }

    public function checarRol($rol) {
        if (!$this->estaLogueado() || !$this->tieneRol($rol)) {
            header('Location: /login?error=rol');
            exit;
        }
    }

    public function obtenerTodas() {
        $sql = "SELECT u.id, u.nombre, u.correo, u.creado_en, r.id AS id_rol, r.rol
                FROM " . $this->table . " u
                LEFT JOIN usuario_rol ur ON ur.id_usuario = u.id
                LEFT JOIN roles r ON r.id = ur.id_rol
                ORDER BY u.id DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT u.id, u.nombre, u.correo, ur.id_rol
                FROM " . $this->table . " u
                LEFT JOIN usuario_rol ur ON ur.id_usuario = u.id
                WHERE u.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $correo, $contrasena, $id_rol = null) {
        $sql = "INSERT INTO " . $this->table . " (nombre, correo, contrasena) VALUES (:nombre, :correo, :contrasena)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nombre'     => $nombre,
            ':correo'     => $correo,
            ':contrasena' => md5($contrasena)
        ]);
        $id_usuario = $this->conn->lastInsertId();
        $this->setRol($id_usuario, $id_rol);

        $contenido = 'Bienvenido a Gran Hotel Campestre<br>Usuario: ' . $correo . '<br>Contraseña: ' . $contrasena;
        $this->enviarCorreo([$correo], 'Bienvenido a Gran Hotel Campestre', $contenido);

        return $id_usuario;
    }

    public function actualizar($id, $nombre, $correo, $contrasena = '', $id_rol = null) {
        if (!empty($contrasena)) {
            $sql = "UPDATE " . $this->table . " SET nombre = :nombre, correo = :correo, contrasena = :contrasena WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id'         => $id,
                ':nombre'     => $nombre,
                ':correo'     => $correo,
                ':contrasena' => md5($contrasena)
            ]);
        } else {
            $sql = "UPDATE " . $this->table . " SET nombre = :nombre, correo = :correo WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id'     => $id,
                ':nombre' => $nombre,
                ':correo' => $correo
            ]);
        }
        $this->setRol($id, $id_rol);
        return true;
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM usuario_rol WHERE id_usuario = :id");
        $stmt->execute([':id' => $id]);

        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function setRol($id_usuario, $id_rol) {
        $stmt = $this->conn->prepare("DELETE FROM usuario_rol WHERE id_usuario = :id");
        $stmt->execute([':id' => $id_usuario]);

        if (!empty($id_rol) && is_numeric($id_rol)) {
            $stmt = $this->conn->prepare("INSERT INTO usuario_rol (id_usuario, id_rol) VALUES (:u, :r)");
            $stmt->execute([
                ':u' => $id_usuario,
                ':r' => $id_rol
            ]);
        }
    }

    public function generarToken($correo) {
        $stmt = $this->conn->prepare("SELECT id FROM " . $this->table . " WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$usuario) {
            return false;
        }
        $token = md5(CLAVE_TOKEN . $correo . time());
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET token = :token WHERE id = :id");
        $stmt->execute([
            ':token' => $token,
            ':id'    => $usuario['id']
        ]);
        return $token;
    }

    public function recuperarContrasena($correo) {
        $token = $this->generarToken($correo);
        if (!$token) {
            return false;
        }
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
        $enlace = 'http://' . $host . '/restablecer?correo=' . urlencode($correo) . '&token=' . urlencode($token);
        $contenido = '<h1>Has solicitado un cambio de contraseña</h1>'
            . '<p>Su correo electrónico ha sido procesado y ha sido validado.<br>'
            . 'Haga clic en el siguiente enlace para cambiar su contraseña: '
            . '<a href="' . $enlace . '">Restablecer contraseña</a></p>';
        return $this->enviarCorreo([$correo], 'Recuperación de contraseña - Gran Hotel Campestre', $contenido);
    }

    public function enviarCorreo($destinatarios, $asunto, $contenido, $adjuntos = []) {
        require_once __DIR__ . '/../../vendor/autoload.php';
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->Host = SMTP_HOST;
        $mail->Port = SMTP_PORT;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASS;
        $mail->CharSet = 'UTF-8';
        foreach ($destinatarios as $destinatario) {
            $mail->addAddress($destinatario);
        }
        $mail->setFrom(SMTP_USERNAME, 'Gran Hotel Campestre');
        $mail->Subject = $asunto;
        $mail->msgHTML($contenido);
        foreach ($adjuntos as $adjunto) {
            $ruta = $adjunto['ruta'] ?? '';
            $nombre = $adjunto['nombre'] ?? '';
            $contenidoAdjunto = $adjunto['contenido'] ?? null;
            if ($contenidoAdjunto !== null && $nombre !== '') {
                $mail->addStringAttachment($contenidoAdjunto, $nombre);
            } elseif ($ruta !== '') {
                $mail->addAttachment($ruta, $nombre);
            }
        }

        if (!$mail->send()) {
            return false;
        }
        return true;
    }

    public function validarToken($token, $correo = null) {
        if (empty($token)) {
            return false;
        }
        if (!empty($correo)) {
            $stmt = $this->conn->prepare("SELECT id, correo FROM " . $this->table . " WHERE token = :token AND correo = :correo");
            $stmt->execute([':token' => $token, ':correo' => $correo]);
        } else {
            $stmt = $this->conn->prepare("SELECT id, correo FROM " . $this->table . " WHERE token = :token");
            $stmt->execute([':token' => $token]);
        }
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function restablecerContrasena($token, $nuevaContrasena, $correo = null) {
        $usuario = $this->validarToken($token, $correo);
        if (!$usuario || empty($nuevaContrasena)) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET contrasena = :contrasena, token = NULL WHERE id = :id");
        return $stmt->execute([
            ':contrasena' => md5($nuevaContrasena),
            ':id'         => $usuario['id']
        ]);
    }
}
