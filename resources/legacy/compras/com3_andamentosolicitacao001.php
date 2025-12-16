<?php

use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use DateTime;

require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");

// Inicialização com tratamento de erro
try {
    $oGet = db_utils::postMemory($_GET);

    // Verificar se o número da solicitação foi fornecido
    if (empty($oGet->pc10_numero)) {
        throw new \Exception('Número da solicitação não informado');
    }
    $solicitapesquisa = $oGet->pc10_numero;

    $DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
    $SolicitaRepository = new SolicitaRepository();
    $tiposolicitacao = $SolicitaRepository->getSolicitacao($oGet->pc10_numero);

    if($tiposolicitacao->pc10_solicitacaotipo == 4){
        $compilacao = $SolicitaRepository->getCompilacao($oGet->pc10_numero);
        if($compilacao){
            $solicitapesquisa .= ','.$compilacao->pc10_numero;
        }
    }

    if($tiposolicitacao->pc10_solicitacaotipo == 3){
        $solicitacoes = $SolicitaRepository->getSolicitaVinculo($oGet->pc10_numero);
        if($solicitacoes){
            foreach ($solicitacoes as $solicitacao) {
                $solicitapesquisa .= ','.$solicitacao->pc53_solicitafilho;
            }
        }
    }

    $andamentosolicitacao = $DbhistandamentosolicitacaoRepository->getDbhistandamentosolicitacao($solicitapesquisa);

    // Calcular o tempo desde o último andamento para cada registro
    $totalRegistros = count($andamentosolicitacao);
    for ($i = 0; $i < $totalRegistros; $i++) {
        // Para o registro mais recente, não há andamento anterior
        if ($i === $totalRegistros - 1) {
            $andamentosolicitacao[$i]->tempo_desde_ultimo = '-';
            continue;
        }

        // Obter datas e horas do andamento atual e do próximo (mais recente)
        $dataAtual = $andamentosolicitacao[$i + 1]->db150_data . ' ' . $andamentosolicitacao[$i + 1]->db150_hora;
        $dataProximo = $andamentosolicitacao[$i]->db150_data . ' ' . $andamentosolicitacao[$i]->db150_hora;

        // Calcular a diferença
        $dataAtualObj = new DateTime($dataAtual);
        $dataProximoObj = new DateTime($dataProximo);
        $diferenca = $dataAtualObj->diff($dataProximoObj);

        // Formatar a diferença
        $tempoDecorrido = '';
        if ($diferenca->days > 0) {
            $tempoDecorrido .= $diferenca->days . ' dia(s) ';
        }
        if ($diferenca->h > 0 || $diferenca->i > 0) {
            $tempoDecorrido .= $diferenca->h . 'h ' . $diferenca->i . 'min';
        } else if ($tempoDecorrido === '') {
            $tempoDecorrido = 'Menos de 1 minuto';
        }

        $andamentosolicitacao[$i]->tempo_desde_ultimo = $tempoDecorrido;
    }

    $erro = null;
} catch (\Exception $e) {
    $erro = $e->getMessage();
    $andamentosolicitacao = [];
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script language="JavaScript" type="text/javascript" src="scripts/scripts.js"></script>
    <title>Histórico de Andamentos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
            font-size: 14px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: none;
            border: none;
        }
        th {
            padding: 12px;
            text-align: center;
            background-color: #f8f9fa;
            color: #495057;
            font-weight: bold;
            border: 1px solid #ddd;
        }
        td {
            padding: 12px;
            text-align: center;
            border: none;
        }
        td:first-child {
            min-width: 300px;
            text-align: left;
        }
        tr {
            border: none;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #e9ecef;
        }
        .empty-message {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #6c757d;
        }
        .timestamp {
            white-space: nowrap;
        }
        .time-diff {
            color: #6c757d;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container">
    <?php if ($erro): ?>
    <div class="alert alert-danger">
        <strong>Erro:</strong> <?php echo htmlspecialchars($erro); ?>
    </div>
    <?php endif; ?>

    <?php if (empty($andamentosolicitacao) && !$erro): ?>
    <div class="alert alert-info">
        Nenhum registro de andamento encontrado para esta solicitação.
    </div>
    <?php endif; ?>

    <?php if (!empty($andamentosolicitacao)): ?>
    <table>
        <thead>
        <tr>
            <th>Descrição</th>
            <th>Documento</th>
            <th>Data e Hora</th>
            <th>Departamento</th>
            <th>Usuário</th>
            <th>Desde o último andamento</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($andamentosolicitacao as $andamento): ?>
        <tr>
            <td><?php echo utf8_decode($andamento->db150_descricao); ?></td>
            <td>
                <?php if (in_array($andamento->db150_tipodocumento, [4, 2, 9])): ?>
                    <a href="javascript:void(0);" onclick="js_abreconsulta(<?php echo $andamento->db150_tipodocumento; ?>, '<?php echo $andamento->db150_documento; ?>')">
                        <?php echo htmlspecialchars($andamento->db150_documento); ?>
                    </a>
                <?php else: ?>
                    <?php echo htmlspecialchars($andamento->db150_documento); ?>
                <?php endif; ?>
            </td>
            <td class="timestamp"><?php
                $data = DateTime::createFromFormat('Y-m-d', $andamento->db150_data);
                echo htmlspecialchars($data ? $data->format('d/m/Y') : $andamento->db150_data);
            ?> às <?php echo htmlspecialchars($andamento->db150_hora); ?></td>
            <td><?php echo utf8_decode(htmlspecialchars($andamento->descrdepto)); ?></td>
            <td><?php echo htmlspecialchars($andamento->nome); ?></td>
            <td class="time-diff"><?php echo htmlspecialchars($andamento->tempo_desde_ultimo); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
</body>
</html>
<script>
    function js_abreconsulta(tipo,documento) {

        if (tipo == 4 || tipo == 6 || tipo == 7) {

            js_OpenJanelaIframe('CurrentWindow.corpo',
                'db_iframe_infolic',
                'lic3_licitacao002.php?l20_codigo='+documento,
                'Consulta Licitação',true);
        }
        if(tipo == 2 || tipo == 3) {
            js_OpenJanelaIframe('CurrentWindow.corpo',
                'db_iframe_infolic',
                'com3_pesquisaprocessocompras003.php?pc80_codproc='+documento,
                'Pesquisa', true);
        }
        if(tipo == 9) {
            js_OpenJanelaIframe('CurrentWindow.corpo',
                'db_iframe_infolic',
                'con4_consacordos003.php?ac16_sequencial='+documento,
                'Pesquisa',true);
        }
    }
</script>
