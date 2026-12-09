<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/../../../app/helpers/api.php';
require_once __DIR__ . '/../../../app/models/Restaurante.php';

$app = new Restaurante();
$metodo = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$datos = [];

switch ($metodo) {
    case 'POST':
        if (isset($id) && is_numeric($id)) {
            $datos['afectados'] = $app->update($id, apiDatos());
            $datos['mensaje'] = 'Se ha actualizado el registro ' . $id;
            $datos['registro'] = $app->getOne($id);
        } else {
            $datos = $app->create(apiDatos());
            $datos['mensaje'] = 'Se ha creado el registro';
        }
        break;

    case 'PUT':
        if (isset($id) && is_numeric($id)) {
            $datos['afectados'] = $app->update($id, apiDatos());
            $datos['mensaje'] = 'Se ha actualizado el registro ' . $id;
            $datos['registro'] = $app->getOne($id);
        } else {
            $datos = ['error' => 'ID no válido para actualizar.'];
        }
        break;

    case 'DELETE':
        if (isset($id) && is_numeric($id)) {
            $datos['afectados'] = $app->delete($id);
            $datos['mensaje'] = 'Se ha eliminado el registro ' . $id;
        } else {
            $datos = ['error' => 'ID no válido para eliminar.'];
        }
        break;

    case 'GET':
    default:
        if (isset($id) && is_numeric($id)) {
            $datos = $app->getOne($id);
        } else {
            $datos = $app->getAll();
        }
        break;
}

echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
