<?php
require_once __DIR__ . '/../models/Reserva.php';
require_once __DIR__ . '/../models/Restaurante.php';
require_once __DIR__ . '/../models/Evento.php';
require_once __DIR__ . '/../models/Habitacion.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Rol.php';
require_once __DIR__ . '/../models/Permiso.php';
require_once __DIR__ . '/../helpers/imagenes.php';
require_once __DIR__ . '/../helpers/pdf.php';
require_once __DIR__ . '/../helpers/excel.php';

class AdminController {
    private $modelHotel;
    private $modelRestaurante;
    private $modelEvento;
    private $modelHabitacion;
    private $modelMenu;
    private $modelUsuario;
    private $modelRol;
    private $modelPermiso;

    public function __construct() {
        $this->modelHotel       = new Reserva();
        $this->modelRestaurante = new Restaurante();
        $this->modelEvento      = new Evento();
        $this->modelHabitacion  = new Habitacion();
        $this->modelMenu        = new Menu();
        $this->modelUsuario     = new Usuario();
        $this->modelRol         = new Rol();
        $this->modelPermiso     = new Permiso();
    }

    public function index() {
        $this->modelUsuario->checarRol('Administrador');

        $reservas_hotel       = $this->modelHotel->obtenerTodas();
        $reservas_restaurante = $this->modelRestaurante->obtenerTodas();
        $reservas_eventos     = $this->modelEvento->obtenerTodas();
        $eventos_autorizados  = $this->modelEvento->obtenerAutorizadas();
        $eventosPendientes    = $this->modelEvento->obtenerPendientes();
        $habitaciones         = $this->modelHabitacion->obtenerTodas();
        $menu                 = $this->modelMenu->obtenerTodas();
        $usuarios             = $this->modelUsuario->obtenerTodas();
        $roles                = $this->modelRol->obtenerTodas();
        $permisos             = $this->modelPermiso->obtenerTodas();

        $datosHabitacion = $this->modelHotel->obtenerPorHabitacion();
        $datosEventos    = $this->modelEvento->obtenerInvitadosPorTipo();
        $datosMenu       = $this->modelMenu->obtenerPorCategoria();

        $totalReservasHotel       = count($reservas_hotel);
        $totalReservasRestaurante = count($reservas_restaurante);
        $totalReservasEventos     = count($eventos_autorizados);
        $totalReservaciones       = $totalReservasHotel + $totalReservasRestaurante + $totalReservasEventos;

        $totalPersonasRestaurante = array_sum(array_map('intval', array_column($reservas_restaurante, 'personas')));
        $totalInvitadosEventos    = array_sum(array_map('intval', array_column($eventos_autorizados, 'num_invitados')));
        $totalAsistentes          = $totalPersonasRestaurante + $totalInvitadosEventos;

        $totalHabitaciones        = count($habitaciones);
        $totalPlatillos           = count($menu);

        $eventosCalendario = [];
        foreach ($reservas_hotel as $r) {
            $eventosCalendario[] = [
                'title' => 'Hotel: ' . $r['nombre'] . ' (' . $r['habitacion'] . ')',
                'start' => date('Y-m-d', strtotime($r['fecha_entrada'])),
                'color' => '#7b1e1e'
            ];
        }
        foreach ($reservas_restaurante as $r) {
            $eventosCalendario[] = [
                'title' => 'Restaurante: ' . $r['nombre'] . ' (' . $r['personas'] . ' pers.)',
                'start' => date('Y-m-d', strtotime($r['fecha'])),
                'color' => '#198754'
            ];
        }
        foreach ($eventos_autorizados as $r) {
            $eventosCalendario[] = [
                'title' => 'Evento: ' . $r['nombre_organizador'] . ' (' . $r['tipo_evento'] . ')',
                'start' => date('Y-m-d', strtotime($r['fecha_evento'])),
                'color' => '#0d6efd'
            ];
        }
        $eventosCalendario = json_encode($eventosCalendario);

        $corteCaja = $this->calcularCorteCaja(12);
        [$eventoErrores, $eventoDatos] = $this->obtenerFormularioEvento();

        require_once __DIR__ . '/../view/admin/dashboard.view.php';
    }

    private function obtenerFormularioEvento() {
        $errores = $_SESSION['evento_errores'] ?? [];
        $datos = $_SESSION['evento_datos'] ?? [];
        unset($_SESSION['evento_errores'], $_SESSION['evento_datos']);
        return [$errores, $datos];
    }

    private function requerirRoles($roles) {
        if (!$this->modelUsuario->estaLogueado()) {
            header('Location: /login?error=sesion');
            exit;
        }

        foreach ($roles as $rol) {
            if ($this->modelUsuario->tieneRol($rol)) {
                return;
            }
        }

        header('Location: /login?error=rol');
        exit;
    }

