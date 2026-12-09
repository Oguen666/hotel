<?php
if (!defined('CLAVE_TOKEN')) {
    define('CLAVE_TOKEN', getenv('CLAVE_TOKEN') ?: 'cambia-esta-clave');
}
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
    define('SMTP_PORT', getenv('SMTP_PORT') ?: '465');
    define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');
    define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
}
if (!defined('INGRESO_RESTAURANTE_POR_PERSONA')) {
    define('INGRESO_RESTAURANTE_POR_PERSONA', 250.00);
    define('INGRESO_EVENTO_POR_INVITADO', 400.00);
}

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;

    public function __construct() {
        $this->host = getenv('DB_HOST') ?: 'mariadb';
        $this->db_name = getenv('DB_NAME') ?: 'hotel_campestre';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: 'rootpassword';
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }
        return $this->conn;
    }
}
