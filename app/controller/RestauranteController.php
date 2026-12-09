<?php
require_once __DIR__ . '/../models/Restaurante.php';
require_once __DIR__ . '/../models/Menu.php';

class RestauranteController {
    private $model;
    private $modelMenu;
    private $errores = [];
    private $datos_previos = [];

    public function __construct() {
        $this->model = new Restaurante();
        $this->modelMenu = new Menu();
    }

    public function index() {
        $platillos = $this->modelMenu->obtenerTodas();
        $errores = $this->errores;
        $datos_previos = $this->datos_previos;
        require_once __DIR__ . '/../view/restaurante.view.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = trim($_POST['nombre'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $fecha    = trim($_POST['fecha'] ?? '');
            $personas = trim($_POST['personas'] ?? '');

            // nombre ==========================================================
            if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
                $this->errores[] = 'El nombre debe tener entre 2 y 100 caracteres.';
            }

            // telefono ========================================================
            $patron = '/^[0-9\s()+-]{7,20}$/';
            if (!preg_match($patron, $telefono)) {
                $this->errores[] = 'El teléfono no es válido.';
            }

            // fecha ===========================================================
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) || $fecha < date('Y-m-d')) {
                $this->errores[] = 'La fecha de la reserva no es válida o ya pasó.';
            }

            // personas ========================================================
            if (!ctype_digit($personas) || $personas < 1 || $personas > 99) {
                $this->errores[] = 'El número de personas debe ser un entero entre 1 y 99.';
            }

            if (count($this->errores) > 0) {
                $this->datos_previos = $_POST;
                return $this->index();
            }

            $this->model->crear($nombre, $telefono, $fecha, (int)$personas);
            header('Location: /restaurante?ok=1');
            exit;
        }

        header('Location: /restaurante');
        exit;
    }
}