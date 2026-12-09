ALTER TABLE reservas_hotel
    ADD COLUMN habitacion_id INT NULL AFTER habitacion,
    ADD COLUMN precio_noche DECIMAL(10,2) NULL AFTER habitacion_id,
    ADD COLUMN noches INT NOT NULL DEFAULT 1 AFTER precio_noche,
    ADD COLUMN total DECIMAL(10,2) NULL AFTER noches,
    ADD COLUMN moneda VARCHAR(3) NOT NULL DEFAULT 'MXN' AFTER total,
    ADD COLUMN estado_pago ENUM('pendiente','pagado','cancelado') NULL DEFAULT NULL AFTER moneda,
    ADD COLUMN paypal_order_id VARCHAR(64) NULL AFTER estado_pago,
    ADD COLUMN paypal_capture_id VARCHAR(64) NULL AFTER paypal_order_id,
    ADD COLUMN pagado_en DATETIME NULL AFTER paypal_capture_id,
    ADD UNIQUE KEY uq_reservas_paypal_order (paypal_order_id);
