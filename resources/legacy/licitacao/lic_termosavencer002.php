<?php

use App\Models\Cgm;
use App\Repositories\Patrimonial\Licitacao\CredenciamentoTermoRepository;

// Inclua a biblioteca FPDF
require_once "fpdf151/pdf.php";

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

$credenciamentoTermoRepository = new CredenciamentoTermoRepository();
$termos = $credenciamentoTermoRepository->getAccreditationTermsBySupplierAndPeriod($numcgm, $datainicial, $datafim, $orderColumn, $instit);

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
function celulaMultiLinha($pdf, $largura, $altura, $texto, $borda = 1, $alinhamento = 'L', $maxLinhas = 7, $minLinhas = null) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    $linhas = quebrarTexto($pdf, $texto, $largura);

    if (empty($minLinhas)) {
        $numLinhas = min(count($linhas), $maxLinhas);
    } else {
        $numLinhas = min($minLinhas, $maxLinhas);
    }

    $alturaTotal = $altura * $numLinhas;
    
    // Desenha a borda
    if ($borda) {
        $pdf->Rect($x, $y, $largura, $alturaTotal);
    }
    
    if ($alinhamento == 'C') {
        // Calcula deslocamento vertical para centralizar
        $alturaTexto = count($linhas) * $altura;
        $offsetY = ($alturaTotal - $alturaTexto) / 2;
    }

    // Adiciona o texto linha por linha
    for ($i = 0; $i < $numLinhas; $i++) {
        if ($alinhamento == 'C') {
            $pdf->SetXY($x, $y + $offsetY + ($i * $altura));
        } else {
            $pdf->SetXY($x, $y + ($i * $altura));
        }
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

function celulaMultiLinhaComCor($pdf, $largura, $altura, $texto, $borda = 1, $alinhamento = 'L', $maxLinhas = 7, $minLinhas = null, $corAlternada = false) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    $linhas = quebrarTexto($pdf, $texto, $largura);

    if (empty($minLinhas)) {
        $numLinhas = min(count($linhas), $maxLinhas);
    } else {
        $numLinhas = min($minLinhas, $maxLinhas);
    }

    $alturaTotal = $altura * $numLinhas;
    
    // Define cor de fundo
    if ($corAlternada) {
        $pdf->SetFillColor(211, 211, 211); // Cinza claro
    } else {
        $pdf->SetFillColor(255, 255, 255); // Branco
    }
    
    // Desenha a célula com fundo colorido
    $pdf->Rect($x, $y, $largura, $alturaTotal, 'F');
    
    // Desenha a borda
    if ($borda) {
        $pdf->Rect($x, $y, $largura, $alturaTotal);
    }

    if ($alinhamento == 'C') {
        // Calcula deslocamento vertical para centralizar
        $alturaTexto = count($linhas) * $altura;
        $offsetY = ($alturaTotal - $alturaTexto) / 2;

        if ($offsetY < 0) {
            $offsetY = 0;
        }
    }
    
    // Adiciona o texto linha por linha
    for ($i = 0; $i < $numLinhas; $i++) {
        if ($alinhamento == 'C') {
            $pdf->SetXY($x, $y + $offsetY + ($i * $altura));
        } else {
            $pdf->SetXY($x, $y + ($i * $altura));
        }
        $textoLinha = $i < count($linhas) ? $linhas[$i] : '';
        if ($i == $maxLinhas - 1 && count($linhas) > $maxLinhas) {
            $textoLinha = substr($textoLinha, 0, -3) . '...';
        }
        $pdf->Cell($largura, $altura+1, $textoLinha, 0, 0, 'L');
    }
    
    // Posiciona o cursor corretamente após a célula
    $pdf->SetXY($x + $largura, $y);
    
    return $alturaTotal;
}

