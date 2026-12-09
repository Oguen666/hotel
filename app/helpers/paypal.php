<?php
require_once __DIR__ . '/../config/paypal.php';

function paypalPeticion($metodo, $ruta, $cuerpo = null, $token = null) {
    $ch = curl_init(PAYPAL_API_BASE . $ruta);
    $headers = ['Content-Type: application/json', 'Accept: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $metodo,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);

    if ($cuerpo !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($cuerpo));
    }

    $respuesta = curl_exec($ch);
    $codigo = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($respuesta === false) {
        throw new RuntimeException('No se pudo conectar con PayPal: ' . $error);
    }

    $datos = json_decode($respuesta, true);
    if (!is_array($datos)) {
        $datos = [];
    }

    if ($codigo < 200 || $codigo >= 300) {
        $detalle = $datos['details'][0]['description'] ?? $datos['error_description'] ?? $datos['message'] ?? 'Error de PayPal';
        throw new RuntimeException($detalle);
    }

    if (empty($datos)) {
        throw new RuntimeException('Respuesta inválida de PayPal.');
    }

    return $datos;
}

function paypalToken() {
    $credenciales = base64_encode(PAYPAL_CLIENT_ID . ':' . PAYPAL_CLIENT_SECRET);
    $ch = curl_init(PAYPAL_API_BASE . '/v1/oauth2/token');

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => 'grant_type=client_credentials',
        CURLOPT_HTTPHEADER     => [
            'Authorization: Basic ' . $credenciales,
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json',
        ],
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);

    $respuesta = curl_exec($ch);
    $codigo = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($respuesta === false) {
        throw new RuntimeException('No se pudo conectar con PayPal: ' . $error);
    }

    $datos = json_decode($respuesta, true);
    if (!is_array($datos)) {
        $datos = [];
    }

    if ($codigo < 200 || $codigo >= 300 || empty($datos['access_token'])) {
        $detalle = $datos['error_description'] ?? $datos['message'] ?? 'No se obtuvo token de PayPal';
        throw new RuntimeException($detalle);
    }

    return $datos['access_token'];
}

function paypalCrearOrden($total, $moneda, $referencia, $descripcion) {
    $token = paypalToken();
    $cuerpo = [
        'intent' => 'CAPTURE',
        'purchase_units' => [[
            'reference_id' => (string) $referencia,
            'custom_id'    => (string) $referencia,
            'description'  => mb_substr($descripcion, 0, 127),
            'amount'       => [
                'currency_code' => $moneda,
                'value'         => number_format((float) $total, 2, '.', ''),
            ],
        ]],
        'application_context' => [
            'brand_name'          => PAYPAL_BRAND_NAME,
            'locale'              => 'es-MX',
            'shipping_preference' => 'NO_SHIPPING',
            'user_action'         => 'PAY_NOW',
        ],
    ];

    return paypalPeticion('POST', '/v2/checkout/orders', $cuerpo, $token);
}

function paypalCapturarOrden($orderId) {
    $token = paypalToken();
    return paypalPeticion('POST', '/v2/checkout/orders/' . rawurlencode($orderId) . '/capture', (object) [], $token);
}
