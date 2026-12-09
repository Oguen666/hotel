<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="bg-marble admin-page">
<?php
$adminSidebarActive = 'dashboard';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="admin-main">
    <div class="container-fluid">
        <section id="dashboard" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Panel general</span>
                    <h3>Dashboard</h3>
                    <p>Resumen de reservaciones, eventos, habitaciones y menú.</p>
                </div>
                <span class="admin-date-pill"><?= date('d/m/Y') ?></span>
            </div>

            <div class="row g-3 mb-4">
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <small class="text-muted text-uppercase">Reservaciones Totales</small>
                    <h2 class="fw-bold text-burgundy mb-0 mt-1"><?= $totalReservaciones ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <small class="text-muted text-uppercase">Asistentes / Invitados</small>
                    <h2 class="fw-bold text-burgundy mb-0 mt-1"><?= $totalAsistentes ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <small class="text-muted text-uppercase">Habitaciones</small>
                    <h2 class="fw-bold text-burgundy mb-0 mt-1"><?= $totalHabitaciones ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <small class="text-muted text-uppercase">Platillos en Menú</small>
                    <h2 class="fw-bold text-burgundy mb-0 mt-1"><?= $totalPlatillos ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-8">
                <div class="card shadow-sm p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Corte de Caja (Últimas 12 horas)</h6>
                        <a href="/admin/exportar-excel" class="btn btn-success btn-sm">Exportar Excel</a>
                    </div>
                    <p class="text-muted small mb-2">Jornada: <?= htmlspecialchars($corteCaja['inicio']) ?> a <?= htmlspecialchars($corteCaja['fin']) ?></p>
                    <div class="row text-center">
                        <div class="col-4">
                            <small class="text-muted d-block">Hotel</small>
                            <span class="fw-semibold">$<?= number_format($corteCaja['ingreso_hotel'], 2) ?></span>
                            <small class="text-muted d-block">(<?= $corteCaja['conteo_hotel'] ?>)</small>
                        </div>
                        <div class="col-4">
                            <small class="text-muted d-block">Restaurante</small>
                            <span class="fw-semibold">$<?= number_format($corteCaja['ingreso_restaurante'], 2) ?></span>
                            <small class="text-muted d-block">(<?= $corteCaja['conteo_restaurante'] ?>)</small>
                        </div>
                        <div class="col-4">
                            <small class="text-muted d-block">Eventos</small>
                            <span class="fw-semibold">$<?= number_format($corteCaja['ingreso_eventos'], 2) ?></span>
                            <small class="text-muted d-block">(<?= $corteCaja['conteo_eventos'] ?>)</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card shadow-sm text-center p-3 h-100 d-flex justify-content-center">
                    <small class="text-muted text-uppercase">Total Corte de Caja (12h)</small>
                    <h2 class="fw-bold text-burgundy mb-0 mt-1">$<?= number_format($corteCaja['total_ingreso'], 2) ?></h2>
                    <small class="text-muted"><?= $corteCaja['total_registros'] ?> registro(s)</small>
                </div>
            </div>
        </div>

        <!-- Gráficas -->
        <div class="row g-3 mb-5">
            <div class="col-md-4">
                <div class="card shadow-sm p-3 h-100">
                    <h6 class="text-center fw-bold mb-3">Reservaciones por Habitación</h6>
                    <div style="height: 260px;">
                        <canvas id="graficaHabitaciones"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-3 h-100">
                    <h6 class="text-center fw-bold mb-3">Invitados por Tipo de Evento</h6>
                    <div style="height: 260px;">
                        <canvas id="graficaEventos"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-3 h-100">
                    <h6 class="text-center fw-bold mb-3">Platillos por Categoría</h6>
                    <div style="height: 260px;">
                        <canvas id="graficaMenu"></canvas>
                    </div>
                </div>
            </div>
        </div>

            <div class="card shadow-sm p-3 mb-5">
                <h6 class="text-center fw-bold mb-3">Calendario de Reservaciones</h6>
                <div id="calendarioReservas"></div>
            </div>
        </section>

        <div class="admin-group-heading">
            <span class="admin-eyebrow">Módulos</span>
            <h3>Administración del hotel</h3>
            <p>Reservaciones, eventos, habitaciones y accesos.</p>
        </div>

        <section id="reservaciones-hotel" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Hotel</span>
                    <h3>Reservaciones de hotel</h3>
                    <p>Registros de huéspedes y gestiones de cada reservación.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">1. Reservaciones de Hotel</span>
                <a href="/reservacion" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Habitación</th>
                                <th>Fecha Entrada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reservas_hotel)): ?>
                                <?php foreach ($reservas_hotel as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= htmlspecialchars($row['correo']) ?></td>
                                        <td><?= htmlspecialchars($row['habitacion']) ?></td>
                                        <td><?= htmlspecialchars($row['fecha_entrada']) ?></td>
                                        <td>
                                            <a href="/admin/pdf?tabla=hotel&id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">PDF</a>
                                            <a href="/admin/editar?tabla=hotel&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                            <a href="/admin/eliminar?tabla=hotel&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">No hay reservaciones registradas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </section>

        <section id="eventos" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Hotel</span>
                    <h3>Eventos</h3>
                    <p>Eventos agendados y solicitudes pendientes.</p>
                </div>
                <button type="button" class="btn btn-gold text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAgendarEvento">
                    <i class="fa-solid fa-calendar-plus me-1"></i>Agendar un evento
                </button>
            </div>

        <?php if (isset($_GET['creado'])): ?>
            <div class="alert alert-success">Evento agendado y autorizado correctamente.</div>
        <?php endif; ?>

        <?php if (!empty($eventosPendientes)): ?>
        <div class="card shadow-sm mb-4 border-warning">
            <div class="card-header bg-warning-subtle text-dark d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fa-solid fa-clock me-1"></i>Solicitudes de Eventos Pendientes</span>
                <a href="/admin/eventos" class="btn btn-outline-dark btn-sm">Ver todas</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Organizador</th>
                                <th>Tipo Evento</th>
                                <th>Fecha</th>
                                <th>Invitados</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eventosPendientes as $row): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nombre_organizador']) ?></td>
                                    <td><?= htmlspecialchars($row['tipo_evento']) ?></td>
                                    <td><?= htmlspecialchars($row['fecha_evento']) ?></td>
                                    <td><?= htmlspecialchars($row['num_invitados']) ?></td>
                                    <td>
                                        <form action="/admin/eventos/autorizar" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="origen" value="dashboard">
                                            <button type="submit" class="btn btn-sm btn-success">Autorizar</button>
                                        </form>
                                        <form action="/admin/eventos/rechazar" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="origen" value="dashboard">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Rechazar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 3. Reservaciones de Eventos -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">3. Reservaciones de Eventos</span>
                <div class="d-flex gap-2">
                    <a href="/admin/eventos" class="btn btn-outline-light btn-sm">Solicitudes</a>
                    <button type="button" class="btn btn-gold btn-sm text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAgendarEvento">
                        <i class="fa-solid fa-calendar-plus me-1"></i>Agendar un evento
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Organizador</th>
                                <th>Tipo Evento</th>
                                <th>Fecha</th>
                                <th>Invitados</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reservas_eventos)): ?>
                                <?php foreach ($reservas_eventos as $row): ?>
                                    <?php $estadoEvento = $row['estado'] ?? 'autorizado'; ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_organizador']) ?></td>
                                        <td><?= htmlspecialchars($row['tipo_evento']) ?></td>
                                        <td><?= htmlspecialchars($row['fecha_evento']) ?></td>
                                        <td><?= htmlspecialchars($row['num_invitados']) ?></td>
                                        <td><?= htmlspecialchars(trim((string)($row['descripcion'] ?? '')) !== '' ? $row['descripcion'] : '—') ?></td>
                                        <td>
                                            <span class="badge <?= $estadoEvento === 'autorizado' ? 'text-bg-success' : ($estadoEvento === 'rechazado' ? 'text-bg-secondary' : 'text-bg-warning') ?>">
                                                <?= htmlspecialchars(ucfirst($estadoEvento)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/admin/pdf?tabla=evento&id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">PDF</a>
                                            <a href="/admin/editar?tabla=evento&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                            <?php if ($estadoEvento === 'pendiente'): ?>
                                                <form action="/admin/eventos/autorizar" method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="origen" value="dashboard">
                                                    <button type="submit" class="btn btn-sm btn-success">Autorizar</button>
                                                </form>
                                                <form action="/admin/eventos/rechazar" method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="origen" value="dashboard">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Rechazar</button>
                                                </form>
                                            <?php endif; ?>
                                            <a href="/admin/eliminar?tabla=evento&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="8" class="text-center">No hay reservaciones registradas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </section>

        <section id="habitaciones" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Hotel</span>
                    <h3>Habitaciones</h3>
                    <p>Catálogo de habitaciones disponibles.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">4. Habitaciones</span>
                <a href="/habitaciones/nueva" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Capacidad</th>
                                <th>Precio</th>
                                <th>Imagen</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($habitaciones)): ?>
                                <?php foreach ($habitaciones as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= htmlspecialchars($row['descripcion']) ?></td>
                                        <td><?= htmlspecialchars($row['capacidad']) ?></td>
                                        <td>$<?= number_format((float)$row['precio'], 2) ?></td>
                                        <td><img src="<?= htmlspecialchars($row['imagen']) ?>" style="width: 60px; height: 40px; object-fit: cover;"></td>
                                        <td>
                                            <a href="/admin/editar?tabla=habitacion&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                            <a href="/admin/eliminar?tabla=habitacion&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">No hay habitaciones registradas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </section>

        <section id="usuarios" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Hotel</span>
                    <h3>Usuarios</h3>
                    <p>Cuentas con acceso al sistema.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">6. Usuarios</span>
                <a href="/admin/editar?tabla=usuario" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($usuarios)): ?>
                                <?php foreach ($usuarios as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= htmlspecialchars($row['correo']) ?></td>
                                        <td><?= htmlspecialchars($row['rol'] ?? 'Sin rol') ?></td>
                                        <td>
                                            <a href="/admin/editar?tabla=usuario&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                            <a href="/admin/eliminar?tabla=usuario&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center">No hay usuarios registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </section>

        <section id="roles" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Hotel</span>
                    <h3>Roles</h3>
                    <p>Perfiles disponibles y permisos asignados.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">7. Roles</span>
                <a href="/admin/editar?tabla=rol" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Rol</th>
                                <th>Permisos Asignados</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($roles)): ?>
                                <?php foreach ($roles as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['rol']) ?></td>
                                        <td><?= htmlspecialchars($row['permisos'] ?? 'Ninguno') ?></td>
                                        <td>
                                            <a href="/admin/editar?tabla=rol&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                            <a href="/admin/eliminar?tabla=rol&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">No hay roles registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </section>

        <section id="permisos" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Hotel</span>
                    <h3>Permisos</h3>
                    <p>Acciones que pueden otorgarse a cada rol.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">8. Permisos</span>
                <a href="/admin/editar?tabla=permiso" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Permiso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($permisos)): ?>
                                <?php foreach ($permisos as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['permiso']) ?></td>
                                        <td>
                                            <a href="/admin/editar?tabla=permiso&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                            <a href="/admin/eliminar?tabla=permiso&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center">No hay permisos registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </section>

        <div class="admin-group-heading">
            <span class="admin-eyebrow">Módulos</span>
            <h3>Administración del restaurante</h3>
            <p>Reservaciones de La Bamba y catálogo gastronómico.</p>
        </div>

        <section id="reservaciones-restaurante" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Restaurante</span>
                    <h3>Reservaciones de restaurante</h3>
                    <p>Reservaciones registradas en La Bamba.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Reservaciones de Restaurante (La Bamba)</span>
                    <a href="/restaurante#reservaciones" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Teléfono</th>
                                    <th>Fecha</th>
                                    <th>Personas</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($reservas_restaurante)): ?>
                                    <?php foreach ($reservas_restaurante as $row): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                                            <td><?= htmlspecialchars($row['telefono']) ?></td>
                                            <td><?= htmlspecialchars($row['fecha']) ?></td>
                                            <td><?= htmlspecialchars($row['personas']) ?></td>
                                            <td>
                                                <a href="/admin/pdf?tabla=restaurante&id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">PDF</a>
                                                <a href="/admin/editar?tabla=restaurante&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                                <a href="/admin/eliminar?tabla=restaurante&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center">No hay reservaciones registradas.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section id="menu" class="admin-section" data-admin-section>
            <div class="admin-section-heading">
                <div>
                    <span class="admin-eyebrow">Restaurante</span>
                    <h3>Menú</h3>
                    <p>Platillos ofrecidos en La Bamba.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-burgundy text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Menú del Restaurante (La Bamba)</span>
                    <a href="/menu/nueva" class="btn btn-gold btn-sm text-dark fw-semibold">+ Nuevo</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Imagen</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($menu)): ?>
                                    <?php foreach ($menu as $row): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                                            <td><?= htmlspecialchars($row['descripcion']) ?></td>
                                            <td><?= htmlspecialchars($row['categoria']) ?></td>
                                            <td>$<?= number_format((float)$row['precio'], 2) ?></td>
                                            <td><img src="<?= htmlspecialchars($row['imagen']) ?>" style="width: 60px; height: 40px; object-fit: cover;"></td>
                                            <td>
                                                <a href="/admin/editar?tabla=menu&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                                <a href="/admin/eliminar?tabla=menu&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center">No hay platillos registrados.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/admin-panel.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales/es.global.min.js"></script>
    <script>
        const calendarEl = document.getElementById('calendarioReservas');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            height: 550,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,listWeek'
            },
            events: <?= $eventosCalendario ?>
        });
        calendar.render();

        new Chart(document.getElementById('graficaHabitaciones'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_column($datosHabitacion, 'habitacion')); ?>,
                datasets: [{
                    label: 'Reservaciones',
                    data: <?php echo json_encode(array_map('intval', array_column($datosHabitacion, 'total'))); ?>,
                    backgroundColor: ['#9b1b22', '#c5a059', '#343a40', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        new Chart(document.getElementById('graficaEventos'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($datosEventos, 'tipo_evento')); ?>,
                datasets: [{
                    label: 'Invitados',
                    data: <?php echo json_encode(array_map('intval', array_column($datosEventos, 'total_invitados'))); ?>,
                    backgroundColor: '#9b1b22'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });

        new Chart(document.getElementById('graficaMenu'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($datosMenu, 'categoria')); ?>,
                datasets: [{
                    label: 'Platillos',
                    data: <?php echo json_encode(array_map('intval', array_column($datosMenu, 'total'))); ?>,
                    backgroundColor: '#c5a059'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>

<?php
$eventoModalOrigen = 'dashboard';
require __DIR__ . '/partials/evento_modal.php';
?>

</body>
</html>
