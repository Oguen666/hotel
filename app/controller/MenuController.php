<?php
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/imagenes.php';

class MenuController {
    private $model;
    private $modelUsuario;
    private $errores = [];
    private $datos_previos = [];

    public function __construct() {
        $this->model        = new Menu();
        $this->modelUsuario = new Usuario();
    }

    public function nuevo() {
        $this->modelUsuario->checarSesion();
        $errores = $this->errores;
        $datos_previos = $this->datos_previos;
        require_once __DIR__ . '/../view/nueva_menu.view.php';
    }

    public function guardar() {
        $this->modelUsuario->checarSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre      = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $categoria   = trim($_POST['categoria'] ?? '');
            $precio      = trim($_POST['precio'] ?? '');
            $imagen      = $_FILES['imagen'] ?? null;

            $categorias = ['Desayuno', 'Comida', 'Bebida'];

            // nombre ==========================================================
            if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
                $this->errores[] = 'El nombre debe tener entre 2 y 100 caracteres.';
            }

            // descripcion =====================================================
            if (mb_strlen($descripcion) < 2 || mb_strlen($descripcion) > 255) {
                $this->errores[] = 'La descripción debe tener entre 2 y 255 caracteres.';
            }

            // categoria =======================================================
            if (!in_array($categoria, $categorias)) {
                $this->errores[] = 'Selecciona una categoría válida.';
            }

            // precio ==========================================================
            $patron = '/^\d+(\.\d{1,2})?$/';
            if (!preg_match($patron, $precio) || $precio <= 0) {
                $this->errores[] = 'Ingresa un precio válido mayor a 0.';
            }

            // imagen ==========================================================
            $ruta_imagen = $imagen ? subirImagen($imagen) : false;
            if (!$ruta_imagen) {
                $this->errores[] = 'Sube una imagen válida (jpg, png, webp o gif, máximo 5 MB).';
            }

            if (count($this->errores) > 0) {
                $this->datos_previos = $_POST;
                return $this->nuevo();
            }

            $this->model->crear($nombre, $descripcion, $categoria, $precio, $ruta_imagen);
            header('Location: /admin');
            exit;
        }

        header('Location: /admin');
        exit;
    }
}