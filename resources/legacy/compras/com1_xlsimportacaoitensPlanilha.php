<?php
// ini_set('display_errors', 'on');
require_once("libs/db_stdlib.php");
require_once("libs/db_utils.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("libs/db_libsys.php");
require_once("std/db_stdClass.php");
require_once("classes/db_pcorcam_classe.php");
include("libs/PHPExcel/Classes/PHPExcel.php");

$oGet        = db_utils::postMemory($_GET);
$clpcorcam   = new cl_pcorcam();
$objPHPExcel = new PHPExcel();
$sheet       = $objPHPExcel->getActiveSheet();

/**
 * Caracteres a substituir (acento, símbolos etc.)
 */
$what = array(
  'ä','ã','à','á','â','ê','ë','è','é','ï','ì','í','ö','õ','ò','ó','ô','ü','ù','ú','û',
  'Ä','Ã','À','Á','Â','Ê','Ë','È','É','Ï','Ì','Í','Ö','Õ','Ò','Ó','Ô','Ü','Ù','Ú','Û',
  'ñ','Ñ','ç','Ç','-','(',')',',',';',':','|','!','"', '#','$','%','&','/','=','?','~','^','>','<','ª','°','°', chr(13), chr(10), "'"
);
$by = array(
  'a','a','a','a','a','e','e','e','e','i','i','i','o','o','o','o','o','u','u','u','u',
  'A','A','A','A','A','E','E','E','E','I','I','I','O','O','O','O','O','U','U','U','U',
  'n','N','c','C',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ', ' ', ' ', ' ', ' '
);

/**
 * Estilos
 */
$styleTitulo = [
  'borders' => [
    'allborders' => [
      'style' => PHPExcel_Style_Border::BORDER_THIN,
      'color' => ['argb' => 'FF000000'],
    ],
  ],
  'fill' => [
    'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
    'rotation' => 90,
    'startcolor' => ['argb' => 'FFFFFFFF'],
    'endcolor' => ['argb' => 'FFFFFFFF'],
  ],
  'font' => ['size' => 12, 'bold' => true],
  'alignment' => [
    'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
    'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
  ],
];

// $styleItens2 = [
//   'borders' => [
//     'allborders' => [
//       'style' => PHPExcel_Style_Border::BORDER_THIN,
//       'color' => ['argb' => 'FF000000'],
//     ],
//   ],
//   'fill' => [
//     'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
//     'rotation' => 90,
//     'startcolor' => ['argb' => '00f703'],
//     'endcolor' => ['argb' => 'FFFFFFFF'],
//   ],
//   'font' => ['size' => 10, 'bold' => true],
//   'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
// ];

$styleItens2 = [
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
    'color' => ['argb' => 'FFFFFFFF'], // texto branco para melhor contraste
  ],
  'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
];


$styleItens = [
  'borders' => [
    'allborders' => [
      'style' => PHPExcel_Style_Border::BORDER_THIN,
      'color' => ['argb' => 'FF000000'],
    ],
  ],
  'font' => ['size' => 10],
  'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT],
];

/**
 * Cabeçalho e título
 */
$sheet->setCellValue('A1', db_utils::convertToUtf8('IMPORTAÇÃO DE ITENS'));
$sheet->mergeCells('A1:I5');
$sheet->getStyle('A1:I5')->applyFromArray($styleTitulo);

/**
 * Cabeçalhos das colunas
 */
$sheet->setCellValue('A6', db_utils::convertToUtf8('Descrição do Item (Máx. 80 caracteres)'));
$sheet->setCellValue('B6', db_utils::convertToUtf8('Complemento da Descrição'));
$sheet->setCellValue('C6', db_utils::convertToUtf8('Serviço/Mat. Permanente'));
$sheet->setCellValue('D6', db_utils::convertToUtf8('Cód. Unid. Medida'));
$sheet->setCellValue('E6', db_utils::convertToUtf8('Cód. Subgrupo'));
$sheet->setCellValue('F6', db_utils::convertToUtf8('Item Obra'));
$sheet->setCellValue('G6', db_utils::convertToUtf8('Item Tabela'));
$sheet->setCellValue('H6', db_utils::convertToUtf8('Item Taxa'));
$sheet->setCellValue('I6', db_utils::convertToUtf8('Reduzido'));

$sheet->getStyle('A6:I6')->applyFromArray($styleItens2);

/**
 * Largura das colunas
 */
$colWidths = ['A' => 35, 'B' => 30, 'C' => 25, 'D' => 20, 'E' => 15, 'F' => 10, 'G' => 10, 'H' => 10, 'I' => 10];
foreach ($colWidths as $col => $width) {
  $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($width);
}

