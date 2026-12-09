ALTER TABLE reservas_eventos
    ADD COLUMN IF NOT EXISTS descripcion TEXT NULL AFTER num_invitados;
