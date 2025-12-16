<?php

use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Repositories\Patrimonial\Licitacao\LicilicitemRepository;

// Inclua a biblioteca FPDF
require_once "fpdf151/pdf.php";

$licilicitemRepository = new LicilicitemRepository();

$licicitaCodigo = $_GET['licitacao'];
$detalhesLicitacao = $licilicitemRepository->getDetailsBidding($licicitaCodigo);
$relatorioData = $licilicitemRepository->getReportMapDataWinnersMap($licicitaCodigo);
$licitacao = Liclicita::find($licicitaCodigo);

if ($licitacao->l20_tipojulg == 3) {
    $liclicitemLotesOuItens = $licilicitemRepository->getReportLiclicitaLotesFrustado($licicitaCodigo);
} else {
    $liclicitemLotesOuItens = $licilicitemRepository->getReportLiclicitateFrustratedItems($licicitaCodigo);
}

$gruposFormatados = $relatorioData->groupBy('z01_numcgm')->map(function ($grupo, $numcgm) {
    $primeiroItem = $grupo->first();
    return [
        'z01_numcgm' => $numcgm,
        'fornecedor' => $primeiroItem->fornecedor,
        'lote' => $primeiroItem->l04_descricao,
        'itens' => $grupo->map(function ($item) {
            return [
                'seqitem' => $item->seqitem,
                'descricao' => $item->descricao,
                'unidade' => $item->unidade,
                'marca' => $item->marca,
                'qtde' => $item->qtde,
                'vlrunit' => $item->vlrunit,
                'vlrtotal' => $item->vlrtotal,
                'vltotalprecoreferencia' => $item->vltotalprecoreferencia,
                'porcento' => $item->porcento
            ];
        })->toArray()
    ];
})->values()->toArray();

// Função para verificar se há espaço suficiente na página
function verificarEspacoPagina($pdf, $alturaMinima = 10) {
    $margemInferior = 15; // margem inferior aumentada
    $posicaoAtual = $pdf->GetY();
    
    // Para orientação Landscape A4: altura = 210mm
    $alturaMaxima = 210 - $margemInferior;
    
    return ($posicaoAtual + $alturaMinima) <= $alturaMaxima;
}

// Função para quebrar texto em linhas
function quebrarTexto($pdf, $texto, $largura) {
    $palavras = explode(' ', $texto);
    $linhas = array();
    $linhaAtual = '';
    
    foreach ($palavras as $palavra) {
        $testeLinha = $linhaAtual . ($linhaAtual ? ' ' : '') . $palavra;
        if ($pdf->GetStringWidth($testeLinha) <= $largura - 2) {
            $linhaAtual = $testeLinha;
        } else {
            if ($linhaAtual) {
                $linhas[] = $linhaAtual;
                $linhaAtual = $palavra;
            } else {
                // Palavra muito longa, força quebra
                $linhas[] = substr($palavra, 0, 30);
                $linhaAtual = substr($palavra, 30);
            }
        }
    }
    
    if ($linhaAtual) {
        $linhas[] = $linhaAtual;
    }
    
    return $linhas;
}

// Função para criar célula com múltiplas linhas
function celulaMultiLinha($pdf, $largura, $altura, $texto, $borda = 1, $alinhamento = 'L', $maxLinhas = 7) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    $linhas = quebrarTexto($pdf, $texto, $largura);
    $numLinhas = min(count($linhas), $maxLinhas);
    $alturaTotal = $altura * $numLinhas;
    
    // Desenha a borda
    if ($borda) {
        $pdf->Rect($x, $y, $largura, $alturaTotal);
    }
    
    // Adiciona o texto linha por linha
    for ($i = 0; $i < $numLinhas; $i++) {
        $pdf->SetXY($x, $y + ($i * $altura));
        $textoLinha = $i < count($linhas) ? $linhas[$i] : '';
        if ($i == $maxLinhas - 1 && count($linhas) > $maxLinhas) {
            $textoLinha = substr($textoLinha, 0, -3) . '...';
        }
        $pdf->Cell($largura, $altura, $textoLinha, 0, 0, $alinhamento);
    }
    
    return $alturaTotal;
}