/**
 * Proteção
 */
$objPHPExcel->getActiveSheet()->protectCells('A6:I6', 'php');
$objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

/**
 * Estilo das linhas para preenchimento (liberadas para edição)
 */
$sheet->getStyle('A7:I1000')->applyFromArray($styleItens);
$sheet->getStyle('A7:I1000')->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);
$sheet->getStyle('A7:I1000')->getAlignment()->setWrapText(true);


$sheetUnidadeMedida = $objPHPExcel->createSheet();
$sheetSubGrupos     = $objPHPExcel->createSheet();
$sheetDesdobramento = $objPHPExcel->createSheet();
$sheetUnidadeMedida->setTitle('Unidades');
$sheetSubGrupos->setTitle('Subgrupos');
$sheetDesdobramento->setTitle('Desdobramento');

// Aba Unidade

// Título da aba
$sheetUnidadeMedida->setCellValue('A1', str_replace($what, $by, 'UNIDADES DE MEDIDA'));
$sheetUnidadeMedida->mergeCells('A1:B5');
$sheetUnidadeMedida->getStyle('A1:B5')->applyFromArray($styleTitulo);

// Cabeçalhos das colunas
$sheetUnidadeMedida->setCellValue('A6', db_utils::convertToUtf8('Cód. Unidade'));
$sheetUnidadeMedida->setCellValue('B6', db_utils::convertToUtf8('Descrição'));
$sheetUnidadeMedida->getStyle('A6:B6')->applyFromArray($styleItens2);

// Define largura das colunas
$sheetUnidadeMedida->getColumnDimension('A')->setWidth(20);
$sheetUnidadeMedida->getColumnDimension('B')->setWidth(50);

$aUnidades = array();
$rsMatunid = db_query("
                SELECT 
                    m61_codmatunid, 
                    m61_descr
                FROM 
                  matunid
                WHERE 
                  m61_ativo = 't'
                ORDER BY
                  m61_descr;
            ");
for ($i = 0; $i < pg_numrows($rsMatunid); $i++) {
  $matunid = db_utils::fieldsMemory($rsMatunid, $i);
  $aUnidades[] = [$matunid->m61_codmatunid, $matunid->m61_descr];
}

// Estilo das células preenchíveis
$sheetUnidadeMedida->getStyle('A7:B'.(count($aUnidades) + 6))->applyFromArray($styleItens);
$sheetUnidadeMedida->getStyle('A7:B'.(count($aUnidades) + 6))->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);
$sheetUnidadeMedida->getStyle('A7:B'.(count($aUnidades) + 6))->getAlignment()->setWrapText(true);

// Protege a aba, mantendo a edição nas linhas de dados
$sheetUnidadeMedida->protectCells('A6:B6', 'php');
$sheetUnidadeMedida->getProtection()->setSheet(true);

$row = 7;
foreach ($aUnidades as $unidade) {
  $sheetUnidadeMedida->setCellValue("A{$row}", $unidade[0]);
  $sheetUnidadeMedida->setCellValue("B{$row}", $unidade[1]);
  $row++;
}



//Aba Subgrupos
$sheetSubGrupos->setCellValue('A1', db_utils::convertToUtf8('SUBGRUPROS'));
$sheetSubGrupos->mergeCells('A1:B5');
$sheetSubGrupos->getStyle('A1:B5')->applyFromArray($styleTitulo);

// Cabeçalhos das colunas
$sheetSubGrupos->setCellValue('A6', db_utils::convertToUtf8('Cód. Subgrupo'));
$sheetSubGrupos->setCellValue('B6', db_utils::convertToUtf8('Descrição'));
$sheetSubGrupos->getStyle('A6:B6')->applyFromArray($styleItens2);

$sheetSubGrupos->getColumnDimension('A')->setWidth(20);
$sheetSubGrupos->getColumnDimension('B')->setWidth(50);

$aSubgrupos = array();
$rsPcsubgrupo = db_query("SELECT pc04_codsubgrupo, pc04_descrsubgrupo FROM pcsubgrupo WHERE pc04_instit IN (0, " . db_getsession("DB_instit") . ")");

for ($i = 0; $i < pg_numrows($rsPcsubgrupo); $i++) {
  $pcSubgrupo = db_utils::fieldsMemory($rsPcsubgrupo, $i);
  $aSubgrupos[] = [$pcSubgrupo->pc04_codsubgrupo, $pcSubgrupo->pc04_descrsubgrupo];
}

$rowSubgrupos = 7;
foreach ($aSubgrupos as $Subgrupos) {
  $sheetSubGrupos->setCellValue("A{$rowSubgrupos}", $Subgrupos[0]);
  $sheetSubGrupos->setCellValue("B{$rowSubgrupos}", db_utils::convertToUtf8($Subgrupos[1]));
  $rowSubgrupos++;
}


