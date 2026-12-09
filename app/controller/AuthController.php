<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function login() {
        $alerta = null;

        if (isset($_GET['error'])) {
            if ($_GET['error'] === 'rol') {
                $alerta = [
                    'tipo'    => 'danger',
                    'mensaje' => 'No tienes el rol para acceder a esta sección, inicia sesión con una cuenta de Administrador.'
                ];
            } elseif ($_GET['error'] === 'sesion') {
                $alerta = [
                    'tipo'    => 'warning',
                    'mensaje' => 'Debes iniciar sesión para acceder a esta sección.'
                ];
            }
        } elseif (isset($_GET['logout'])) {
            $alerta = [
                'tipo'    => 'success',
                'mensaje' => 'Sesión cerrada correctamente.'
            ];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo     = trim($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';

            if ($this->model->login($correo, $contrasena)) {
                if ($this->model->tieneRol('Administrador')) {
                    header('Location: /admin');
                } elseif ($this->model->tieneRol('Empleado')) {
                    header('Location: /admin/eventos');
                } else {
                    header('Location: /habitaciones/nueva');
                }
                exit;
            }

            $alerta = [
                'tipo'    => 'danger',
                'mensaje' => 'Correo o contraseña incorrectos.'
            ];
        }

        require_once __DIR__ . '/../view/login.view.php';
    }

    public function validar() {
        $this->login();
    }

    public function logout() {
        $this->model->logout();
        header('Location: /login?logout=1');
        exit;
    }

    public function recuperar() {
        $alerta = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = trim($_POST['correo'] ?? '');
            if ($this->model->recuperarContrasena($correo)) {
                $alerta = [
                    'tipo'    => 'success',
                    'mensaje' => 'Se ha enviado un correo para restablecer tu contraseña.'
                ];
            } else {
                $alerta = [
                    'tipo'    => 'danger',
                    'mensaje' => 'El correo no está registrado o no se pudo enviar el mensaje.'
                ];
            }
        }

        require_once __DIR__ . '/../view/recuperar.view.php';
    }

    public function restablecer() {
        $alerta = null;
        $token  = $_POST['token'] ?? $_GET['token'] ?? '';
        $correo = $_POST['correo'] ?? $_GET['correo'] ?? '';

        if (!$this->model->validarToken($token, $correo)) {
            $alerta = [
                'tipo'    => 'danger',
                'mensaje' => 'El enlace de recuperación no es válido o ya fue utilizado.'
            ];
            require_once __DIR__ . '/../view/login.view.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contrasena = $_POST['contrasena'] ?? '';
            $confirmar  = $_POST['confirmar_contrasena'] ?? '';

            if ($contrasena === '' || $contrasena !== $confirmar) {
                $alerta = [
                    'tipo'    => 'danger',
                    'mensaje' => 'Las contraseñas no coinciden.'
                ];
                require_once __DIR__ . '/../view/restablecer.view.php';
                return;
            }

            if ($this->model->restablecerContrasena($token, $contrasena, $correo)) {
                $alerta = [
                    'tipo'    => 'success',
                    'mensaje' => 'Contraseña actualizada correctamente. Ya puedes iniciar sesión.'
                ];
                require_once __DIR__ . '/../view/login.view.php';
                return;
            }

            $alerta = [
                'tipo'    => 'danger',
                'mensaje' => 'No se pudo actualizar la contraseña.'
            ];
        }

        require_once __DIR__ . '/../view/restablecer.view.php';
    }
}
