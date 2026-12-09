<?php
$mostrarModalEvento = !empty($eventoErrores) || isset($_GET['nuevo']);
$datosEvento = $eventoDatos ?? [];
?>
<div class="modal fade" id="modalAgendarEvento" tabindex="-1" aria-labelledby="modalAgendarEventoLabel" aria-hidden="true" data-abrir="<?= $mostrarModalEvento ? '1' : '0' ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="/admin/eventos/guardar" method="POST">
                <div class="modal-header bg-burgundy text-white">
                    <div>
                        <span class="admin-eyebrow text-warning">Hotel</span>
                        <h5 class="modal-title" id="modalAgendarEventoLabel">Agendar un evento</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($eventoErrores)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($eventoErrores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="eventoOrganizador" class="form-label">Nombre del organizador</label>
                            <input type="text" class="form-control" id="eventoOrganizador" name="nombre_organizador" maxlength="100" value="<?= htmlspecialchars($datosEvento['nombre_organizador'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="eventoTipo" class="form-label">Tipo de evento</label>
                            <input type="text" class="form-control" id="eventoTipo" name="tipo_evento" maxlength="50" placeholder="Boda, XV años, conferencia..." value="<?= htmlspecialchars($datosEvento['tipo_evento'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="eventoFecha" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="eventoFecha" name="fecha_evento" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($datosEvento['fecha_evento'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="eventoInvitados" class="form-label">Número de invitados</label>
                            <input type="number" class="form-control" id="eventoInvitados" name="num_invitados" min="1" max="1000" value="<?= htmlspecialchars($datosEvento['num_invitados'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="eventoDescripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="eventoDescripcion" name="descripcion" rows="3" maxlength="1000"><?= htmlspecialchars($datosEvento['descripcion'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="origen" value="<?= htmlspecialchars($eventoModalOrigen ?? 'dashboard') ?>">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-gold text-dark fw-semibold">
                        <i class="fa-solid fa-calendar-plus me-1"></i>Agendar evento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalAgendarEvento');
    if (modal && modal.dataset.abrir === '1' && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(modal).show();
    }
});
</script>
