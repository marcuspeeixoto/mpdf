<?php


use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Repositories\Patrimonial\Licitacao\LicilicitemRepository;

// Inclua a biblioteca FPDF
require_once "fpdf151/pdf.php";

$licilicitemRepository = new LicilicitemRepository();

$licicitaCodigo = $_GET['licitacao'];
$detalhesLicitacao = $licilicitemRepository->getDetailsBidding($licicitaCodigo);

$licitacao = Liclicita::find($licicitaCodigo);

if ($licitacao->l20_tipojulg == 3) {
    $relatorioData = $licilicitemRepository->getMapDataFromTheLotBiddingReport($licicitaCodigo);
} else {
    $relatorioData = $licilicitemRepository->getReportMapDataBidMap($licicitaCodigo);
}

if ($licitacao->l20_tipojulg == 3) {
    $liclicitemLotesOuItens = $licilicitemRepository->getReportLiclicitaLotesFrustado($licicitaCodigo);
} else {
    $liclicitemLotesOuItens = $licilicitemRepository->getReportLiclicitateFrustratedItems($licicitaCodigo);
}

$gruposFormatados = $relatorioData->groupBy('seqitem')->map(function ($grupo, $numcgm) {
    $primeiroItem = $grupo->first();
    
    // Ordena os itens pelo lanceCodigo
    $itensOrdenados = $grupo
        ->filter(function ($item) {
            return !empty($item->l32_lance);
        })
        ->sortBy('l32_codigo')
        ->map(function ($item) {
            return [
                'fornecedor' => $item->fornecedor,
                'lanceCodigo' => $item->l32_codigo,
                'lance' => 'R$ ' . number_format($item->l32_lance, 2, ',', '.'),
            ];
        })->values()->toArray();

    return [
        'z01_numcgm' => $numcgm,
        'itemoulote' => $primeiroItem->itemoulote,
        'status' => $primeiroItem->l31_label,
        'itens' => $itensOrdenados
    ];
})->values()->toArray();

// dd($gruposFormatados);

// Função para verificar se há espaço suficiente na página
function verificarEspacoPagina($pdf, $alturaMinima = 10) {
    $margemInferior = 15; // margem inferior aumentada
    $posicaoAtual = $pdf->GetY();
    
    // Para orientação Landscape A4: altura = 210mm
    // $alturaMaxima = 210 - $margemInferior;

    // Para orientação Portrait A4: altura = 297mm
    $alturaMaxima = 297 - $margemInferior;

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
        // MUDANÇA PRINCIPAL: Use 0 em vez de 1 para não quebrar linha automaticamente
        $pdf->Cell($largura, $altura, $textoLinha, 0, 0, $alinhamento);
    }
    
    // CORREÇÃO: Posiciona o cursor corretamente após a célula
    $pdf->SetXY($x + $largura, $y);
    
    return $alturaTotal;
}

function celulaMultiLinhaComCor($pdf, $largura, $altura, $texto, $borda = 1, $alinhamento = 'L', $maxLinhas = 7, $corAlternada = false) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    $linhas = quebrarTexto($pdf, $texto, $largura);
    $numLinhas = min(count($linhas), $maxLinhas);
    $alturaTotal = $altura * $numLinhas;
    
    // Define cor de fundo
    if ($corAlternada) {
        $pdf->SetFillColor(245, 245, 245); // Cinza claro
    } else {
        $pdf->SetFillColor(255, 255, 255); // Branco
    }
    
    // Desenha a célula com fundo colorido
    $pdf->Rect($x, $y, $largura, $alturaTotal, 'F'); // F = Fill (preenchimento)
    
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
    
    // Posiciona o cursor corretamente após a célula
    $pdf->SetXY($x + $largura, $y);
    
    return $alturaTotal;
}

