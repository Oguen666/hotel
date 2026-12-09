<?php
function apiDatos() {
    $datos = [];

    if (isset($_POST['data']) && is_array($_POST['data'])) {
        $datos = $_POST['data'];
    } elseif (!empty($_POST)) {
        $datos = $_POST;
    } else {
        $cuerpo = file_get_contents('php://input');

        if ($cuerpo !== false && trim($cuerpo) !== '') {
            $json = json_decode($cuerpo, true);

            if (is_array($json)) {
                if (isset($json['data']) && is_array($json['data'])) {
                    $datos = $json['data'];
                } else {
                    $datos = $json;
                }
            } else {
                parse_str($cuerpo, $form);
                if (isset($form['data']) && is_array($form['data'])) {
                    $datos = $form['data'];
                } else {
                    $datos = $form;
                }
            }
        }
    }

    return $datos;
}
?>