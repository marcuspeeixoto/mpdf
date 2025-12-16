<?php
require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("libs/db_libsys.php");
require_once("std/db_stdClass.php");
require_once("classes/db_pcorcam_classe.php");
include("libs/PHPExcel/Classes/PHPExcel.php");

// Objeto principal
$clpcorcam   = new cl_pcorcam();
$objPHPExcel = new PHPExcel();
$sheet       = $objPHPExcel->getActiveSheet();

// Estilos
$styleCabecalho = [
  'borders' => [
    'allborders' => [
      'style' => PHPExcel_Style_Border::BORDER_THIN,
      'color' => ['argb' => 'FF000000'],
    ],
  ],
  'fill' => [
    'type' => PHPExcel_Style_Fill::FILL_SOLID,
    'color' => ['argb' => 'FF316648'],
  ],
  'font' => [
    'size' => 10,
    'bold' => true,
    'color' => ['argb' => 'FFFFFFFF'],
  ],
  'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
];

$styleLinhas = [
  'borders' => [
    'allborders' => [
      'style' => PHPExcel_Style_Border::BORDER_THIN,
      'color' => ['argb' => 'FF000000'],
    ],
  ],
  'font' => ['size' => 10],
  'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT],
];

// Cabeçalhos das colunas na linha 1
$sheet->setCellValue('A1', 'Ordem');
$sheet->setCellValue('B1', 'Cod Material');
$sheet->setCellValue('C1', 'Reduzido do Desdobramento');
$sheet->setCellValue('D1', 'Controlado por Quantidade');
$sheet->setCellValue('E1', 'Quantidade');

$sheet->getStyle('A1:E1')->applyFromArray($styleCabecalho);

// Largura das colunas
$colWidths = ['A' => 20, 'B' => 20, 'C' => 30, 'D' => 25, 'E' => 20];
foreach ($colWidths as $col => $width) {
  $sheet->getColumnDimension($col)->setWidth($width);
}

// Estilo e liberação das linhas para edição
$sheet->getStyle('A2:E1000')->applyFromArray($styleLinhas);
$sheet->getStyle('A2:E1000')->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);
$sheet->getStyle('A2:E1000')->getAlignment()->setWrapText(true);

// Proteção do cabeçalho
$sheet->getProtection()->setSheet(true);
$sheet->protectCells('A1:E1', 'php');

// Nome da aba
$sheet->setTitle('Dados do item');

// Envio do arquivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=planilha_da_solicitacao_".$numero.".xlsx");
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
