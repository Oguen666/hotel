<?php
require_once __DIR__ . '/../app/controller/ReservacionesController.php';
require_once __DIR__ . '/../app/controller/RestauranteController.php';
require_once __DIR__ . '/../app/controller/EventoController.php';
require_once __DIR__ . '/../app/controller/HabitacionController.php';
require_once __DIR__ . '/../app/controller/MenuController.php';
require_once __DIR__ . '/../app/controller/AdminController.php';
require_once __DIR__ . '/../app/controller/AuthController.php';

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$reservacionesCtrl = new ReservacionesController();
$restauranteCtrl   = new RestauranteController();
$eventoCtrl        = new EventoController();
$habitacionCtrl    = new HabitacionController();
$menuCtrl          = new MenuController();
$adminCtrl         = new AdminController();
$authCtrl          = new AuthController();

switch ($request) {
    // clientes ==========================================================
    case '/':
    case '/index':
        require_once __DIR__ . '/../app/view/index.view.php';
        break;

    case '/reservacion':
        $reservacionesCtrl->index();
        break;
    case '/reservacion/guardar':
        $reservacionesCtrl->guardar();
        break;
    case '/reservacion/pago':
        $reservacionesCtrl->pago();
        break;
    case '/reservacion/paypal/capturar':
        $reservacionesCtrl->capturarPaypal();
        break;

    case '/aviso-legal':
    case '/legal':
        require_once __DIR__ . '/../app/view/legal.view.php';
        break;

    case '/restaurante':
        $restauranteCtrl->index();
        break;
    case '/restaurante/guardar':
        $restauranteCtrl->guardar();
        break;

    case '/eventos':
        $eventoCtrl->index();
        break;

    case '/habitaciones':
        $habitacionCtrl->index();
        break;
    case '/habitaciones/nueva':
        $habitacionCtrl->nuevo();
        break;
    case '/habitaciones/guardar':
        $habitacionCtrl->guardar();
        break;

    case '/menu/nueva':
        $menuCtrl->nuevo();
        break;
    case '/menu/guardar':
        $menuCtrl->guardar();
        break;

    // auth ============================================================================
    case '/login':
        $authCtrl->login();
        break;
    case '/login/validar':
        $authCtrl->validar();
        break;
    case '/logout':
        $authCtrl->logout();
        break;
    case '/recuperar':
        $authCtrl->recuperar();
        break;
    case '/restablecer':
        $authCtrl->restablecer();
        break;

    // admin ===========================================================================
    case '/admin':
        $adminCtrl->index();
        break;
    case '/admin/eliminar':
        $adminCtrl->eliminar();
        break;
    case '/admin/editar':
        $adminCtrl->editar();
        break;
    case '/admin/actualizar':
        $adminCtrl->actualizar();
        break;
    case '/admin/eventos':
        $adminCtrl->solicitudesEventos();
        break;
    case '/admin/eventos/guardar':
        $adminCtrl->guardarEvento();
        break;
    case '/admin/eventos/autorizar':
        $adminCtrl->autorizarEvento();
        break;
    case '/admin/eventos/rechazar':
        $adminCtrl->rechazarEvento();
        break;
    case '/admin/pdf':
        $adminCtrl->pdf();
        break;
    case '/admin/exportar-excel':
        $adminCtrl->exportarExcel();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 - Página no encontrada</h1>";
        break;
}