// Função para criar linha da tabela
function criarLinhaTabela($pdf, $dados, $larguras, $altura = 6, $maxLinhas = 15) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    // Calcula altura necessária para a descrição
    $alturaMaxima = $altura;
    $numLinhas = 1;

    if (isset($dados['descricao']) && strlen($dados['descricao']) > 40) {
        $linhas = quebrarTexto($pdf, $dados['descricao'], $larguras['descricao']);
        $numLinhas = min(count($linhas), $maxLinhas);
        $alturaMaxima = min($numLinhas * $altura, $maxLinhas * $altura);
    }
    
    // CORREÇÃO: Verifica se há espaço suficiente na página ANTES de começar a desenhar
    if (!verificarEspacoPagina($pdf, $alturaMaxima + 5)) { // +5 para margem de segurança
        $pdf->AddPage();
        
        // IMPORTANTE: Recriar o cabeçalho da tabela na nova página
        recriarCabecalhoTabela($pdf, $larguras);
        
        // Atualizar coordenadas após a nova página
        $x = $pdf->GetX();
        $y = $pdf->GetY();
    }
    
    $pdf->SetFont('Arial', '', 8);

    // Agora desenha cada célula com segurança
    $posX = $x;
    
    // Seq
    if (isset($dados['seqitem'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['seqitem'], $alturaMaxima, $dados['seqitem'], 1, 0, 'C');
        $posX += $larguras['seqitem'];
    }

    // Numero Lote
    if (isset($dados['numerolote'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['numerolote'], $alturaMaxima, $dados['numerolote'], 1, 0, 'C');
        $posX += $larguras['numerolote'];
    }
    
    // Item
    if (isset($dados['item'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['item'], $alturaMaxima, $dados['item'], 1, 0, 'L');
        $posX += $larguras['item'];
    }
    
    // Descrição (célula especial)
    if (isset($dados['descricao'])) {
        $pdf->SetXY($posX, $y);
        celulaMultiLinha($pdf, $larguras['descricao'], $altura, $dados['descricao'], 1, 'L', $numLinhas);
        $posX += $larguras['descricao'];
    }
    
    // Unidade
    if (isset($dados['unidade'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['unidade'], $alturaMaxima, $dados['unidade'], 1, 0, 'C');
        $posX += $larguras['unidade'];
    }
    
    // Marca
    if (isset($dados['marca'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['marca'], $alturaMaxima, $dados['marca'], 1, 0, 'L');
        $posX += $larguras['marca'];
    }
    
    // Quantidade
    if (isset($dados['qtde'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['qtde'], $alturaMaxima, $dados['qtde'], 1, 0, 'C');
        $posX += $larguras['qtde'];
    }
    
    // Valor unitário
    if (isset($dados['vlrunit'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['vlrunit'], $alturaMaxima, $dados['vlrunit'], 1, 0, 'R');
        $posX += $larguras['vlrunit'];
    }
    
    // Valor total
    if (isset($dados['vlrtotal'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['vlrtotal'], $alturaMaxima, $dados['vlrtotal'], 1, 0, 'R');
        $posX += $larguras['vlrtotal'];
    }
    
    // Porcentagem
    if (isset($dados['porcento'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['porcento'], $alturaMaxima, $dados['porcento'], 1, 0, 'C');
        $posX += $larguras['porcento'];
    }
    
    // Status
    if (isset($dados['status'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['status'], $alturaMaxima, $dados['status'], 1, 0, 'C');
        $posX += $larguras['status'];
    }
    
    // Move para próxima linha
    $pdf->SetXY($x, $y + $alturaMaxima);
    
    return $alturaMaxima;
}

function recriarCabecalhoTabela($pdf, $larguras) {
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(220, 220, 220);
    
    // Identifica qual tipo de cabeçalho baseado nas colunas disponíveis
    if (isset($larguras['seqitem'])) {
        // Cabeçalho para tabela de itens normal
        $pdf->Cell($larguras['seqitem'], 6, 'Seq.item', 1, 0, 'C', true);
        $pdf->Cell($larguras['descricao'], 6, 'Descrição', 1, 0, 'C', true);
        $pdf->Cell($larguras['unidade'], 6, 'Unid.', 1, 0, 'C', true);
        $pdf->Cell($larguras['marca'], 6, 'Marca', 1, 0, 'C', true);
        $pdf->Cell($larguras['qtde'], 6, 'Qtd', 1, 0, 'C', true);
        $pdf->Cell($larguras['vlrunit'], 6, 'Vlr Unit.', 1, 0, 'C', true);
        $pdf->Cell($larguras['vlrtotal'], 6, 'Vlr Total', 1, 0, 'C', true);
        $pdf->Cell($larguras['porcento'], 6, 'Eco.%', 1, 1, 'C', true);
    } elseif (isset($larguras['numerolote'])) {
        // Cabeçalho para tabela de lotes
        $pdf->Cell($larguras['numerolote'], 6, 'Numero do Lote', 1, 0, 'C', true);
        $pdf->Cell($larguras['descricao'], 6, 'Descrição', 1, 0, 'C', true);
        $pdf->Cell($larguras['status'], 6, 'Status', 1, 1, 'C', true);
    } else {
        // Cabeçalho genérico para itens frustrados
        if (isset($larguras['item'])) {
            $pdf->Cell($larguras['item'], 6, 'Seq.item', 1, 0, 'C', true);
        }
        $pdf->Cell($larguras['descricao'], 6, 'Descrição', 1, 0, 'C', true);
        $pdf->Cell($larguras['status'], 6, 'Status', 1, 1, 'C', true);
    }
}

// Função para criar cabeçalho da tabela de itens frustrados
function criarCabecalhoItensFlustrados($pdf, $columnWidths, $labels, $usableWidth) {
    // Verifica se há espaço para o cabeçalho
    if (!verificarEspacoPagina($pdf, 15)) {
        $pdf->AddPage();
    }
    
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(220, 220, 220);
    
    foreach ($columnWidths as $key => $width) {
        $label = isset($labels[$key]) ? $labels[$key] : ucfirst($key);
        $pdf->Cell($width, 6, $label, 1, 0, 'C', true);
    }
    $pdf->Ln();
    
    return true; // Retorna true para indicar que o cabeçalho foi criado
}

$head3 = "Mapa de Vencedores";
$head4 = "Código: $licitacao->l20_codigo";
$head5 = "Licitacao: $licitacao->l20_edital/" . $licitacao->l20_anousu;

// Criar instância do FPDF com orientação horizontal
$pdf = new PDF('L'); // 'L' = Landscape (horizontal)
$pdf->AliasNbPages(); // <- Isso é essencial! Para que o FPDF conte corretamente as páginas
$pdf->setCustomMenu('Julgamento por lance > Relatório > Mapa de Vencedores');
$pdf->AddPage();

// Calcular largura útil da página (descontando margens)
// Para orientação Landscape A4: 297mm = ~280 pontos úteis
$pageWidth = 297; // largura A4 landscape em mm
$margins = 20; // margens esquerda + direita em mm
$usableWidth = $pageWidth - $margins;

// Definir proporções das colunas da tabela (soma deve ser 100)
$columnProportions = array(
    'seqitem' => 8.3,
    'descricao' => 35,
    'unidade' => 7.7,
    'marca' => 10,
    'qtde' => 6,
    'vlrunit' => 10,
    'vlrtotal' => 12,
    'porcento' => 11
);

// Calcular larguras reais das colunas
$columnWidths = array();
foreach ($columnProportions as $key => $proportion) {
    $columnWidths[$key] = ($usableWidth * $proportion) / 100;
}

// Dados do cabeçalho
$dadosEdital = array(
    'edital' => $detalhesLicitacao->edital ?? '',
    'modalidade' => $detalhesLicitacao->modalidade ?? '',
    'numero' => $detalhesLicitacao->numero ?? '',
    'abertura' => date('d/m/Y') ?? '',
    'processo' => $detalhesLicitacao->processo ?? '',
    'objeto' => $detalhesLicitacao->objeto ?? ''
);

$pdf->Ln(2);

// Calcular larguras para o cabeçalho (4 colunas iguais)
$headerColWidth = $usableWidth / 12;

// Primeira linha
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, 6, 'Processo:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 5, 6, $dadosEdital['processo'], 1, 0, 'L');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, 6, 'Modalidade:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 5, 6, trim($dadosEdital['modalidade']) . " - " . $dadosEdital['numero'], 1, 1, 'L');

// Segunda linha
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, 6, 'Abertura:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 5, 6, $dadosEdital['abertura'], 1, 0, 'L');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, 6, 'Edital:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 5, 6, $dadosEdital['edital'] . substr($licitacao->l20_dataaber, 0, 4), 1, 1, 'L');

// Terceira linha
$linhas = quebrarTexto($pdf, $dadosEdital['objeto'], $headerColWidth * 11);
$numLinhas = min(count($linhas), 4);
$alturaTotal = 4 * $numLinhas;

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, $alturaTotal, 'Objeto:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
celulaMultiLinha($pdf, $headerColWidth * 11, 4, $dadosEdital['objeto'], 1, 'L', 4);

$pdf->Ln(6);

$valorFinal = 0;
$itemPrecoReferenciaFinal = 0;
$porcentoFinal = 0;

foreach ($gruposFormatados as $grupo) {
    $valorFornecedoresTotal = 0;
    $itemPrecoReferenciaTotal = 0;
    $porcentoTotal = 0;

    $pdf->Ln(2);

    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell($headerColWidth, 6, 'Fornecedor:', 1, 0, 'L');

    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell($headerColWidth * 11, 6, $grupo['fornecedor'], 1, 1, 'L');
    
    if ($licitacao->l20_tipojulg == 3) {
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell($headerColWidth, 6, 'Lote:', 1, 0, 'L');
    
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell($headerColWidth * 11, 6, $grupo['lote'], 1, 1, 'L');
    }

    // Cabeçalho da tabela de itens
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(220, 220, 220);

    $pdf->Cell($columnWidths['seqitem'], 6, 'Seq.item', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['descricao'], 6, 'Descrição', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['unidade'], 6, 'Unid.', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['marca'], 6, 'Marca', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['qtde'], 6, 'Qtd', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['vlrunit'], 6, 'Vlr Unit.', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['vlrtotal'], 6, 'Vlr Total', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['porcento'], 6, 'Eco.%', 1, 1, 'C', true);

    // Adicionando itens à tabela
    $pdf->SetFont('Arial', '', 8);

    foreach ($grupo['itens'] as $k => $item) {
        // Preparar dados da linha
        $dadosLinha = array(
            'seqitem' => $item['seqitem'] ?? '',
            'descricao' => $item['descricao'] ?? '',
            'unidade' => $item['unidade'] ?? '',
            'marca' => $item['marca'] ?? '',
            'qtde' => $item['qtde'] ?? '',
            'vlrunit' => 'R$ ' . number_format($item['vlrunit'] ?? 0, 2, ',', '.'),
            'vlrtotal' => 'R$ ' . number_format($item['vlrtotal'] ?? 0, 2, ',', '.'),
            'porcento' => number_format($item['porcento'] ?? 0, 2, ',', '.') . '%'
        );

        // CORREÇÃO: Verifica se é o primeiro item após um cabeçalho de fornecedor
        // Se a página foi quebrada, precisa recriar também o cabeçalho do fornecedor
        $posicaoAntes = $pdf->GetY();
        
        // Criar linha usando função personalizada
        criarLinhaTabela($pdf, $dadosLinha, $columnWidths, 4, 10);
        
        // Se houve quebra de página (posição Y diminuiu significativamente)
        // $posicaoDepois = $pdf->GetY();
        // if ($posicaoDepois < $posicaoAntes - 100) {
        //     // Recriar cabeçalho do fornecedor na nova página
        //     $pdf->SetFont('Arial', 'B', 8);
        //     $pdf->Cell($headerColWidth, 6, 'Fornecedor:', 1, 0, 'L');
        //     $pdf->SetFont('Arial', '', 8);
        //     $pdf->Cell($headerColWidth * 11, 6, $grupo['fornecedor'] . ' (continuação)', 1, 1, 'L');
        // }

        $valorFornecedoresTotal += $item['vlrtotal'] ?? 0;
        $itemPrecoReferenciaTotal += $item['vltotalprecoreferencia'] ?? 0;
        $porcentoTotal += $item['porcento'] ?? 0;
    }

    // Totais
    $pdf->SetFont('Arial', 'B', 10);

    // Calcular posição dos totais (últimas 3 colunas)
    $totalLabelWidth = 33.3;
    $totalValueWidth = 30.5;
    $spacerWidth = $usableWidth - $totalLabelWidth - $totalValueWidth;

    $pdf->Cell($spacerWidth, 6, '', 0, 0, 'L');
    $pdf->Cell($totalLabelWidth, 6, 'Total R$:', 1, 0, 'L');
    $pdf->Cell($totalValueWidth, 6, 'R$ ' . number_format($valorFornecedoresTotal, 2, ',', '.'), 1, 1, 'R');

    $pdf->Cell($spacerWidth, 6, '', 0, 0, 'L');
    $pdf->Cell($totalLabelWidth, 6, 'Economia %:', 1, 0, 'L');

    $valorFinal += $valorFornecedoresTotal ?? 0;
    $itemPrecoReferenciaFinal += $itemPrecoReferenciaTotal ?? 0;
    
    $economia = 0;
    if ($itemPrecoReferenciaFinal > 0) {
        $economia = (($itemPrecoReferenciaFinal - $valorFinal) / $itemPrecoReferenciaFinal) * 100;
    }

    $pdf->Cell($totalValueWidth, 6, number_format($economia, 2, ',', '.') . '%', 1, 1, 'R');

    $porcentoFinal += $porcentoTotal ?? 0;
}

// Totais
$pdf->Ln(2);
$pdf->SetFont('Arial', 'B', 10);

// Calcular posição dos totais (últimas 3 colunas)
$totalLabelWidth = 40;
$totalValueWidth = 30;
$spacerWidth = $usableWidth - $totalLabelWidth - $totalValueWidth;

$pdf->Cell($spacerWidth, 6, '', 0, 0, 'L');
$pdf->Cell($totalLabelWidth, 6, 'Total global R$:', 1, 0, 'L');
$pdf->Cell($totalValueWidth, 6, 'R$ ' . number_format($valorFinal, 2, ',', '.'), 1, 1, 'R');

$pdf->Cell($spacerWidth, 6, '', 0, 0, 'L');
$pdf->Cell($totalLabelWidth, 6, 'Economia global %:', 1, 0, 'L');

$economia = 0;
if ($itemPrecoReferenciaFinal > 0) {
    $economia = (($itemPrecoReferenciaFinal - $valorFinal) / $itemPrecoReferenciaFinal) * 100;
}

$pdf->Cell($totalValueWidth, 6, number_format($economia, 2, ',', '.') . '%', 1, 1, 'R');

if (!empty($liclicitemLotesOuItens[0])) {

    $pdf->AddPage();

    $pdf->SetFont('Arial', 'B', 15);
    $pdf->Cell(0, 10, 'Item(ns) sem vencedor ', 0, 1, 'C');
    $pdf->Ln(2);

    $isPorLote = $licitacao->l20_tipojulg == 3;

    // Mapa de rótulos para as colunas
    $labels = [
        'numerolote' => 'N.Lote',
        'seqitem'    => 'Seq.item',
        'descricao'  => 'Descrição',
        'status'     => 'Status'
    ];

    // Define proporções de colunas conforme o tipo de julgamento
    $columnProportions = $isPorLote
        ? ['numerolote' => 10, 'descricao' => 80, 'status' => 10]
        : ['seqitem' => 6, 'descricao' => 84, 'status' => 10];

    // Calcula larguras reais das colunas
    $columnWidths = [];
    foreach ($columnProportions as $key => $proportion) {
        $columnWidths[$key] = ($usableWidth * $proportion) / 100;
    }

    // Variável para controlar se o cabeçalho foi criado
    $cabecalhoCriado = false;

    foreach ($liclicitemLotesOuItens as $index => $item) {
        // Estima a altura necessária para o item atual (item + motivo)
        $alturaEstimada = 25; // altura estimada para item + motivo + espaçamentos
        
        // Verifica se há espaço suficiente na página
        if (!verificarEspacoPagina($pdf, $alturaEstimada)) {
            $pdf->AddPage();
            $cabecalhoCriado = false; // Reset do cabeçalho na nova página
        }

        // Cria cabeçalho se necessário
        if (!$cabecalhoCriado) {
            $pdf->Ln(2);
            criarCabecalhoItensFlustrados($pdf, $columnWidths, $labels, $usableWidth);
            $cabecalhoCriado = true;
        }

        // Dados da linha
        $pdf->SetFont('Arial', '', 8);
        $dadosLinha = $isPorLote
            ? [
                'numerolote' => $item->l04_numerolote ?? 'N/A',
                'descricao'  => $item->l04_descricao ?? 'N/A',
                'status'     => $item->l31_label ?? 'N/A'
              ]
            : [
                'seqitem'    => $item->l21_ordem ?? 'N/A',
                'descricao'  => $item->descricao ?? 'N/A',
                'status'     => $item->l31_label ?? 'N/A'
              ];

        // Cria a linha com a função personalizada
        criarLinhaTabela($pdf, $dadosLinha, $columnWidths, 4);

        // Proporções da linha de motivo
        $reasonProportions = $isPorLote
            ? ['motivolabel' => 10, 'motivo' => 90]
            : ['motivolabel' => 6, 'motivo' => 94];

        $columnWidthsReason = [];
        foreach ($reasonProportions as $key => $proportion) {
            $columnWidthsReason[$key] = ($usableWidth * $proportion) / 100;
        }

        // Linha de motivo
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell($columnWidthsReason['motivolabel'], 6, 'Motivo:', 1, 0, 'C', true);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell($columnWidthsReason['motivo'], 6, $item->l33_motivo, 1, 1, 'L');
        
        // Pequeno espaçamento entre itens
        $pdf->Ln(1);
    }
}

$nome_arquivo = 'Mapa de Vencedores Processo ' . $licitacao->l20_numero . ' - ' . substr($licitacao->l20_datacria, 0, 4) . '.pdf';

// Envia os headers para o navegador
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $nome_arquivo . '"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Gerando o PDF
// $pdf->Output($nome_arquivo);
$pdf->Output();
?>