<?php

/**
 * Gerador de Planilha Excel para Propostas de Licitação
 * 
 * Este script gera uma planilha Excel com dados de propostas de licitação,
 * incluindo informações do fornecedor, itens da proposta e configurações
 * de proteção baseadas no critério de adjudicação.
 */

// Importação das dependências necessárias

use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Repositories\Patrimonial\Licitacao\LicilicitemRepository;
use App\Repositories\Patrimonial\Licitacao\PcorcamforneRepository;
use App\Services\Patrimonial\Licitacao\LicpropostavincService;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\ReadequarPropostaService;

// Inclusão da biblioteca PHPExcel
include("libs/PHPExcel/Classes/PHPExcel.php");

// Criação do objeto PHPExcel
$objPHPExcel = new PHPExcel();

// ===================================
// === COLETA DE PARÂMETROS DA URL ===
// ===================================
// Recuperação dos parâmetros enviados via GET
$licitacao = $_GET['licitacao'] ?? '';
$fornecedor = $_GET['fornecedor'] ?? '';
$lote = $_GET['lote'] ?? '';
$descrforne = $_GET['descrforne'] ?? '';
$cnpj = $_GET['cnpj'] ?? '';

// ==================================
// === INICIALIZAÇÃO DOS SERVIÇOS ===
// ==================================
$readequarPropostaService   = new ReadequarPropostaService();
$licpropostavincService     = new LicpropostavincService();
$licilicitemRepository      = new LicilicitemRepository();
$pcorcamforneRepository     = new PcorcamforneRepository();

// ========================================
// === OBTENÇÃO DE DADOS COMPLEMENTARES ===
// ========================================
$liclicita = Liclicita::findOrFail($licitacao);

if ($liclicita->l20_mododisputa != 1) {

    $itensProposta = $readequarPropostaService->obterItensDaReadequecaoDeProposta($licitacao, $fornecedor, $lote);

    // Menor proposta
    $menorProposta = $licilicitemRepository->getLowestBidWithoutBidding($licitacao, $fornecedor, $lote);
    $lanceVencedor = round($menorProposta->total_valor, 4);

} else {

    $itensProposta = $readequarPropostaService->getItemsFromRequestWithoutProposal($licitacao, $fornecedor, $lote);
    $fornecedorData = $pcorcamforneRepository->getSupplierAndTheirDataFromCgmAndStatus($lote);
    $lanceVencedor = $fornecedorData->l32_lance;

}

// Serviço para vinculação de propostas
$rsProposta = $licpropostavincService->getLicpropostavinc($licitacao, $fornecedor);

// ============================
// === PREPARAÇÃO DOS DADOS ===
// ============================
// Array com dados principais da proposta
$data = [
    'licitacao' => $licitacao,
    'fornecedor' => $fornecedor,
    'lote' => $lote,
    'descrforne' => $descrforne,
    'cnpj' => $cnpj,
];

// Dados complementares
$propostaCodigo = $rsProposta->l223_codigo ?? null;

// === DEFINIÇÃO DOS ESTILOS DA PLANILHA ===
// Obtenção da planilha ativa
$sheet = $objPHPExcel->getActiveSheet();

$titulo = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('argb' => 'b6d7a8'),
    ),
    'font' => array(
        'size' => 12,
        'bold' => true,
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
    ),
);

$cabecalhoDeInformacoes = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
    'font' => array(
        'size' => 10,
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
    ),
);

$cabecalhoDosItens = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('argb' => 'b6d7a8'),
    ),
    'font' => array(
        'size' => 10,
        'bold' => true,
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
    ),
);

$styleTotalLabel = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('argb' => 'FFE6E6FA'), // Cor de fundo lilás claro
    ),
    'font' => array(
        'size' => 10,
        'bold' => true,
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
    ),
);

$styleTotalValue = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('argb' => 'FFF0F8FF'), // Cor de fundo azul claro
    ),
    'font' => array(
        'size' => 10,
        'bold' => true,
    ),
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
    ),
);

$bordasNasCelulas = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
);

// ==============================================
// === PREENCHIMENTO DO CABEÇALHO DA PLANILHA ===
// ==============================================
// Título principal
$sheet->setCellValue('A1', 'Proposta de Processo de Licitatorio: ' . $data['licitacao']);

// Informações da proposta
$sheet->setCellValue('A2', 'Codigo da Proposta:');
$sheet->setCellValue('A3', 'Lote:');
$sheet->setCellValue('A4', 'Codigo do Fornecedor:');
$sheet->setCellValue('A5', 'CPF / CNPJ:');
$sheet->setCellValue('A6', 'Nome / Razao Social:');

$sheet->setCellValue('B2', (!empty($propostaCodigo)) ? $propostaCodigo : 'N/A');
$sheet->setCellValue('B3', $data['lote']);
$sheet->setCellValue('B4', $data['fornecedor']);
$sheet->setCellValue('B5', $data['cnpj']);
$sheet->setCellValue('B6', $data['descrforne']);

