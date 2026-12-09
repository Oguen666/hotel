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
        <p>Confirmación de Reservación - Restaurante La Bamba</p>
    </div>

    <table>
        <tr><th>ID de Reservación</th><td><?= htmlspecialchars($registro['id']) ?></td></tr>
        <tr><th>Nombre</th><td><?= htmlspecialchars($registro['nombre']) ?></td></tr>
        <tr><th>Teléfono</th><td><?= htmlspecialchars($registro['telefono']) ?></td></tr>
        <tr><th>Fecha</th><td><?= htmlspecialchars($registro['fecha']) ?></td></tr>
        <tr><th>Personas</th><td><?= htmlspecialchars($registro['personas']) ?></td></tr>
    </table>

    <p class="total">Ingreso estimado: $<?= number_format((float)$ingreso_estimado, 2) ?> MXN (<?= (int)$registro['personas'] ?> persona(s) x $<?= number_format(INGRESO_RESTAURANTE_POR_PERSONA, 2) ?>)</p>

    <div class="footer">
        <p>Este documento es una confirmación generada por el sistema del Gran Hotel Campestre.</p>
        <p>Fecha de generación: <?= date('Y-m-d H:i:s') ?></p>
    </div>
</body>
</html>
