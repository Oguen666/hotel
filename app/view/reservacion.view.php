<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservaciones | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        .hero-booking {
            background: linear-gradient(rgba(123, 30, 30, 0.88), rgba(40, 10, 10, 0.92)), url('/images/piscina.jpg') center/cover no-repeat;
            padding: 7rem 0 3.5rem;
        }
        .room-select-card {
            border-radius: 1rem;
            transition: all 0.25s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .room-select-card:hover, .room-select-card.Activa {
            border-color: var(--gold);
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="bg-marble">

    <header class="site-header fixed-top w-100">
      <nav class="navbar navbar-expand-lg navbar-dark main-nav px-3 px-lg-4 py-2">
        <div class="container-fluid p-0">
          <a class="navbar-brand text-white d-flex align-items-center" href="/">
            <img src="/images/hotel logo.png" alt="Logo" height="45" class="me-2">
            <span class="fw-bold fs-6 text-white">GRAN HOTEL CAMPESTRE</span>
          </a>
          <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto gap-lg-3 align-items-center">
              <li class="nav-item"><a class="nav-link text-white fw-bold text-uppercase" href="/habitaciones">Habitaciones</a></li>
              <a class="btn bg-burgundy text-white fw-bold px-4 py-2 rounded-pill text-uppercase" href="/">Volver al inicio</a>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <section class="hero-booking text-white text-center">
        <div class="container">
            <span class="badge bg-gold text-dark rounded-pill px-3 py-2 mb-2 text-uppercase fw-bold">Reservación Directa</span>
            <h1 class="display-5 fw-bold tracking-wide text-gold">RESERVA TU ESTANCIA</h1>
            <p class="lead opacity-75 mb-0">Selecciona una habitación disponible en tiempo real y asegura tu lugar</p>
        </div>
    </section>

    <main class="container my-5">
        <?php $pagando = !empty($pagoPendiente); ?>
        <div class="row g-4">
            <!-- Columna izquierda: Habitaciones dinámicas desde GET /api/habitaciones -->
            <div class="col-lg-7">
                <?php if ($pagando): ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h3 class="text-burgundy fw-bold mb-3">Resumen de tu reserva</h3>
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Habitación</span>
                                    <strong><?= htmlspecialchars($pagoPendiente['habitacion']) ?></strong>
                                </li>
                                <li class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Fecha de entrada</span>
                                    <strong><?= htmlspecialchars(date('d/m/Y', strtotime($pagoPendiente['fecha']))) ?></strong>
                                </li>
                                <li class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Fecha de salida</span>
                                    <strong>
                                        <?= !empty($pagoPendiente['fecha_salida'])
                                            ? htmlspecialchars(date('d/m/Y', strtotime($pagoPendiente['fecha_salida'])))
                                            : '—' ?>
                                    </strong>
                                </li>
                                <li class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Noches</span>
                                    <strong><?= (int) $pagoPendiente['noches'] ?></strong>
                                </li>
                                <li class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Precio por noche</span>
                                    <strong>$<?= number_format($pagoPendiente['precio_noche'], 2) ?> <?= htmlspecialchars($pagoPendiente['moneda']) ?></strong>
                                </li>
                                <li class="d-flex justify-content-between py-2 fs-5">
                                    <span class="fw-semibold">Total a pagar</span>
                                    <strong class="text-burgundy">$<?= number_format($pagoPendiente['total'], 2) ?> <?= htmlspecialchars($pagoPendiente['moneda']) ?></strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="alert alert-light border small mb-0">
                        <i class="bi bi-shield-lock-fill text-gold me-1"></i>

                    </div>
                <?php else: ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="text-burgundy mb-0 fw-bold">Habitaciones Disponibles</h3>
                    </div>

                    <div id="listaHabitacionesReserva">
                        <div class="text-center py-4">
                            <div class="spinner-border text-burgundy" role="status"></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Columna derecha: Formulario de reserva o pago -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-burgundy text-white text-center py-3">
                        <h4 class="mb-0 text-gold fw-bold"><?= $pagando ? 'Pago de la Reserva' : 'Datos de la Reserva' ?></h4>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <?php if (isset($_GET['ok'])): ?>
                            <div class="alert alert-success text-center fw-semibold">
                                <?= isset($_GET['pagado']) ? '¡Reserva confirmada y pago recibido! Te esperamos.' : '¡Reserva registrada con éxito!' ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger text-center fw-semibold">
                                No se pudo procesar el pago. Intenta de nuevo.
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errores)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errores as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($pagando): ?>
                            <p class="text-muted small">
                                Orden PayPal: <span class="font-monospace"><?= htmlspecialchars($pagoPendiente['orden']) ?></span>
                            </p>
                            <div id="pagoMensaje" class="alert d-none" role="alert"></div>
                            <div id="paypal-button-container" class="mb-3"></div>
                            <a href="/reservacion" class="btn btn-outline-secondary w-100 rounded-pill btn-sm">Cancelar y volver</a>
                            <p class="text-muted small mt-2 mb-0">Si cancelas, la reserva quedará pendiente y no se confirmará.</p>
                        <?php else: ?>
                            <form action="/reservacion/guardar" method="POST">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf ?? '') ?>">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nombre Completo</label>
                                    <input type="text" name="nombre" class="form-control" placeholder="Juan Pérez"
                                           minlength="2" maxlength="100"
                                           pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,100}"
                                           title="Solo letras y espacios, entre 2 y 100 caracteres"
                                           value="<?= htmlspecialchars($datos_previos['nombre'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Correo Electrónico</label>
                                    <input type="email" name="correo" class="form-control" placeholder="correo@ejemplo.com"
                                           maxlength="254"
                                           pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                                           title="Ingresa un correo válido, ej. correo@ejemplo.com"
                                           value="<?= htmlspecialchars($datos_previos['correo'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tipo de Habitación</label>
                                    <select id="selectHabitacion" name="habitacion" class="form-select" required>
                                        <option value="" disabled <?= empty($datos_previos['habitacion']) ? 'selected' : '' ?>>Seleccione su habitación</option>
                                        <?php foreach (($habitacionesOpciones ?? []) as $h): ?>
                                            <option value="<?= htmlspecialchars($h['nombre']) ?>"
                                                    data-precio="<?= (float) $h['precio'] ?>"
                                                    <?= ($datos_previos['habitacion'] ?? '') === $h['nombre'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($h['nombre']) ?> — $<?= number_format((float) $h['precio'], 2) ?> MXN
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div id="resumenTarifa" class="form-text text-burgundy fw-semibold mt-1"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Fecha de Entrada (Check-in)</label>
                                    <input type="date" name="fecha_entrada" id="fechaEntrada" class="form-control" min="<?= date('Y-m-d') ?>"
                                           value="<?= htmlspecialchars($datos_previos['fecha_entrada'] ?? '') ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Fecha de Salida (Check-out)</label>
                                    <input type="date" name="fecha_salida" id="fechaSalida" class="form-control"
                                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                           value="<?= htmlspecialchars($datos_previos['fecha_salida'] ?? '') ?>" required>
                                </div>

                                <button type="submit" class="btn btn-gold text-dark fw-bold w-100 py-2 rounded-pill">
                                    Continuar al pago
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white py-4 text-center mt-5">
        <p class="mb-0 small opacity-75">&copy; 2026 Gran Hotel Campestre. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($pagando): ?>
    <script src="https://www.paypal.com/sdk/js?client-id=<?= urlencode(PAYPAL_CLIENT_ID) ?>&amp;currency=<?= urlencode(PAYPAL_CURRENCY) ?>&amp;intent=capture&amp;locale=es_MX&amp;components=buttons"></script>
    <script>
    (function () {
        const contenedor = document.getElementById('paypal-button-container');
        const mensaje = document.getElementById('pagoMensaje');
        const orden = <?= json_encode($pagoPendiente['orden'], JSON_UNESCAPED_SLASHES) ?>;
        const csrf = <?= json_encode($csrf, JSON_UNESCAPED_SLASHES) ?>;

        function mostrar(texto, tipo) {
            mensaje.textContent = texto;
            mensaje.className = 'alert alert-' + (tipo || 'info');
            mensaje.classList.remove('d-none');
        }

        if (!window.paypal) {
            mostrar('No se pudo cargar PayPal. Recarga la página e intenta de nuevo.', 'danger');
            return;
        }

        paypal.Buttons({
            style: { shape: 'pill', color: 'gold', layout: 'vertical', label: 'pay', height: 45 },
            createOrder: function () {
                return Promise.resolve(orden);
            },
            onApprove: async function (data) {
                mostrar('Procesando el pago, no cierres esta ventana...', 'info');
                try {
                    const respuesta = await fetch('/reservacion/paypal/capturar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': csrf
                        },
                        body: JSON.stringify({ orderID: data.orderID })
                    });
                    const datos = await respuesta.json().catch(function () { return {}; });
                    if (!respuesta.ok || !datos.ok) {
                        throw new Error(datos.error || 'No se pudo completar el pago.');
                    }
                    window.location.href = datos.redirect || '/reservacion?ok=1&pagado=1';
                } catch (error) {
                    mostrar(error.message, 'danger');
                }
            },
            onCancel: function () {
                mostrar('Pago cancelado. Puedes intentarlo de nuevo cuando quieras.', 'warning');
            },
            onError: function (error) {
                console.error(error);
                mostrar('Ocurrió un error con PayPal. Intenta de nuevo.', 'danger');
            }
        }).render('#paypal-button-container');
    })();
    </script>
    <?php endif; ?>
    <script>
    const sumarDia = (fecha) => {
        const [anio, mes, dia] = fecha.split('-').map(Number);
        const siguiente = new Date(Date.UTC(anio, mes - 1, dia + 1));
        return siguiente.toISOString().slice(0, 10);
    };

    const calcularNoches = (entrada, salida) => {
        const [ea, em, ed] = entrada.split('-').map(Number);
        const [sa, sm, sd] = salida.split('-').map(Number);
        const inicio = Date.UTC(ea, em - 1, ed);
        const fin = Date.UTC(sa, sm - 1, sd);
        return Math.round((fin - inicio) / 86400000);
    };

    function actualizarResumenReserva() {
        const select = document.getElementById('selectHabitacion');
        const entrada = document.getElementById('fechaEntrada');
        const salida = document.getElementById('fechaSalida');
        const resumen = document.getElementById('resumenTarifa');
        if (!select || !entrada || !salida || !resumen) return;

        if (entrada.value) {
            salida.min = sumarDia(entrada.value);
            if (!salida.value || salida.value <= entrada.value) {
                salida.value = salida.min;
            }
        }

        const opcion = select.options[select.selectedIndex];
        const precio = Number(opcion?.dataset?.precio || 0);
        if (!select.value || !precio || !entrada.value || !salida.value) {
            resumen.textContent = '';
            return;
        }

        const noches = calcularNoches(entrada.value, salida.value);
        if (noches < 1) {
            resumen.textContent = 'La fecha de salida debe ser posterior a la de entrada.';
            return;
        }

        const total = precio * noches;
        resumen.textContent = `${noches} noche${noches === 1 ? '' : 's'} · Total estimado: $${total.toLocaleString('es-MX', { minimumFractionDigits: 2 })} MXN`;
    }

    function elegirHabitacion(nombre, precio) {
        const select = document.getElementById('selectHabitacion');
        let opcion = [...select.options].find(o => o.value === nombre);
        if (!opcion) {
            opcion = document.createElement('option');
            opcion.value = nombre;
            opcion.textContent = nombre;
            opcion.dataset.precio = precio;
            select.appendChild(opcion);
        }
        select.value = nombre;
        actualizarResumenReserva();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const cont = document.getElementById('listaHabitacionesReserva');
        const select = document.getElementById('selectHabitacion');
        const entrada = document.getElementById('fechaEntrada');
        const salida = document.getElementById('fechaSalida');

        if (select) select.addEventListener('change', actualizarResumenReserva);
        if (entrada) entrada.addEventListener('change', actualizarResumenReserva);
        if (salida) salida.addEventListener('change', actualizarResumenReserva);
        actualizarResumenReserva();

        if (!cont) return;

        fetch('/api/habitaciones')
            .then(res => res.json())
            .then(habitaciones => {
                if (!Array.isArray(habitaciones) || habitaciones.length === 0) return;

                cont.innerHTML = habitaciones.map(h => `
                    <div class="card room-select-card shadow-sm mb-3 bg-white overflow-hidden" onclick="elegirHabitacion('${h.nombre.replace(/'/g, "\\'")}', ${Number(h.precio)})">
                        <div class="row g-0 align-items-center">
                            <div class="col-sm-4">
                                <img src="${h.imagen || '/images/habitacion1.jpeg'}" class="w-100 object-fit-cover" height="145" alt="${h.nombre}">
                            </div>
                            <div class="col-sm-8">
                                <div class="card-body py-3 px-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h5 class="card-title fw-bold mb-0 text-dark">${h.nombre}</h5>
                                        <span class="badge bg-burgundy rounded-pill">$${Number(h.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 })}</span>
                                    </div>
                                    <p class="card-text text-muted small mb-2">${h.descripcion}</p>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-people-fill text-gold me-1"></i>Hasta ${h.capacidad} personas</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');

                const params = new URLSearchParams(window.location.search);
                const pre = params.get('habitacion');
                if (pre) {
                    const encontrada = habitaciones.find(x => x.nombre.toLowerCase().includes(pre.toLowerCase()));
                    if (encontrada) {
                        elegirHabitacion(encontrada.nombre, encontrada.precio);
                    }
                }
                actualizarResumenReserva();
            });
    });
    </script>
</body>
</html>
