<?php

/**
 * Gerador de Planilha Excel para Propostas de Licitação
 * 
 * Este script gera uma planilha Excel com dados de propostas de licitação,
 * incluindo informações do fornecedor, itens da proposta e configurações
 * de proteção baseadas no critério de adjudicação.
 */

// Importação das dependências necessárias
use App\Repositories\Patrimonial\Licitacao\CredenciamentoTermoRepository;
use App\Support\String\StringHelper;

// Inclusão da biblioteca PHPExcel
include("libs/PHPExcel/Classes/PHPExcel.php");

// Criação do objeto PHPExcel
$objPHPExcel = new PHPExcel();

// ===================================
// === COLETA DE PARÂMETROS DA URL ===
// ===================================
$numcgm = $_GET['numcgm'] ?? null;
$datainicial = $_GET['datainicial'] ?? null;
$datafim = $_GET['datafim'] ?? null;
$ordem = $_GET['ordem'] ?? null;
$instit = $_GET['instit'] ?? null;

switch ($ordem) {
    case '1':
        $orderColumn = 'l212_dtinicio';
        break;

    case '2':
        $orderColumn = 'z01_nome';
        break;

    case '3':
        $orderColumn = 'l212_numerotermo';
        break;
    
    default:
        $orderColumn = 'l212_numerotermo';
        break;
}

// ==================================
// === INICIALIZAÇÃO DOS SERVIÇOS ===
// ==================================
$credenciamentoTermoRepository = new CredenciamentoTermoRepository();

// ========================================
// === OBTENÇÃO DE DADOS COMPLEMENTARES ===
// ========================================
$termos = $credenciamentoTermoRepository->getAccreditationTermsBySupplierAndPeriod($numcgm, $datainicial, $datafim, $orderColumn, $instit);

// === DEFINIÇÃO DOS ESTILOS DA PLANILHA ===
// Obtenção da planilha ativa
$sheet = $objPHPExcel->getActiveSheet();

$cabecalhoDosItens = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('argb' => 'a6b7d2'),
    ),
    'font' => array(
        'size' => 10,
        'bold' => true,
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
    ),
);

// ===============================================
// === CRIAÇÃO DO CABEÇALHO DA TABELA DE ITENS ===
// ===============================================
// Definição das colunas da tabela
$sheet->setCellValue('A1', StringHelper::convertToUtf8('Nº Termo'));
$sheet->setCellValue('B1', StringHelper::convertToUtf8('Fornecedor'));
$sheet->setCellValue('C1', StringHelper::convertToUtf8('Vigência'));
$sheet->setCellValue('D1', StringHelper::convertToUtf8('Processo'));
$sheet->setCellValue('E1', StringHelper::convertToUtf8('Objeto'));

// Aplicação do estilo no cabeçalho da tabela
$sheet->getStyle('A1:E1')->applyFromArray($cabecalhoDosItens);

// ============================================
// === CONFIGURAÇÃO DE LARGURAS DAS COLUNAS ===
// ============================================
// Centralizar coluna A inteira
$sheet->getStyle('A')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
// Centralizar coluna C inteira
$sheet->getStyle('C')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
// Centralizar coluna D inteira
$sheet->getStyle('D')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


// Ajuste da largura da coluna de descrição para melhor visualização
$sheet->getColumnDimension('E')->setWidth(80);
$sheet->getStyle('E2')->getAlignment()->setWrapText(true);

// =========================================
// === PREENCHIMENTO DOS DADOS DOS ITENS ===
// =========================================
$row = 2; // Linha inicial para dados dos itens

foreach ($termos as $item) {
    // Preenchimento das células com dados do item
    $sheet->setCellValue('A' . $row, StringHelper::convertToUtf8($item->numerotermo) ?? '');
    $sheet->setCellValue('B' . $row, StringHelper::convertToUtf8($item->fornecedor) ?? '');
    $sheet->setCellValue('C' . $row, StringHelper::convertToUtf8($item->vigencia) ?? '');
    $sheet->setCellValue('D' . $row, StringHelper::convertToUtf8($item->processo) ?? '');
    $sheet->setCellValue('E' . $row, StringHelper::convertToUtf8($item->objeto) ?? '');

    // Configuração de quebra de texto e altura automática
    $sheet->getStyle('E' . $row)->getAlignment()->setWrapText(true);
    $sheet->getRowDimension($row)->setRowHeight(-1); // Altura automática

    $row++;
}

// =====================================
// === AJUSTE AUTOMÁTICO DE LARGURAS ===
// =====================================
// Ajusta largura automaticamente, exceto coluna C (descrição)
foreach (range('A', 'J') as $columnID) {
    if ($columnID !== 'E') {
        $sheet->getColumnDimension($columnID)->setAutoSize(true);
    }
}

// =====================================
// === GERAÇÃO E DOWNLOAD DO ARQUIVO ===
// =====================================
// Definição do nome do arquivo
$nomefile = 'Relatório_de_termos_a_vencer.xlsx';

// Configuração dos headers HTTP para download
header("Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=$nomefile");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Pragma: public");

// Criação do writer e geração do arquivo
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');