// Função para criar linha da tabela
function criarLinhaTabela($pdf, $dados, $larguras, $altura = 6, $maxLinhas = 15, $corAlternada = false) {
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // dd($dados, $larguras);

    // Calcula altura necessária para a descrição
    $alturaMaxima = $altura;
    $numLinhas = 1;

    if (isset($dados['objeto']) && strlen($dados['objeto']) > 40) {
        $linhasObjeto = quebrarTexto($pdf, $dados['objeto'], $larguras['objetos']);
        $numLinhasObjeto = min(count($linhasObjeto), $maxLinhas);
        $alturaMaximaObjeto = min($numLinhasObjeto * $altura, $maxLinhas * $altura);
    }

    if (isset($dados['fornecedor']) && strlen($dados['fornecedor']) > 23) {
        $linhasFornecedor = quebrarTexto($pdf, $dados['fornecedor'], $larguras['fornecedores']);
        $numLinhasFornecedor = min(count($linhasFornecedor), $maxLinhas);
        $alturaMaximaFornecedor = min($numLinhasFornecedor * $altura, $maxLinhas * $altura);
    }

    $numLinhas = max($numLinhas, $numLinhasObjeto, $numLinhasFornecedor);
    $alturaMaxima = max($alturaMaxima, $alturaMaximaObjeto, $alturaMaximaFornecedor);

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
        $pdf->SetFillColor(211, 211, 211); // Cinza claro
    } else {
        $pdf->SetFillColor(255, 255, 255); // Branco
    }

    // Agora desenha cada célula com segurança
    $posX = $x;
    
    // Numero Termo
    if (isset($dados['numerotermo'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['numerotermo'], $alturaMaxima, $dados['numerotermo'], 1, 0, 'C', true);
        $posX += $larguras['numerotermo'];
    }

    // Fornecedores
    if (isset($dados['fornecedor'])) {
        $pdf->SetXY($posX, $y);
        celulaMultiLinhaComCor($pdf, $larguras['fornecedores'], $altura, $dados['fornecedor'], 1, 'C', $numLinhas, $numLinhas, $corAlternada);
        $posX += $larguras['fornecedores'];
    }

    // Vigência
    if (isset($dados['vigencia'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['vigencias'], $alturaMaxima, $dados['vigencia'], 1, 0, 'C', true);
        $posX += $larguras['vigencias'];
    }

    // Processo
    if (isset($dados['processo'])) {
        $pdf->SetXY($posX, $y);
        $pdf->Cell($larguras['processos'], $alturaMaxima, $dados['processo'], 1, 0, 'C', true);
        $posX += $larguras['processos'];
    }
    
    // Objeto
    if (isset($dados['objeto'])) {
        $pdf->SetXY($posX, $y);
        celulaMultiLinhaComCor($pdf, $larguras['objetos'], $altura, $dados['objeto'], 1, 'C', $numLinhas, $numLinhas, $corAlternada);
        $posX += $larguras['objetos'];
    }
    
    // Move para próxima linha
    $pdf->SetXY($x, $y + $alturaMaxima);
    
    return $alturaMaxima;
}

function recriarCabecalhoTabela($pdf, $larguras) {
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(220, 220, 220);

    $pdf->Cell($larguras['numerotermo'], 6, 'Numero do Termo', 1, 0, 'C', true);
    $pdf->Cell($larguras['fornecedores'], 6, 'Fornecedor', 1, 0, 'C', true);
    $pdf->Cell($larguras['vigencias'], 6, 'Vigência', 1, 0, 'C', true);
    $pdf->Cell($larguras['processos'], 6, 'Processo', 1, 0, 'C', true);
    $pdf->Cell($larguras['objetos'], 6, 'Objeto', 1, 0, 'C', true);
}

$head1 = "Relatório de Termos a Vencer";
if (!empty($numcgm)) {
    $cgm = Cgm::where('z01_numcgm', $numcgm)->first();
    $head3 = $cgm->z01_nomecomple;
}

if (!empty($datainicial) || !empty($datafim)) {
    $head4 = 'Período ';
    if (!empty($datainicial)) {
        $head4 .= date('d/m/Y', strtotime($datainicial));
    }
    if (!empty($datafim)) {
        if (!empty($datainicial)) {
            $head4 .= ' a ' . date('d/m/Y', strtotime($datafim));
        } else {
            $head4 .= date('d/m/Y', strtotime($datafim));
        }
    }
}
 
if (!empty($ordem)) {
    switch ($ordem) {
        case '1':
            $head5 = "Ordem: Data de Vigência";
            break;
        case '2':
            $head5 = "Ordem: Fornecedor";
            break;
        case '3':
            $head5 = "Ordem: Número do Termo";
            break;
        default:
            $head5 = "Ordem: $ordem";
            break;
    }
}

// Criar instância do FPDF com orientação vertical (Portrait)
$pdf = new PDF('P'); // 'P' = Portrait (vertical)
$pdf->AliasNbPages(); // <- Isso é essencial! Para que o FPDF conte corretamente as páginas
$pdf->setCustomMenu('Patrimonial > Licitações > Relatórios > Conferência > Termos a vencer');
$pdf->AddPage();

// Calcular largura útil da página (descontando margens)
// Para orientação Portrait A4: 210mm = ~190 pontos úteis
$pageWidth = 210; // largura A4 portrait em mm
$margins = 20; // margens esquerda + direita em mm
$usableWidth = $pageWidth - $margins;

// Definir proporções das colunas da tabela (soma deve ser 100)
$columnProportions = array(
    'numerotermo' => 10,
    'fornecedores' => 25,
    'vigencias' => 20,
    'processos' => 15,
    'objetos' => 30,
);

// Calcular larguras reais das colunas
$columnWidths = array();
foreach ($columnProportions as $key => $proportion) {
    $columnWidths[$key] = ($usableWidth * $proportion) / 100;
}

if (!empty($termos[0])) {

    // Cabeçalho da tabela de itens
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(220, 220, 220);

    $pdf->Cell($columnWidths['numerotermo'], 6, 'Nº Termo', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['fornecedores'], 6, 'Fornecedor', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['vigencias'], 6, 'Vigência', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['processos'], 6, 'Processo', 1, 0, 'C', true);
    $pdf->Cell($columnWidths['objetos'], 6, 'Objeto', 1, 1, 'C', true);

    // Adicionando itens à tabela
    $pdf->SetFont('Arial', '', 8);
    $linhaIndex = 0; // Contador para alternar cores
    
    foreach ($termos as $k => $item) {
        // Preparar dados da linha
        $dadosLinha = array(
            'numerotermo' => $item['numerotermo'] ?? '',
            'fornecedor' => $item['fornecedor'] ?? '',
            'vigencia' => $item['vigencia'] ?? '',
            'processo' => $item['processo'] ?? '',
            'objeto' => $item['objeto'] ?? '',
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
    $pdf->Cell((($usableWidth * 100) / 100), 6, 'Nenhum termo a vencer registrado.', 1, 1, 'C');

}

$nome_arquivo = 'Relatório_de_termos_a_vencer.pdf';

// Envia os headers para o navegador
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $nome_arquivo . '"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Gerando o PDF
// $pdf->Output($nome_arquivo);
$pdf->Output();
?>