// Função para criar linha da tabela
function criarLinhaTabela($pdf, $dados, $larguras, $altura = 6, $maxLinhas = 15, $corAlternada = false) {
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
    if (!verificarEspacoPagina($pdf, $alturaMaxima + 20)) { // +5 para margem de segurança
        $pdf->AddPage();
        
        // IMPORTANTE: Recriar o cabeçalho da tabela na nova página
        recriarCabecalhoTabela($pdf, $larguras);
        
        // Atualizar coordenadas após a nova página
        $x = $pdf->GetX();
        $y = $pdf->GetY();
    }
    
    $pdf->SetFont('Arial', '', 8);

    // Define cor de fundo baseada no parâmetro
    if ($corAlternada) {
        $pdf->SetFillColor(211,211,211); // Cinza claro
    } else {
        $pdf->SetFillColor(255, 255, 255); // Branco
    }

    // Agora desenha cada célula com segurança
    $posX = $x;
    
    // Seq
    if (isset($dados['seqitem'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['seqitem'], $alturaMaxima, $dados['seqitem'], 1, 0, 'C', true);
        $posX += $larguras['seqitem'];
    }

    // Numero Lote
    if (isset($dados['numerolote'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['numerolote'], $alturaMaxima, $dados['numerolote'], 1, 0, 'C', true);
        $posX += $larguras['numerolote'];
    }

    // Fornecedores
    if (isset($dados['fornecedor'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['fornecedores'], $alturaMaxima, $dados['fornecedor'], 1, 0, 'L', true);
        $posX += $larguras['fornecedores'];
    }
    
    // Descrição (célula especial)
    if (isset($dados['descricao'])) {
        $pdf->SetXY($posX, $y);
        celulaMultiLinhaComCor($pdf, $larguras['descricao'], $altura, $dados['descricao'], 1, 'L', $numLinhas, $corAlternada);
        $posX += $larguras['descricao'];
    }
    
    // Status
    if (isset($dados['status'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['status'], $alturaMaxima, $dados['status'], 1, 0, 'C', true);
        $posX += $larguras['status'];
    }
    
    // Status
    if (isset($dados['lance'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['lances'], $alturaMaxima, $dados['lance'], 1, 0, 'C', true);
        $posX += $larguras['lances'];
    }
    
    // Move para próxima linha
    $pdf->SetXY($x, $y + $alturaMaxima);
    
    return $alturaMaxima;
}

function recriarCabecalhoTabela($pdf, $larguras) {
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(220, 220, 220);
    
    // Identifica qual tipo de cabeçalho baseado nas colunas disponíveis
    if (isset($larguras['fornecedores'])) {
        // Cabeçalho para tabela de itens normal
        $pdf->Cell($larguras['fornecedores'], 6, 'Fornecedores', 1, 0, 'C', true);
        $pdf->Cell($larguras['lances'], 6, 'Valores dos Lances', 1, 1, 'C', true);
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

$head3 = "Mapa de Apuração dos Lances";
$head4 = "Código: $licitacao->l20_codigo";
$head5 = "Licitacao: $licitacao->l20_edital/" . $licitacao->l20_anousu;

// Criar instância do FPDF com orientação vertical (Portrait)
$pdf = new PDF('P'); // 'P' = Portrait (vertical)
$pdf->AliasNbPages(); // <- Isso é essencial! Para que o FPDF conte corretamente as páginas
$pdf->setCustomMenu('Julgamento por lance > Relatório > Mapa de Apuração dos Lances');
$pdf->AddPage();

// Calcular largura útil da página (descontando margens)
// Para orientação Portrait A4: 210mm = ~190 pontos úteis
$pageWidth = 210; // largura A4 portrait em mm
$margins = 20; // margens esquerda + direita em mm
$usableWidth = $pageWidth - $margins;

// Definir proporções das colunas da tabela (soma deve ser 100)
$columnProportions = array(
    'fornecedores' => 83.38,
    'lances' => 16.58,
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
$pdf->Cell($headerColWidth * 2, 6, 'Modalidade:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 4, 6, trim($dadosEdital['modalidade']) . " - " . $dadosEdital['numero'], 1, 1, 'L');

// Segunda linha
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, 6, 'Abertura:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 5, 6, $dadosEdital['abertura'], 1, 0, 'L');

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth * 2, 6, 'Edital:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
$pdf->Cell($headerColWidth * 4, 6, $dadosEdital['edital'] . substr($licitacao->l20_dataaber, 0, 4), 1, 1, 'L');

// Terceira linha
$linhas = quebrarTexto($pdf, $dadosEdital['objeto'], $headerColWidth * 11);
$numLinhas = min(count($linhas), 4);
$alturaTotal = 4 * $numLinhas;

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell($headerColWidth, $alturaTotal, 'Objeto:', 1, 0, 'L');

$pdf->SetFont('Arial', '', 8);
celulaMultiLinha($pdf, $headerColWidth * 11, 4, $dadosEdital['objeto'], 1, 'L', 4);

$pdf->Ln($alturaTotal);

if(!empty($gruposFormatados)) {

    foreach ($gruposFormatados as $grupo) {
        $pdf->Ln(2);

        $linhas = quebrarTexto($pdf, $grupo['itemoulote'], $headerColWidth * 8);
        $numLinhas = min(count($linhas), 7);
        $alturaTotal = 4 * $numLinhas;

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell($headerColWidth, $alturaTotal, 'Item/Lote:', 1, 0, 'L');

        $pdf->SetFont('Arial', '', 8);
        celulaMultiLinha($pdf, $headerColWidth * 8, 4, $grupo['itemoulote'], 1, 'L', 7);

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell($headerColWidth, $alturaTotal, 'Situação:', 1, 0, 'L');

        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell($headerColWidth * 2, $alturaTotal, $grupo['status'], 1, 1, 'L');

        // Cabeçalho da tabela de itens
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(220, 220, 220);

        $pdf->Cell($columnWidths['fornecedores'], 6, 'Fornecedores', 1, 0, 'C', true);
        $pdf->Cell($columnWidths['lances'], 6, 'Valores dos Lances', 1, 1, 'C', true);

        // Adicionando itens à tabela
        $pdf->SetFont('Arial', '', 8);
        $linhaIndex = 0; // Contador para alternar cores

        if (!empty($grupo['itens'])) {
            
            foreach ($grupo['itens'] as $k => $item) {
                // Preparar dados da linha
                $dadosLinha = array(
                    'fornecedor' => $item['fornecedor'] ?? '',
                    'lance' => $item['lance'] ?? '',
                );
    
                // Determina se a linha deve ter cor alternada (linhas ímpares)
                $corAlternada = ($linhaIndex % 2 == 1);
    
                // CORREÇÃO: Verifica se é o primeiro item após um cabeçalho de fornecedor
                // Se a página foi quebrada, precisa recriar também o cabeçalho do fornecedor
                $posicaoAntes = $pdf->GetY();
                
                // Criar linha usando função personalizada
                criarLinhaTabela($pdf, $dadosLinha, $columnWidths, 4, 10, $corAlternada);
    
                $linhaIndex++; // Incrementa o contador
            }

        } else {

            // Se não houver itens, exibe uma mensagem
            $pdf->SetFont('Arial', 'I', 8);
            $pdf->Cell($columnWidths['fornecedores'] + $columnWidths['lances'], 6, 'Nenhum fornecedor com lance registrado.', 1, 1, 'C');

        }

    }

} else {

    $pdf->SetFont('Arial', 'B', 15);
    if ($licitacao->l20_tipojulg == 3) {
        $pdf->Cell(0, 10, 'Nenhum lote com lances registrados!', 0, 1, 'C');
    } else {
        $pdf->Cell(0, 10, 'Nenhum item com lances registrados!', 0, 1, 'C');
    }

}

if (!empty($liclicitemLotesOuItens[0])) {

    $pdf->AddPage();

    $pdf->SetFont('Arial', 'B', 15);
        $pdf->SetFont('Arial', 'B', 15);
    if ($licitacao->l20_tipojulg == 3) {
        $pdf->Cell(0, 10, 'Lote(s) sem vencedor ', 0, 1, 'C');
    } else {
        $pdf->Cell(0, 10, 'Item(ns) sem vencedor ', 0, 1, 'C');
    }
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
        : ['seqitem' => 10, 'descricao' => 80, 'status' => 10];

    // Calcula larguras reais das colunas
    $columnWidths = [];
    foreach ($columnProportions as $key => $proportion) {
        $columnWidths[$key] = ($usableWidth * $proportion) / 100;
    }

    // Variável para controlar se o cabeçalho foi criado
    $cabecalhoCriado = false;

    foreach ($liclicitemLotesOuItens as $index => $item) {
        // Estima a altura necessária para o item atual (item + motivo)
        $alturaEstimada = 45; // altura estimada para item + motivo + espaçamentos
        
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
            : ['motivolabel' => 10, 'motivo' => 90];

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

$nome_arquivo = 'Mapa de Lances ' . $licitacao->l20_numero . ' - ' . substr($licitacao->l20_datacria, 0, 4) . '.pdf';

// Envia os headers para o navegador
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $nome_arquivo . '"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Gerando o PDF
// $pdf->Output($nome_arquivo);
$pdf->Output();
?>