    public function solicitudesEventos() {
        $this->requerirRoles(['Administrador', 'Empleado']);

        $pendientes  = $this->modelEvento->obtenerPendientes();
        $autorizados = $this->modelEvento->obtenerAutorizadas();
        [$eventoErrores, $eventoDatos] = $this->obtenerFormularioEvento();

        require_once __DIR__ . '/../view/admin/solicitudes_eventos.view.php';
    }

    public function guardarEvento() {
        $this->requerirRoles(['Administrador', 'Empleado']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin#eventos');
            exit;
        }

        $organizador = trim($_POST['nombre_organizador'] ?? '');
        $tipo        = trim($_POST['tipo_evento'] ?? '');
        $fecha       = trim($_POST['fecha_evento'] ?? '');
        $invitados   = trim($_POST['num_invitados'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $origen      = $_POST['origen'] ?? 'dashboard';
        $errores     = [];

        if (mb_strlen($organizador) < 2 || mb_strlen($organizador) > 100) {
            $errores[] = 'El nombre del organizador debe tener entre 2 y 100 caracteres.';
        }

        if (mb_strlen($tipo) < 2 || mb_strlen($tipo) > 50) {
            $errores[] = 'El tipo de evento debe tener entre 2 y 50 caracteres.';
        }

        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        $fechaValida = $fechaObj && $fechaObj->format('Y-m-d') === $fecha;
        if (!$fechaValida || $fecha < date('Y-m-d')) {
            $errores[] = 'La fecha del evento no es válida o ya pasó.';
        }

        if (!ctype_digit($invitados) || (int)$invitados < 1 || (int)$invitados > 1000) {
            $errores[] = 'El número de invitados debe ser un entero entre 1 y 1000.';
        }

        if (mb_strlen($descripcion) > 1000) {
            $errores[] = 'La descripción no debe superar los 1000 caracteres.';
        }

        $destino = $origen === 'solicitudes' ? '/admin/eventos' : '/admin';

        if (!empty($errores)) {
            $_SESSION['evento_errores'] = $errores;
            $_SESSION['evento_datos'] = [
                'nombre_organizador' => $organizador,
                'tipo_evento' => $tipo,
                'fecha_evento' => $fecha,
                'num_invitados' => $invitados,
                'descripcion' => $descripcion
            ];
            header('Location: ' . $destino . '?nuevo=1' . ($origen === 'solicitudes' ? '' : '#eventos'));
            exit;
        }

        $this->modelEvento->crearAutorizado($organizador, $tipo, $fecha, (int)$invitados, $descripcion);
        header('Location: ' . $destino . '?creado=1' . ($origen === 'solicitudes' ? '' : '#eventos'));
        exit;
    }

    public function autorizarEvento() {
        $this->requerirRoles(['Administrador', 'Empleado']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            if (ctype_digit((string)$id)) {
                $this->modelEvento->autorizar((int)$id);
            }
        }

        $origen = $_POST['origen'] ?? '';
        header('Location: ' . ($origen === 'dashboard' ? '/admin' : '/admin/eventos'));
        exit;
    }

    public function rechazarEvento() {
        $this->requerirRoles(['Administrador', 'Empleado']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            if (ctype_digit((string)$id)) {
                $this->modelEvento->rechazar((int)$id);
            }
        }

        $origen = $_POST['origen'] ?? '';
        header('Location: ' . ($origen === 'dashboard' ? '/admin' : '/admin/eventos'));
        exit;
    }

    public function eliminar() {
        $this->modelUsuario->checarRol('Administrador');

        $tabla = $_GET['tabla'] ?? '';
        $id    = $_GET['id'] ?? null;

        if ($id) {
            if ($tabla === 'hotel')       $this->modelHotel->eliminar($id);
            if ($tabla === 'restaurante') $this->modelRestaurante->eliminar($id);
            if ($tabla === 'evento')      $this->modelEvento->eliminar($id);
            if ($tabla === 'habitacion') {
                $registro = $this->modelHabitacion->obtenerPorId($id);
                $this->modelHabitacion->eliminar($id);
                borrarImagen($registro['imagen'] ?? '');
            }
            if ($tabla === 'menu') {
                $registro = $this->modelMenu->obtenerPorId($id);
                $this->modelMenu->eliminar($id);
                borrarImagen($registro['imagen'] ?? '');
            }
            if ($tabla === 'usuario')     $this->modelUsuario->eliminar($id);
            if ($tabla === 'rol')         $this->modelRol->eliminar($id);
            if ($tabla === 'permiso')     $this->modelPermiso->eliminar($id);
        }

        header('Location: /admin');
        exit;
    }

    public function editar() {
        $this->modelUsuario->checarRol('Administrador');

        $tabla = $_GET['tabla'] ?? '';
        $id    = $_GET['id'] ?? null;
        $registro = null;
        $roles = $this->modelRol->obtenerTodas();
        $permisos = $this->modelPermiso->obtenerTodas();
        $permisos_rol = [];

        if ($id) {
            if ($tabla === 'hotel')       $registro = $this->modelHotel->obtenerPorId($id);
            if ($tabla === 'restaurante') $registro = $this->modelRestaurante->obtenerPorId($id);
            if ($tabla === 'evento')      $registro = $this->modelEvento->obtenerPorId($id);
            if ($tabla === 'habitacion')  $registro = $this->modelHabitacion->obtenerPorId($id);
            if ($tabla === 'menu')        $registro = $this->modelMenu->obtenerPorId($id);
            if ($tabla === 'usuario')     $registro = $this->modelUsuario->obtenerPorId($id);
            if ($tabla === 'rol') {
                $registro = $this->modelRol->obtenerPorId($id);
                $permisos_rol = array_column($this->modelRol->obtenerPermisos($id), 'id');
            }
            if ($tabla === 'permiso')     $registro = $this->modelPermiso->obtenerPorId($id);
        }

        require_once __DIR__ . '/../view/admin/editar.view.php';
    }

    public function actualizar() {
        $this->modelUsuario->checarRol('Administrador');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tabla = $_POST['tabla'] ?? '';
            $id    = $_POST['id'] ?? null;

            if ($tabla === 'hotel') {
                $this->modelHotel->actualizar($id, $_POST['nombre'], $_POST['correo'], $_POST['habitacion'], $_POST['fecha_entrada']);
            } elseif ($tabla === 'restaurante') {
                $this->modelRestaurante->actualizar($id, $_POST['nombre'], $_POST['telefono'], $_POST['fecha'], $_POST['personas']);
            } elseif ($tabla === 'evento') {
                $this->modelEvento->actualizar($id, $_POST['nombre_organizador'], $_POST['tipo_evento'], $_POST['fecha_evento'], $_POST['num_invitados'], $_POST['descripcion'] ?? '');
            } elseif ($tabla === 'habitacion') {
                $this->actualizarHabitacion($id);
            } elseif ($tabla === 'menu') {
                $this->actualizarMenu($id);
            } elseif ($tabla === 'usuario') {
                if (!empty($id)) {
                    $this->modelUsuario->actualizar($id, $_POST['nombre'], $_POST['correo'], $_POST['contrasena'] ?? '', $_POST['id_rol'] ?? null);
                } else {
                    $this->modelUsuario->crear($_POST['nombre'], $_POST['correo'], $_POST['contrasena'], $_POST['id_rol'] ?? null);
                }
            } elseif ($tabla === 'rol') {
                if (!empty($id)) {
                    $this->modelRol->actualizar($id, $_POST['rol'], $_POST['permisos'] ?? []);
                } else {
                    $this->modelRol->crear($_POST['rol'], $_POST['permisos'] ?? []);
                }
            } elseif ($tabla === 'permiso') {
                if (!empty($id)) {
                    $this->modelPermiso->actualizar($id, $_POST['permiso']);
                } else {
                    $this->modelPermiso->crear($_POST['permiso']);
                }
            }
        }

        header('Location: /admin');
        exit;
    }

    private function actualizarHabitacion($id) {
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $capacidad   = trim($_POST['capacidad'] ?? '');
        $precio      = trim($_POST['precio'] ?? '');

        $valido = mb_strlen($nombre) >= 2 && mb_strlen($nombre) <= 100
            && mb_strlen($descripcion) >= 2 && mb_strlen($descripcion) <= 255
            && ctype_digit($capacidad) && $capacidad >= 1 && $capacidad <= 20
            && preg_match('/^\d+(\.\d{1,2})?$/', $precio) && $precio > 0;

        if (!$valido) {
            header('Location: /admin/editar?tabla=habitacion&id=' . $id);
            exit;
        }

        $ruta_imagen = $this->modelHabitacion->obtenerPorId($id)['imagen'] ?? '';

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $nueva = subirImagen($_FILES['imagen']);
            if ($nueva) {
                borrarImagen($ruta_imagen);
                $ruta_imagen = $nueva;
            }
        }

        $this->modelHabitacion->actualizar($id, $nombre, $descripcion, (int)$capacidad, $precio, $ruta_imagen);
    }

