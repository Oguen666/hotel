<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

function crearHoja($sheet, $titulo, $encabezados, $filas, $anchoColumnas = []) {
    $sheet->setTitle($titulo);
    $col = 'A';
    foreach ($encabezados as $enc) {
        $sheet->setCellValue($col . '1', $enc);
        $sheet->getStyle($col . '1')->getFont()->setBold(true);
        $sheet->getStyle($col . '1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('7B1E1E');
        $sheet->getStyle($col . '1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($col . '1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        if (isset($anchoColumnas[$col])) {
            $sheet->getColumnDimension($col)->setWidth($anchoColumnas[$col]);
        } else {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $col++;
    }

    $filaNum = 2;
    foreach ($filas as $fila) {
        $col = 'A';
        foreach ($fila as $valor) {
            $sheet->setCellValue($col . $filaNum, $valor);
            $col++;
        }
        $filaNum++;
    }

    return $filaNum;
}

function exportarReporteExcel($hotel, $restaurante, $eventos, $corte) {
    $spreadsheet = new Spreadsheet();

    $filasHotel = [];
    $totalHotel = 0.0;
    foreach ($hotel as $r) {
        $ingreso = (float)($r['ingreso_estimado'] ?? 0);
        $totalHotel += $ingreso;
        $filasHotel[] = [$r['id'], $r['nombre'], $r['correo'], $r['habitacion'], $r['fecha_entrada'], $ingreso];
    }
    $filasHotel[] = ['', '', '', '', 'TOTAL', $totalHotel];
    crearHoja($spreadsheet->getActiveSheet(), 'Reservas Hotel',
        ['ID', 'Nombre', 'Correo', 'Habitación', 'Fecha Entrada', 'Ingreso Estimado'],
        $filasHotel, ['B' => 22, 'C' => 28, 'D' => 18, 'E' => 20, 'F' => 16]);

    $sheetRest = $spreadsheet->createSheet();
    $filasRest = [];
    $totalRest = 0.0;
    foreach ($restaurante as $r) {
        $ingreso = ((int)($r['personas'] ?? 0)) * INGRESO_RESTAURANTE_POR_PERSONA;
        $totalRest += $ingreso;
        $filasRest[] = [$r['id'], $r['nombre'], $r['telefono'], $r['fecha'], (int)$r['personas'], $ingreso];
    }
    $filasRest[] = ['', '', '', '', 'TOTAL', $totalRest];
    crearHoja($sheetRest, 'Reservas Restaurante',
        ['ID', 'Nombre', 'Teléfono', 'Fecha', 'Personas', 'Ingreso Estimado'],
        $filasRest, ['B' => 22, 'C' => 18, 'D' => 20, 'F' => 16]);

    $sheetEv = $spreadsheet->createSheet();
    $filasEv = [];
    $totalEv = 0.0;
    foreach ($eventos as $r) {
        $ingreso = ((int)($r['num_invitados'] ?? 0)) * INGRESO_EVENTO_POR_INVITADO;
        $totalEv += $ingreso;
        $filasEv[] = [$r['id'], $r['nombre_organizador'], $r['tipo_evento'], $r['fecha_evento'], (int)$r['num_invitados'], $ingreso];
    }
    $filasEv[] = ['', '', '', '', 'TOTAL', $totalEv];
    crearHoja($sheetEv, 'Reservas Eventos',
        ['ID', 'Organizador', 'Tipo Evento', 'Fecha Evento', 'Invitados', 'Ingreso Estimado'],
        $filasEv, ['B' => 22, 'C' => 18, 'D' => 20, 'F' => 16]);

    $sheetRes = $spreadsheet->createSheet();
    $sheetRes->setTitle('Resumen Corte Caja');
    $sheetRes->setCellValue('A1', 'RESUMEN DE VENTAS Y CORTE DE CAJA');
    $sheetRes->mergeCells('A1:B1');
    $sheetRes->getStyle('A1')->getFont()->setBold(true)->setSize(14);

    $fila = 3;
    $sheetRes->setCellValue('A' . $fila, 'Generado el:');
    $sheetRes->setCellValue('B' . $fila, date('Y-m-d H:i:s'));
    $fila += 2;

    $sheetRes->setCellValue('A' . $fila, 'INGRESO TOTAL POR TIPO');
    $sheetRes->getStyle('A' . $fila)->getFont()->setBold(true);
    $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Hotel');        $sheetRes->setCellValue('B' . $fila, $totalHotel); $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Restaurante');  $sheetRes->setCellValue('B' . $fila, $totalRest);  $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Eventos');      $sheetRes->setCellValue('B' . $fila, $totalEv);    $fila++;
    $sheetRes->setCellValue('A' . $fila, 'TOTAL GENERAL');
    $sheetRes->getStyle('A' . $fila)->getFont()->setBold(true);
    $sheetRes->setCellValue('B' . $fila, $totalHotel + $totalRest + $totalEv);
    $sheetRes->getStyle('B' . $fila)->getFont()->setBold(true);
    $fila += 2;

    $sheetRes->setCellValue('A' . $fila, 'CORTE DE CAJA (ÚLTIMAS ' . $corte['horas'] . ' HORAS)');
    $sheetRes->getStyle('A' . $fila)->getFont()->setBold(true);
    $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Inicio de jornada'); $sheetRes->setCellValue('B' . $fila, $corte['inicio']); $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Fin de jornada');    $sheetRes->setCellValue('B' . $fila, $corte['fin']);    $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Registros Hotel');        $sheetRes->setCellValue('B' . $fila, $corte['conteo_hotel']);        $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Ingreso Hotel');          $sheetRes->setCellValue('B' . $fila, $corte['ingreso_hotel']);       $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Registros Restaurante');  $sheetRes->setCellValue('B' . $fila, $corte['conteo_restaurante']);  $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Ingreso Restaurante');    $sheetRes->setCellValue('B' . $fila, $corte['ingreso_restaurante']); $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Registros Eventos');      $sheetRes->setCellValue('B' . $fila, $corte['conteo_eventos']);      $fila++;
    $sheetRes->setCellValue('A' . $fila, 'Ingreso Eventos');        $sheetRes->setCellValue('B' . $fila, $corte['ingreso_eventos']);     $fila++;
    $sheetRes->setCellValue('A' . $fila, 'TOTAL CORTE DE CAJA');
    $sheetRes->getStyle('A' . $fila)->getFont()->setBold(true);
    $sheetRes->setCellValue('B' . $fila, $corte['total_ingreso']);
    $sheetRes->getStyle('B' . $fila)->getFont()->setBold(true);

    $sheetRes->getColumnDimension('A')->setWidth(30);
    $sheetRes->getColumnDimension('B')->setWidth(22);
    foreach (['B4', 'B5', 'B6', 'B7'] as $c) {
        $sheetRes->getStyle($c)->getNumberFormat()->setFormatCode('#,##0.00');
    }
    $filaMonedaInicio = 11;
    foreach (['B12', 'B14', 'B16', 'B17'] as $c) {
        $sheetRes->getStyle($c)->getNumberFormat()->setFormatCode('#,##0.00');
    }

    $spreadsheet->setActiveSheetIndex(0);

    $filename = 'reporte_hotel_' . date('Y-m-d_His') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