// =========================================
// === CONFIGURAÇÃO DE CÉLULAS MESCLADAS ===
// =========================================
// Mesclar células do cabeçalho para melhor apresentação
$sheet->mergeCells('A1:J1');
$sheet->mergeCells('B2:J2');
$sheet->mergeCells('B3:J3');
$sheet->mergeCells('B4:J4');
$sheet->mergeCells('B5:J5');
$sheet->mergeCells('B6:J6');

// =========================================
// === APLICAÇÃO DE ESTILOS NO CABEÇALHO ===
// =========================================
$sheet->getStyle('A1:J1')->applyFromArray($titulo);
$sheet->getStyle('A2:A6')->applyFromArray($cabecalhoDeInformacoes);
$sheet->getStyle('B2:B6')->applyFromArray($cabecalhoDeInformacoes);

// ===============================================
// === CRIAÇÃO DO CABEÇALHO DA TABELA DE ITENS ===
// ===============================================
// Definição das colunas da tabela
$sheet->setCellValue('A7', 'Ordem');
$sheet->setCellValue('B7', 'Item');
$sheet->setCellValue('C7', 'Descricao do Lote');
$sheet->setCellValue('D7', 'Lote');
$sheet->setCellValue('E7', 'Unidade');
$sheet->setCellValue('F7', 'Quantidade');
$sheet->setCellValue('G7', 'Percentual');
$sheet->setCellValue('H7', 'Valor Unitario');
$sheet->setCellValue('I7', 'Valor Total');
$sheet->setCellValue('J7', 'Marca');

// Aplicação do estilo no cabeçalho da tabela
$sheet->getStyle('A7:J7')->applyFromArray($cabecalhoDosItens);

// ============================================
// === CONFIGURAÇÃO DE LARGURAS DAS COLUNAS ===
// ============================================
// Ajuste da largura da coluna de descrição para melhor visualização
$sheet->getColumnDimension('C')->setWidth(80);
$sheet->getStyle('C7')->getAlignment()->setWrapText(true);

// =========================================
// === PREENCHIMENTO DOS DADOS DOS ITENS ===
// =========================================
$row = 8; // Linha inicial para dados dos itens

foreach ($itensProposta as $item) {
    // Preenchimento das células com dados do item
    $sheet->setCellValue('A' . $row, strval($item->l04_seq ?? ''));
    $sheet->setCellValue('B' . $row, strval($item->pc01_codmater ?? ''));
    $sheet->setCellValue('C' . $row, $item->pc01_descrmater ?? '');
    $sheet->setCellValue('D' . $row, $item->l04_descricao ?? '');
    $sheet->setCellValue('E' . $row, $item->unidade ?? '');
    $sheet->setCellValue('F' . $row, $item->quantidade ?? '');
    $sheet->setCellValue('G' . $row, $item->percentual ?? '');
    $sheet->setCellValue('H' . $row, $item->vlr_unitario ?? '');

    // Fórmula para calcular valor total (Quantidade * Valor Unitário)
    $sheet->setCellValue('I' . $row, "=F$row*H$row");
    $sheet->setCellValue('J' . $row, $item->marca ?? '');

    // === FORMATAÇÃO PERSONALIZADA ===
    // Formatação para valores unitários (até 4 casas decimais, vazio se zero)
    $sheet->getStyle('H' . $row)->getNumberFormat()->setFormatCode('[<=0]"";0.0000');
    // Formatação para valores totais (2 casas decimais, vazio se zero)
    $sheet->getStyle('I' . $row)->getNumberFormat()->setFormatCode('[<=0]"";0.00');

    // Configuração de quebra de texto e altura automática
    $sheet->getStyle('C' . $row)->getAlignment()->setWrapText(true);
    $sheet->getRowDimension($row)->setRowHeight(-1); // Altura automática

    $row++;
}

// =====================================================
// === CÁLCULO DO TOTAL GERAL E DIFERENÇA REGRESSIVA ===
// =====================================================
$totalRow = $row; // Linha para o total

// Célula para o Total Geral
$sheet->mergeCells('A' . $totalRow . ':G' . $totalRow);
$sheet->setCellValue('H' . $totalRow, 'TOTAL GERAL:');
$sheet->setCellValue('I' . $totalRow, "=SUM(I8:I" . ($row - 1) . ")");

// Célula para o Lance Vencedor
$sheet->mergeCells('A' . ($totalRow + 1) . ':G' . ($totalRow + 1));
$sheet->setCellValue('H' . ($totalRow + 1), 'SALDO TOTAL:');
$sheet->setCellValue('I' . ($totalRow + 1), $lanceVencedor);