$sheetSubGrupos->getStyle("A7:B" . ($rowSubgrupos - 1))->applyFromArray($styleItens);
$sheetSubGrupos->getStyle("A7:B" . ($rowSubgrupos - 1))
  ->getAlignment()
  ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);


$sheetSubGrupos->protectCells('A6:B6', 'php');
$sheetSubGrupos->getProtection()->setSheet(true);
$sheetSubGrupos->getStyle("A7:B" . ($rowSubgrupos - 1))->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);

// Aba Desdobramento
  $sheetDesdobramento->setCellValue('A1', db_utils::convertToUtf8('DESDOBRAMENTOS'));
  $sheetDesdobramento->mergeCells('A1:C5');

  $sheetDesdobramento->getStyle('A1:C5')->applyFromArray($styleTitulo);
  $sheetDesdobramento->getStyle("A7:C" . ($row - 1))
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

  /**
   * Cabeçalhos das colunas
   */
  $sheetDesdobramento->setCellValue('A6', db_utils::convertToUtf8('Reduzido'));
  $sheetDesdobramento->setCellValue('B6', db_utils::convertToUtf8('Desdobramento'));
  $sheetDesdobramento->setCellValue('C6', db_utils::convertToUtf8('Descrição'));
  $sheetDesdobramento->getStyle("A7:C" . ($row - 1))->applyFromArray($styleItens);
  $sheetDesdobramento->getStyle('A6:C6')->applyFromArray($styleItens2);
  $sheetDesdobramento->getStyle("A7:C" . ($row - 1))->applyFromArray($styleItens);

  $sheetDesdobramento->getColumnDimension('A')->setWidth(20);
  $sheetDesdobramento->getColumnDimension('B')->setWidth(30);
  $sheetDesdobramento->getColumnDimension('C')->setWidth(50);


 $rowDesdobramento = 7;
 $clpcsubgrupo = new cl_pcsubgrupo();
 $sWhereGrupo = "o56_anousu = ".db_getsession("DB_anousu");
 if (!empty($codsubgrupo)) {
     $sWhereGrupo .= " and pc04_codsubgrupo = ".$codsubgrupo;
 }

 $sSqlGrupo = $clpcsubgrupo->sql_query_orcelement(null, "distinct o56_descr, o56_elemento, o56_codele", "o56_elemento", $sWhereGrupo);
 $result    = $clpcsubgrupo->sql_record($sSqlGrupo);
 $numrows   = $clpcsubgrupo->numrows;

 $auxiliar = new cl_pcsubgrupo();
 for ($i = 0; $i < $numrows; $i++) {
     db_fieldsmemory($result, $i);
     $elemento = substr($o56_elemento, 0, 7);

     $sql  = "select distinct(c60_codcon) as o56_codele, c60_estrut as o56_elemento, c60_descr as o56_descr ";
     $sql .= "from conplanoorcamento ";
     $sql .= "inner join conplanoorcamentoanalitica on c61_codcon= c60_codcon and c61_anousu = c60_anousu ";
     $sql .= "where c60_estrut like '$elemento%' and c60_descr not like '%DESATIVADO%' and c60_anousu = ".db_getsession("DB_anousu");
     $sql .= "  and c61_instit = ".db_getsession("DB_instit");
     $sql .= " order by c60_estrut";   
     $res = $auxiliar->sql_record(analiseQueryPlanoOrcamento($sql));

     if ($auxiliar->numrows > 0) {
         for ($ix = 0; $ix < $auxiliar->numrows; $ix++) {
             db_fieldsmemory($res, $ix);
             $sheetDesdobramento->setCellValue("A{$rowDesdobramento}", $o56_codele);
             $sheetDesdobramento->setCellValueExplicit("B{$rowDesdobramento}", $o56_elemento, PHPExcel_Cell_DataType::TYPE_STRING);

             $o56_descr_corrigida = mb_convert_encoding($o56_descr, 'UTF-8', 'ISO-8859-1');
             $sheetDesdobramento->setCellValue("C{$rowDesdobramento}", $o56_descr_corrigida);

             $rowDesdobramento++;

         }
     }
 }

 $sheetDesdobramento->getStyle("A7:C" . ($rowDesdobramento - 1))->applyFromArray($styleItens);

$objPHPExcel->setActiveSheetIndex(0);
$nomefile = "Itens" . db_getsession('DB_instit') . ".xlsx";

header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=\"$nomefile\"");
header("Cache-Control: max-age=0");
header("Expires: 0");
header("Pragma: public");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
