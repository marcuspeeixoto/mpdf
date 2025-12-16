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

// Criação do objeto Excel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Cabeçalho
$sheet->setCellValue('A1', 'Cod. Material');
$sheet->getStyle('A1')->applyFromArray($styleCabecalho);
$sheet->getColumnDimension('A')->setWidth(20);

// Aplicar estilo nas linhas de A2 até A1000
$sheet->getStyle('A2:A1000')->applyFromArray($styleLinhas);

// PROTEÇÃO
$protection = $sheet->getProtection();
$protection->setSheet(true); // Ativa proteção da planilha

// Desbloqueia células da coluna A, exceto A1
for ($i = 2; $i <= 1000; $i++) {
  $sheet->getStyle('A' . $i)->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);
}

// Título da aba
$sheet->setTitle('Itens');

// Envio do arquivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=planilha_de_itens_".$pc11_numero.".xlsx");
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
