<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes de Eventos | Gran Hotel Campestre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="bg-marble admin-page">
<?php
$adminSidebarActive = 'solicitudes';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="admin-main">
    <div class="container-fluid">
        <div class="admin-section-heading">
            <div>
                <span class="admin-eyebrow">Hotel</span>
                <h3>Solicitudes de eventos</h3>
                <p>Agenda eventos y autoriza las solicitudes pendientes.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge text-bg-warning fs-6"><?= count($pendientes) ?> pendiente(s)</span>
                <button type="button" class="btn btn-gold text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAgendarEvento">
                    <i class="fa-solid fa-calendar-plus me-1"></i>Agendar un evento
                </button>
            </div>
        </div>

        <?php if (isset($_GET['creado'])): ?>
            <div class="alert alert-success">Evento agendado y autorizado correctamente.</div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-burgundy text-white fw-bold">
                <i class="fa-solid fa-clock me-1"></i> Pendientes de autorización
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
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pendientes)): ?>
                                <?php foreach ($pendientes as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_organizador']) ?></td>
                                        <td><?= htmlspecialchars($row['tipo_evento']) ?></td>
                                        <td><?= htmlspecialchars($row['fecha_evento']) ?></td>
                                        <td><?= htmlspecialchars($row['num_invitados']) ?></td>
                                        <td><?= htmlspecialchars(trim((string)($row['descripcion'] ?? '')) !== '' ? $row['descripcion'] : '—') ?></td>
                                        <td>
                                            <form action="/admin/eventos/autorizar" method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="origen" value="eventos">
                                                <button type="submit" class="btn btn-sm btn-success">Autorizar</button>
                                            </form>
                                            <form action="/admin/eventos/rechazar" method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="origen" value="eventos">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Rechazar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center py-4">No hay solicitudes pendientes.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fa-solid fa-circle-check me-1"></i> Eventos autorizados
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($autorizados)): ?>
                                <?php foreach ($autorizados as $row): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_organizador']) ?></td>
                                        <td><?= htmlspecialchars($row['tipo_evento']) ?></td>
                                        <td><?= htmlspecialchars($row['fecha_evento']) ?></td>
                                        <td><?= htmlspecialchars($row['num_invitados']) ?></td>
                                        <td><?= htmlspecialchars(trim((string)($row['descripcion'] ?? '')) !== '' ? $row['descripcion'] : '—') ?></td>
                                        <td><span class="badge text-bg-success">Autorizado</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center py-4">Aún no hay eventos autorizados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
$eventoModalOrigen = 'solicitudes';
require __DIR__ . '/partials/evento_modal.php';
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/admin-panel.js"></script>

</body>
</html>