// Célula para a Diferença Regressiva (Valor Total - Lance Vencedor)
$sheet->mergeCells('A' . ($totalRow + 2) . ':G' . ($totalRow + 2));
$sheet->setCellValue('H' . ($totalRow + 2), 'SALDO RESTANTE:');
$sheet->setCellValue('I' . ($totalRow + 2), "=I" . ($totalRow + 1) . "-I" . ($totalRow));

// ==============================================
// === APLICAÇÃO DE ESTILOS NAS NOVAS CÉLULAS ===
// ==============================================

// Aplicar estilos
$sheet->getStyle('H' . $totalRow . ':H' . ($totalRow + 2))->applyFromArray($styleTotalLabel);
$sheet->getStyle('I' . $totalRow . ':I' . ($totalRow + 2))->applyFromArray($styleTotalValue);

// ==============================
// === FORMATAÇÃO DOS VALORES ===
// ==============================
// Formatar como moeda brasileira (R$)
$sheet->getStyle('I' . $totalRow)->getNumberFormat()->setFormatCode('_-"R$"* #,##0.0000_-;-"R$"* #,##0.0000_-;_-"R$"* "-"??_-;_-@_-');
$sheet->getStyle('I' . ($totalRow + 1))->getNumberFormat()->setFormatCode('_-"R$"* #,##0.0000_-;-"R$"* #,##0.0000_-;_-"R$"* "-"??_-;_-@_-');
$sheet->getStyle('I' . ($totalRow + 2))->getNumberFormat()->setFormatCode('_-"R$"* #,##0.0000_-;-"R$"* #,##0.0000_-;_-"R$"* "-"??_-;_-@_-');

// ===============================================
// === FORMATAÇÃO CONDICIONAL PARA A DIFERENÇA ===
// ===============================================
// Adicionar formatação condicional para destacar valores negativos em vermelho
$conditional1 = new PHPExcel_Style_Conditional();
$conditional1->setConditionType(PHPExcel_Style_Conditional::CONDITION_CELLIS);
$conditional1->setOperatorType(PHPExcel_Style_Conditional::OPERATOR_LESSTHAN);
$conditional1->addCondition('0');
$conditional1->getStyle()->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
$conditional1->getStyle()->getFont()->setBold(true);

$conditionalStyles = $sheet->getStyle('I' . ($totalRow + 2))->getConditionalStyles();
array_push($conditionalStyles, $conditional1);
$sheet->getStyle('I' . ($totalRow + 2))->setConditionalStyles($conditionalStyles);

// =========================================
// === ATUALIZAÇÃO DAS BORDAS E PROTEÇÃO ===
// =========================================
// Incluir as novas linhas na aplicação de bordas
$sheet->getStyle('A1:J' . ($totalRow + 2))->applyFromArray($bordasNasCelulas);

// =====================================
// === AJUSTE AUTOMÁTICO DE LARGURAS ===
// =====================================
// Ajusta largura automaticamente, exceto coluna C (descrição)
foreach (range('A', 'J') as $columnID) {
    if ($columnID !== 'C') {
        $sheet->getColumnDimension($columnID)->setAutoSize(true);
    }
}

// ============================================
// === CONFIGURAÇÃO DE PROTEÇÃO DA PLANILHA ===
// ============================================
// Ativa proteção da planilha com senha
$sheet->getProtection()->setSheet(true);
$sheet->getProtection()->setPassword('PHPexcel');

// Bloqueia todas as células por padrão
$sheet->getStyle('A1:J' . ($row - 1))->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_PROTECTED);

// ===========================================
// === CONFIGURAÇÃO INICIAL DE DESBLOQUEIO ===
// ===========================================
// Desbloqueia células específicas para edição (colunas H, J)
for ($i = 8; $i < $row; $i++) {
    $sheet->getStyle("H$i")->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);
    $sheet->getStyle("J$i")->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);
}

// =====================================
// === GERAÇÃO E DOWNLOAD DO ARQUIVO ===
// =====================================
// Definição do nome do arquivo
$nomefile = "Processo_" . $liclicita->l20_edital . "_" . preg_replace('/\D/', '', $cnpj) . "_" . $descrforne . ".xlsx";

// Configuração dos headers HTTP para download
header("Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=$nomefile");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Pragma: public");

// Criação do writer e geração do arquivo
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');

/**
 * === RESUMO DA FUNCIONALIDADE ===
 * 
 * Este script:
 * 1. Recebe parâmetros de licitação via GET
 * 2. Consulta dados usando repositories e services
 * 3. Cria uma planilha Excel com informações da proposta
 * 4. Aplica formatação e estilos profissionais
 * 5. Configura proteção baseada em regras de negócio
 * 6. Gera o arquivo para download
 * 
 * Regras de Proteção:
 * - Critério 1 ou 2 + Taxa: Bloqueia valor unitário e total
 * - Critério 1 ou 2 + Tabela: Permite percentual, bloqueia valores
 * - Outros casos: Permite valor unitário, bloqueia percentual
 */