    private function actualizarMenu($id) {
        $nombre      = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria   = trim($_POST['categoria'] ?? '');
        $precio      = trim($_POST['precio'] ?? '');

        $categorias = ['Desayuno', 'Comida', 'Bebida'];

        $valido = mb_strlen($nombre) >= 2 && mb_strlen($nombre) <= 100
            && mb_strlen($descripcion) >= 2 && mb_strlen($descripcion) <= 255
            && in_array($categoria, $categorias)
            && preg_match('/^\d+(\.\d{1,2})?$/', $precio) && $precio > 0;

        if (!$valido) {
            header('Location: /admin/editar?tabla=menu&id=' . $id);
            exit;
        }

        $ruta_imagen = $this->modelMenu->obtenerPorId($id)['imagen'] ?? '';

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $nueva = subirImagen($_FILES['imagen']);
            if ($nueva) {
                borrarImagen($ruta_imagen);
                $ruta_imagen = $nueva;
            }
        }

        $this->modelMenu->actualizar($id, $nombre, $descripcion, $categoria, $precio, $ruta_imagen);
    }

    public function pdf() {
        $this->modelUsuario->checarRol('Administrador');

        $tabla = $_GET['tabla'] ?? '';
        $id    = $_GET['id'] ?? null;
        $registro = null;
        $ingreso_estimado = 0.0;
        $vista = '';

        if ($tabla === 'hotel') {
            $registro = $this->modelHotel->obtenerPorId($id);
            $ingreso_estimado = $registro && $registro['total'] !== null
                ? (float) $registro['total']
                : $this->modelHabitacion->obtenerPrecioPorNombreReserva($registro['habitacion'] ?? '');
            $vista = __DIR__ . '/../view/pdf/confirmacion_hotel.view.php';
        } elseif ($tabla === 'restaurante') {
            $registro = $this->modelRestaurante->obtenerPorId($id);
            $ingreso_estimado = ((int)($registro['personas'] ?? 0)) * INGRESO_RESTAURANTE_POR_PERSONA;
            $vista = __DIR__ . '/../view/pdf/confirmacion_restaurante.view.php';
        } elseif ($tabla === 'evento') {
            $registro = $this->modelEvento->obtenerPorId($id);
            $ingreso_estimado = ((int)($registro['num_invitados'] ?? 0)) * INGRESO_EVENTO_POR_INVITADO;
            $vista = __DIR__ . '/../view/pdf/confirmacion_evento.view.php';
        }

        if (!$registro || !$vista) {
            header('Location: /admin');
            exit;
        }

        ob_start();
        require $vista;
        $html = ob_get_clean();

        $nombreArchivo = 'confirmacion_' . $tabla . '_' . $id . '.pdf';
        if ($tabla === 'hotel' && !empty($registro['id'])) {
            $nombreArchivo = 'comprobante-hc-' . str_pad((string) $registro['id'], 6, '0', STR_PAD_LEFT) . '.pdf';
        }

        generarPdf($html, $nombreArchivo);
    }

    private function calcularCorteCaja($horas = 12) {
        $fin = date('Y-m-d H:i:s');
        $inicio = date('Y-m-d H:i:s', strtotime("-{$horas} hours"));

        $hotel = $this->modelHotel->obtenerDesde($inicio);
        $rest  = $this->modelRestaurante->obtenerDesde($inicio);
        $ev    = $this->modelEvento->obtenerDesde($inicio);

        $ingHotel = 0.0;
        foreach ($hotel as $r) {
            $ingHotel += (float)($r['ingreso_estimado'] ?? 0);
        }
        $ingRest = 0.0;
        foreach ($rest as $r) {
            $ingRest += ((int)($r['personas'] ?? 0)) * INGRESO_RESTAURANTE_POR_PERSONA;
        }
        $ingEv = 0.0;
        foreach ($ev as $r) {
            $ingEv += ((int)($r['num_invitados'] ?? 0)) * INGRESO_EVENTO_POR_INVITADO;
        }

        return [
            'horas'               => $horas,
            'inicio'              => $inicio,
            'fin'                 => $fin,
            'conteo_hotel'        => count($hotel),
            'ingreso_hotel'       => $ingHotel,
            'conteo_restaurante'  => count($rest),
            'ingreso_restaurante' => $ingRest,
            'conteo_eventos'      => count($ev),
            'ingreso_eventos'     => $ingEv,
            'total_registros'     => count($hotel) + count($rest) + count($ev),
            'total_ingreso'       => $ingHotel + $ingRest + $ingEv
        ];
    }

    public function exportarExcel() {
        $this->modelUsuario->checarRol('Administrador');

        $hotel       = $this->modelHotel->obtenerConIngresoEstimado();
        $restaurante = $this->modelRestaurante->obtenerTodas();
        $eventos     = $this->modelEvento->obtenerAutorizadas();
        $corte       = $this->calcularCorteCaja(12);

        exportarReporteExcel($hotel, $restaurante, $eventos, $corte);
    }
}