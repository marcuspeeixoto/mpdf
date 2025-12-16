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

$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

$sheet->setCellValue('A1', 'Sequencia');
$sheet->setCellValue('B1', 'Cod. Material');
$sheet->setCellValue('C1', 'Quantidade');

// Aplica estilo ao cabeçalho
$sheet->getStyle('A1:C1')->applyFromArray($styleCabecalho);

// Ajusta largura
$sheet->getColumnDimension('A')->setWidth(30);
$sheet->getColumnDimension('B')->setWidth(30);
$sheet->getColumnDimension('C')->setWidth(30);

$sheet->setTitle('Dados do item');

// Preenche dados
$result = db_query("select pc11_seq,pc16_codmater,pc17_unid from solicitem
inner join solicitempcmater on pc16_solicitem = pc11_codigo
inner join solicitemunid on pc17_codigo = pc11_codigo
where pc11_numero = $pc11_numero");

if (pg_numrows($result) != 0) {
    $numrows = pg_numrows($result);
    $numcell = 1;

    for ($i = 0; $i < $numrows; $i++) {
        $item = db_utils::fieldsMemory($result, $i);
        $linha = $numcell + 1;

        $sheet->setCellValue("A$linha", $item->pc11_seq);
        $sheet->setCellValue("B$linha", $item->pc16_codmater);

        $numcell++;
    }

    // Aplica estilo para todas as linhas preenchidas com dados
    $sheet->getStyle("A2:C" . ($numrows + 1))->applyFromArray($styleLinhas);
}

header('Content-Type: application/vnd.ms-excel');
header("Content-Disposition: attachment;filename=planilha_itens_estimativa.xlsx");
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
