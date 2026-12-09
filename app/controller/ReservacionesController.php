<?php
require_once __DIR__ . '/../models/Reserva.php';
require_once __DIR__ . '/../models/Habitacion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/paypal.php';
require_once __DIR__ . '/../helpers/pdf.php';

class ReservacionesController {
    private $model;
    private $habitaciones;
    private $errores = [];
    private $datos_previos = [];

    public function __construct() {
        $this->model = new Reserva();
        $this->habitaciones = new Habitacion();
    }

    public function index() {
        if (empty($this->datos_previos)) {
            $this->datos_previos = array_filter([
                'habitacion'    => trim((string) ($_GET['habitacion'] ?? '')),
                'fecha_entrada' => trim((string) ($_GET['fecha_entrada'] ?? '')),
                'fecha_salida'  => trim((string) ($_GET['fecha_salida'] ?? '')),
            ], fn($valor) => $valor !== '');
        }

        $errores = $this->errores;
        $datos_previos = $this->datos_previos;
        $habitacionesOpciones = $this->habitaciones->obtenerTodas();
        $csrf = $this->csrfToken();
        $pagoPendiente = null;
        require_once __DIR__ . '/../view/reservacion.view.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /reservacion');
            exit;
        }

        $nombre       = trim($_POST['nombre'] ?? '');
        $correo       = trim($_POST['correo'] ?? '');
        $habitacion   = trim($_POST['habitacion'] ?? '');
        $fecha        = trim($_POST['fecha_entrada'] ?? '');
        $fecha_salida = trim($_POST['fecha_salida'] ?? '');

        if (!$this->csrfValido()) {
            $this->errores[] = 'La sesión expiró. Recarga la página e intenta de nuevo.';
        }

        if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,100}$/u', $nombre)) {
            $this->errores[] = 'El nombre solo debe contener letras y espacios, entre 2 y 100 caracteres.';
        }

        $patron = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
        if (!preg_match($patron, $correo)) {
            $this->errores[] = 'El correo que ingresó no es válido.';
        }

        $habitacionDatos = $habitacion !== '' ? $this->habitaciones->obtenerPorNombreExacto($habitacion) : null;
        if (!$habitacionDatos) {
            $this->errores[] = 'Habitación no encontrada.';
        }

        $fechaEntradaValida = false;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) || $fecha < date('Y-m-d')) {
            $this->errores[] = 'La fecha de entrada no es válida o ya pasó.';
        } else {
            $fechaEntradaValida = true;
        }

        $fechaSalidaValida = false;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_salida) || $fecha_salida <= $fecha) {
            $this->errores[] = 'La fecha de salida debe ser posterior a la fecha de entrada.';
        } else {
            $fechaSalidaValida = true;
        }

        $noches = 0;
        if ($fechaEntradaValida && $fechaSalidaValida) {
            $entrada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
            $salida = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha_salida);
            if ($entrada && $salida) {
                $noches = (int) $entrada->diff($salida)->days;
            }
            if ($noches < 1) {
                $this->errores[] = 'No se pudo calcular el número de noches.';
            }
        }

        if (count($this->errores) > 0) {
            $this->datos_previos = $_POST;
            return $this->index();
        }

        $precio = (float) $habitacionDatos['precio'];
        $total = round($precio * $noches, 2);

        $reservaId = $this->model->crearPendiente(
            $nombre,
            $correo,
            $habitacionDatos['nombre'],
            (int) $habitacionDatos['id'],
            $fecha,
            $fecha_salida,
            $precio,
            $noches,
            $total,
            PAYPAL_CURRENCY
        );

        try {
            $descripcion = 'Reserva ' . $habitacionDatos['nombre'] . ' - ' . $noches . ' noche' . ($noches === 1 ? '' : 's');
            $orden = paypalCrearOrden($total, PAYPAL_CURRENCY, $reservaId, $descripcion);
            $orderId = trim((string) ($orden['id'] ?? ''));
            if ($orderId === '') {
                throw new RuntimeException('PayPal no devolvió el identificador de la orden.');
            }

            if (!$this->model->actualizarOrdenPaypal($reservaId, $orderId)) {
                throw new RuntimeException('No se pudo guardar la orden de PayPal en la reserva.');
            }

            header('Location: /reservacion/pago?orden=' . urlencode($orderId));
            exit;
        } catch (Throwable $e) {
            $this->model->eliminar($reservaId);
            error_log('Error al crear orden PayPal: ' . $e->getMessage());
            $this->errores[] = 'No se pudo iniciar el pago con PayPal. Intenta de nuevo.';
            $this->datos_previos = $_POST;
            return $this->index();
        }
    }

    public function pago() {
        $orderId = trim((string) ($_GET['orden'] ?? ''));

        if (!$this->ordenValida($orderId)) {
            header('Location: /reservacion?error=pago');
            exit;
        }

        $reserva = $this->model->obtenerPorPaypalOrder($orderId);
        if (!$reserva) {
            header('Location: /reservacion?error=pago');
            exit;
        }

        if ($reserva['estado_pago'] === 'pagado') {
            header('Location: /reservacion?ok=1&pagado=1');
            exit;
        }

        if ($reserva['estado_pago'] !== 'pendiente') {
            header('Location: /reservacion?error=pago');
            exit;
        }

        $pagoPendiente = [
            'orden'        => $orderId,
            'habitacion'   => $reserva['habitacion'],
            'fecha'        => $reserva['fecha_entrada'],
            'fecha_salida' => $reserva['fecha_salida'],
            'noches'       => (int) $reserva['noches'],
            'precio_noche' => (float) $reserva['precio_noche'],
            'total'        => (float) $reserva['total'],
            'moneda'       => $reserva['moneda'],
        ];

        $errores = [];
        $datos_previos = [];
        $habitacionesOpciones = [];
        $csrf = $this->csrfToken();
        require_once __DIR__ . '/../view/reservacion.view.php';
    }

    public function capturarPaypal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responderJson(['ok' => false, 'error' => 'Método no permitido.'], 405);
        }

        if (!$this->csrfValido()) {
            $this->responderJson(['ok' => false, 'error' => 'La sesión expiró. Recarga la página e intenta de nuevo.'], 419);
        }

        $entrada = json_decode(file_get_contents('php://input'), true);
        $orderId = trim((string) ($entrada['orderID'] ?? ''));

        if (!$this->ordenValida($orderId)) {
            $this->responderJson(['ok' => false, 'error' => 'Orden de PayPal inválida.'], 400);
        }

        $reserva = $this->model->obtenerPorPaypalOrder($orderId);
        if (!$reserva) {
            $this->responderJson(['ok' => false, 'error' => 'Reserva no encontrada.'], 404);
        }

        if ($reserva['estado_pago'] === 'pagado') {
            $this->responderJson(['ok' => true, 'redirect' => '/reservacion?ok=1&pagado=1']);
        }

        if ($reserva['estado_pago'] !== 'pendiente') {
            $this->responderJson(['ok' => false, 'error' => 'La reserva ya no está disponible para pago.'], 409);
        }

        try {
            $captura = paypalCapturarOrden($orderId);
        } catch (Throwable $e) {
            error_log('Error al capturar orden PayPal: ' . $e->getMessage());
            $this->responderJson(['ok' => false, 'error' => 'PayPal no pudo procesar el pago. Intenta de nuevo.'], 502);
        }

        $unidad = $captura['purchase_units'][0] ?? [];
        $detalle = $unidad['payments']['captures'][0] ?? [];
        $estadoOrden = strtoupper((string) ($captura['status'] ?? ''));
        $estadoCaptura = strtoupper((string) ($detalle['status'] ?? ''));
        $monto = (float) ($detalle['amount']['value'] ?? 0);
        $moneda = (string) ($detalle['amount']['currency_code'] ?? '');
        $captureId = trim((string) ($detalle['id'] ?? ''));

        if ($estadoOrden !== 'COMPLETED' || $estadoCaptura !== 'COMPLETED' || $captureId === '') {
            error_log('Captura PayPal incompleta: ' . json_encode($captura));
            $this->responderJson(['ok' => false, 'error' => 'El pago no se completó correctamente.'], 502);
        }

        if ($moneda !== (string) $reserva['moneda'] || abs($monto - (float) $reserva['total']) > 0.01) {
            error_log('Monto PayPal no coincide para reserva ' . $reserva['id']);
            $this->responderJson(['ok' => false, 'error' => 'El monto pagado no coincide con la reserva.'], 409);
        }

        $actualizado = $this->model->marcarPagado((int) $reserva['id'], $captureId, date('Y-m-d H:i:s'));
        if (!$actualizado) {
            $actual = $this->model->obtenerPorId($reserva['id']);
            if (($actual['estado_pago'] ?? '') !== 'pagado') {
                $this->responderJson(['ok' => false, 'error' => 'No se pudo actualizar la reserva.'], 500);
            }
        } else {
            $this->enviarComprobanteReserva((int) $reserva['id']);
        }

        $this->responderJson(['ok' => true, 'redirect' => '/reservacion?ok=1&pagado=1']);
    }

    private function enviarComprobanteReserva($id) {
        try {
            $registro = $this->model->obtenerPorId($id);
            if (!$registro || empty($registro['correo'])) {
                return;
            }

            $ingreso_estimado = $registro['total'] !== null
                ? (float) $registro['total']
                : (float) $this->habitaciones->obtenerPrecioPorNombreReserva($registro['habitacion'] ?? '');
            $folio = 'HC-' . str_pad((string) $registro['id'], 6, '0', STR_PAD_LEFT);

            ob_start();
            require __DIR__ . '/../view/pdf/confirmacion_hotel.view.php';
            $html = ob_get_clean();
            $pdf = renderPdfContenido($html);

            $correo = new Usuario();
            $asunto = 'Comprobante de reservación ' . $folio . ' - Gran Hotel Campestre';
            $contenido = '<h2 style="color:#7b1e1e;">Tu reservación está confirmada</h2>'
                . '<p>Hola ' . htmlspecialchars((string) $registro['nombre'], ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p>Recibimos tu pago correctamente. Adjuntamos tu comprobante de reservación con folio <strong>' . htmlspecialchars($folio, ENT_QUOTES, 'UTF-8') . '</strong>.</p>'
                . '<p><strong>Habitación:</strong> ' . htmlspecialchars((string) $registro['habitacion'], ENT_QUOTES, 'UTF-8') . '<br>'
                . '<strong>Entrada:</strong> ' . htmlspecialchars((string) $registro['fecha_entrada'], ENT_QUOTES, 'UTF-8') . '<br>'
                . '<strong>Salida:</strong> ' . htmlspecialchars((string) ($registro['fecha_salida'] ?? ''), ENT_QUOTES, 'UTF-8') . '</p>'
                . '<p>Gracias por elegir Gran Hotel Campestre.</p>';

            $correo->enviarCorreo(
                [$registro['correo']],
                $asunto,
                $contenido,
                [['nombre' => 'comprobante-' . strtolower($folio) . '.pdf', 'contenido' => $pdf]]
            );
        } catch (Throwable $e) {
            error_log('No se pudo enviar comprobante de reserva ' . $id . ': ' . $e->getMessage());
        }
    }

    private function ordenValida($orden) {
        return is_string($orden) && preg_match('/^[A-Za-z0-9-]{6,64}$/', $orden) === 1;
    }

    private function csrfToken() {
        $this->iniciarSesion();
        if (empty($_SESSION['csrf_reservas'])) {
            $_SESSION['csrf_reservas'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_reservas'];
    }

    private function csrfValido() {
        $this->iniciarSesion();
        $enviado = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return is_string($enviado) && !empty($_SESSION['csrf_reservas']) && hash_equals($_SESSION['csrf_reservas'], $enviado);
    }

    private function iniciarSesion() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    private function responderJson($datos, $codigo = 200) {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
