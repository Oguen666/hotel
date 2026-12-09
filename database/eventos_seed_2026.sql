ALTER TABLE reservas_eventos
    ADD COLUMN IF NOT EXISTS descripcion TEXT NULL AFTER num_invitados;

TRUNCATE TABLE reservas_eventos;

INSERT INTO reservas_eventos (nombre_organizador, tipo_evento, fecha_evento, num_invitados, descripcion, estado, creado_en) VALUES
('Familia Torres Salinas', 'Boda', '2026-01-18 13:00:00', 160, 'Comida del restaurante de 3 tiempos, 4 toldos en jardín, 16 mesas redondas y 160 sillas Tiffany.', 'autorizado', '2025-11-20 10:15:00'),
('Valeria Montserrat Ruiz', 'XV años', '2026-02-07 18:00:00', 140, 'Cena del restaurante, 14 mesas con mantelería vino, 140 sillas, pista central y mesa para pastel.', 'autorizado', '2025-12-15 12:40:00'),
('Grupo Logístico del Bajío', 'Evento empresarial', '2026-02-21 09:30:00', 90, 'Desayuno ejecutivo del restaurante, montaje tipo escuela con 90 sillas, proyector y estación de café.', 'autorizado', '2026-01-10 16:20:00'),
('Mariana López Cervantes', 'Cumpleaños', '2026-04-11 17:00:00', 55, 'Taquiza y entradas del restaurante, 2 toldos medianos en terraza y 60 sillas con 6 mesas.', 'autorizado', '2026-03-02 11:05:00'),
('Andrea y Ricardo', 'Boda', '2026-05-09 14:00:00', 190, 'Banquete del restaurante para 190 personas, 5 toldos grandes, 19 mesas, 190 sillas y área para grupo musical.', 'autorizado', '2026-03-25 09:50:00'),
('Colegio de Arquitectos de Celaya', 'Conferencia', '2026-05-23 10:00:00', 75, 'Servicio de café y bocadillos del restaurante, 75 sillas en auditorio, 2 micrófonos y pantalla.', 'autorizado', '2026-04-18 14:10:00'),
('Familia Hernández Naranjo', 'Aniversario', '2026-06-13 19:00:00', 80, 'Cena de 2 tiempos del restaurante, 2 toldos en jardín, 8 mesas redondas y 80 sillas.', 'autorizado', '2026-05-05 10:30:00'),
('Camila Fernanda Pérez', 'XV años', '2026-08-15 18:30:00', 130, 'Menú juvenil del restaurante, 3 toldos, 13 mesas, 130 sillas y mesa de postres.', 'autorizado', '2026-06-20 15:45:00'),
('Corporativo Agrícola del Centro', 'Reunión de trabajo', '2026-08-29 09:00:00', 40, 'Comida ejecutiva del restaurante, montaje en herradura para 40 sillas y servicio continuo de agua y café.', 'autorizado', '2026-07-10 12:25:00'),
('Paola y Emilio', 'Boda', '2026-09-05 15:00:00', 170, 'Menú campestre del restaurante, 4 toldos, 17 mesas, 170 sillas y montaje de ceremonia en jardín.', 'autorizado', '2026-07-22 17:10:00'),
('Jorge Luis Martínez', 'Cumpleaños', '2026-09-19 18:00:00', 60, 'Parrillada del restaurante, 2 toldos en área verde, 6 mesas y 60 sillas.', 'autorizado', '2026-08-05 11:35:00'),
('Cámara de Comercio de Celaya', 'Evento empresarial', '2026-11-14 10:30:00', 110, 'Desayuno formal del restaurante, 11 mesas redondas, 110 sillas, estrado y sonido.', 'autorizado', '2026-09-28 09:20:00'),
('Fernanda y Alejandro', 'Boda', '2026-12-05 14:30:00', 200, 'Banquete completo del restaurante, 5 toldos con iluminación cálida, 20 mesas, 200 sillas y calentadores de exterior.', 'autorizado', '2026-10-18 16:00:00'),
('Distribuidora del Bajío', 'Cena de fin de año', '2026-12-19 20:00:00', 95, 'Cena navideña del restaurante, 3 toldos con cortinas, 10 mesas, 95 sillas y barra de bebidas sin alcohol.', 'autorizado', '2026-11-02 10:45:00'),
('Regina Sofía Aguilar', 'XV años', '2027-02-13 18:00:00', 150, 'Cena de 3 tiempos del restaurante, 4 toldos, 15 mesas, 150 sillas y pista de baile.', 'autorizado', '2026-11-15 13:30:00'),
('María José y Daniel', 'Boda', '2027-05-22 15:00:00', 180, 'Banquete del restaurante, 4 toldos en jardín principal, 18 mesas, 180 sillas y área de recepción.', 'autorizado', '2026-11-28 11:50:00');
