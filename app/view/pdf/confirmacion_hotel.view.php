<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #2f2a25; margin: 24px; }
        .header { border-bottom: 3px solid #8b6a3d; padding-bottom: 14px; margin-bottom: 18px; }
        .brand { color: #7b1e1e; margin: 0; font-size: 24px; letter-spacing: 0.5px; }
        .subtitle { margin: 4px 0 0; font-size: 13px; color: #6a625a; }
        .folio-box { margin-top: 10px; padding: 10px 12px; background: #faf6f1; border: 1px solid #eadfce; }
        .folio-label { font-size: 10px; color: #7a6a58; text-transform: uppercase; letter-spacing: 1px; }
        .folio { font-size: 18px; color: #7b1e1e; font-weight: bold; margin-top: 2px; }
        .section-title { margin: 18px 0 8px; font-size: 12px; color: #7b1e1e; font-weight: bold; text-transform: uppercase; letter-spacing: 0.6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 9px 10px; border-bottom: 1px solid #e6ddd1; text-align: left; vertical-align: top; }
        th { width: 38%; color: #5d5349; background: #fbf8f4; font-weight: normal; }
        .total-box { margin-top: 18px; padding: 14px 16px; background: #7b1e1e; color: #ffffff; }
        .total-label { font-size: 11px; opacity: 0.9; }
        .total-value { font-size: 20px; font-weight: bold; margin-top: 4px; }
        .nota { margin-top: 16px; font-size: 10px; color: #6a625a; line-height: 1.5; }
        .footer { margin-top: 28px; padding-top: 10px; border-top: 1px solid #eadfce; text-align: center; font-size: 10px; color: #7a736c; }
    </style>
</head>
<body>
    <?php
        $folio = 'HC-' . str_pad((string)($registro['id'] ?? '0'), 6, '0', STR_PAD_LEFT);
        $fechaEntrada = !empty($registro['fecha_entrada']) ? date('d/m/Y', strtotime($registro['fecha_entrada'])) : 'No disponible';
        $fechaSalida = !empty($registro['fecha_salida']) ? date('d/m/Y', strtotime($registro['fecha_salida'])) : 'No disponible';
        $noches = isset($registro['noches']) && $registro['noches'] !== null && $registro['noches'] !== '' ? (int)$registro['noches'] : null;
        $total = isset($registro['total']) && $registro['total'] !== null && $registro['total'] !== '' ? (float)$registro['total'] : (float)$ingreso_estimado;
        $moneda = !empty($registro['moneda']) ? $registro['moneda'] : 'MXN';
        $estadoPago = ($registro['estado_pago'] ?? '') === 'pagado' ? 'Pagado' : 'Registrado';
    ?>
    <div class="header">
        <h1 class="brand">Gran Hotel Campestre</h1>
        <p class="subtitle">Comprobante de reservación</p>
        <div class="folio-box">
            <div class="folio-label">Folio de reservación</div>
            <div class="folio"><?= htmlspecialchars($folio) ?></div>
        </div>
    </div>

    <div class="section-title">Datos del huésped</div>
    <table>
        <tr><th>Nombre</th><td><?= htmlspecialchars($registro['nombre'] ?? '') ?></td></tr>
        <tr><th>Correo</th><td><?= htmlspecialchars($registro['correo'] ?? '') ?></td></tr>
    </table>

    <div class="section-title">Detalle de la estancia</div>
    <table>
        <tr><th>Habitación</th><td><?= htmlspecialchars($registro['habitacion'] ?? '') ?></td></tr>
        <tr><th>Fecha de entrada</th><td><?= htmlspecialchars($fechaEntrada) ?></td></tr>
        <tr><th>Fecha de salida</th><td><?= htmlspecialchars($fechaSalida) ?></td></tr>
        <tr><th>Noches</th><td><?= $noches !== null ? htmlspecialchars((string)$noches) : 'Por confirmar' ?></td></tr>
        <tr><th>Estado del pago</th><td><?= htmlspecialchars($estadoPago) ?></td></tr>
    </table>

    <div class="total-box">
        <div class="total-label">Total de la reservación</div>
        <div class="total-value">$<?= number_format($total, 2) ?> <?= htmlspecialchars($moneda) ?></div>
    </div>

    <p class="nota">Presenta este comprobante en recepción al momento de tu llegada. Si necesitas hacer algún cambio en tu reservación, contáctanos respondiendo a este correo o por nuestros medios oficiales.</p>

    <div class="footer">
        <p>Gran Hotel Campestre · Celaya, Guanajuato</p>
        <p>Comprobante generado el <?= date('d/m/Y H:i') ?></p>
    </div>
</body>
</html>
