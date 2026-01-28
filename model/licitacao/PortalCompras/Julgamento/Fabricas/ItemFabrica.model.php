<?php

require_once("model/licitacao/PortalCompras/Julgamento/Item.model.php");
require_once("model/licitacao/PortalCompras/Julgamento/Comandos/ValidaTipoJulgamento.model.php");
require_once("model/licitacao/PortalCompras/Julgamento/Fabricas/RankingFabrica.model.php");
require_once("model/licitacao/PortalCompras/Julgamento/Fabricas/LanceFabrica.model.php");

class ItemFabrica
{
    /**
     * Cria item
     *
     * @param array $dados
     * @return Item
     */
    public function criar(array $dados): Item
    {
        $item = new Item();
        $propostaFabrica = new PropostaFabrica();
        $rankingFabrica = new RankingFabrica();
        $lanceFabrica = new LanceFabrica();

        $item->setId($dados['_id']);

        $propostas = $propostaFabrica->criarLista($dados['Propostas']);
        $item->setPropostas($propostas);

        $ranking = $rankingFabrica->criarLista($dados['Ranking']);
        $item->setRanking($ranking);

        $tipoJulgamento = (new ValidaTipoJulgamento)->execute($dados['tipoJulgamento']);
        $item->setTipoJulgamento($tipoJulgamento);

        $lances = $lanceFabrica->criarLista($dados['Lances']);
        $item->setLances($lances);

        return $item;
    }

    /**
     * Cria Lista de lotes
     *
     * @param array $lotes
     * @return array
     */
    public function criarLista(array $itens, array $dados): array
    {
        $listaItens = [];
        $aInabilitados = $dados['Inabilitados'];
        $aForneInabilitadosUnic = array_column($aInabilitados, 'IdFornecedor');
        $aForneInabilitadosUnic = array_unique($aForneInabilitadosUnic); // Remove duplicatas

        foreach($itens as $item) {

            $aRankings = $item['Ranking'];

            $prioritarios = [];
            $posteriores = [];

            foreach ($aRankings as $rank) {
                if (in_array($rank['IdFornecedor'], $aForneInabilitadosUnic)) {
                    continue;
                } else {
                    $prioritarios[] = $rank;
                }
            }

            $aForneReordenados = array_merge($prioritarios, $posteriores);

            foreach ($aForneReordenados as $index => &$forne) {
                $forne['Posicao'] = $index + 1;
            }
            unset($forne);
            
            if($item['PropostasReadequadas']){
                $item['Propostas'] = $item['PropostasReadequadas'];
            }

            if($item['Propostas'] == null){
                continue;
            }

            $propostasFiltradas = array_filter($item['Propostas'], function ($proposta) use ($aForneInabilitadosUnic) {
                return
                   !in_array($proposta['IdFornecedor'], $aForneInabilitadosUnic, true);
            });

            $item['Propostas'] = $propostasFiltradas;

            $item['Ranking'] = $aForneReordenados;

            if($item['Lances'] == null){
                $item['Lances'] = $dados['Lances'];
            }

            $lancesValidos = array_filter($item['Lances'], function ($lance) {
                return !empty($lance['Valido']);
            });

            $item['Lances'] = $lancesValidos;

            $listaItens[] = $this->criar($item);
        }

        return $listaItens;
    }
}
