<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #7b1e1e; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #7b1e1e; margin: 0; font-size: 20px; }
        .header p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f5f5f5; width: 35%; }
        .total { margin-top: 20px; font-size: 14px; font-weight: bold; color: #7b1e1e; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Gran Hotel Campestre</h1>
        <p>Confirmación de Reservación de Evento</p>
    </div>

    <table>
        <tr><th>ID de Reservación</th><td><?= htmlspecialchars($registro['id']) ?></td></tr>
        <tr><th>Organizador</th><td><?= htmlspecialchars($registro['nombre_organizador']) ?></td></tr>
        <tr><th>Tipo de Evento</th><td><?= htmlspecialchars($registro['tipo_evento']) ?></td></tr>
        <tr><th>Fecha del Evento</th><td><?= htmlspecialchars($registro['fecha_evento']) ?></td></tr>
        <tr><th>Número de Invitados</th><td><?= htmlspecialchars($registro['num_invitados']) ?></td></tr>
    </table>

    <p class="total">Ingreso estimado: $<?= number_format((float)$ingreso_estimado, 2) ?> MXN (<?= (int)$registro['num_invitados'] ?> invitado(s) x $<?= number_format(INGRESO_EVENTO_POR_INVITADO, 2) ?>)</p>

    <div class="footer">
        <p>Este documento es una confirmación generada por el sistema del Gran Hotel Campestre.</p>
        <p>Fecha de generación: <?= date('Y-m-d H:i:s') ?></p>
    </div>
</body>
</html>
