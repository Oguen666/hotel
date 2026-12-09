ALTER TABLE reservas_eventos
    ADD COLUMN IF NOT EXISTS estado ENUM('pendiente', 'autorizado', 'rechazado') NOT NULL DEFAULT 'autorizado' AFTER num_invitados;

UPDATE reservas_eventos SET estado = 'autorizado' WHERE estado IS NULL OR estado = '';

ALTER TABLE reservas_eventos
    MODIFY COLUMN estado ENUM('pendiente', 'autorizado', 'rechazado') NOT NULL DEFAULT 'pendiente';

ALTER TABLE reservas_eventos
    ADD INDEX IF NOT EXISTS idx_eventos_estado (estado);
