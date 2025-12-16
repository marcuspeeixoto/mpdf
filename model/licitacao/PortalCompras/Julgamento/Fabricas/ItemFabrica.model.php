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

        foreach($itens as $item) {

            $aInabilitados = $dados['Inabilitados'];
            $aRankings = $item['Ranking'];
            $aForneInabilitadosUnic = array_column($aInabilitados, 'IdFornecedor');
            $aForneInabilitadosUnic = array_unique($aForneInabilitadosUnic); // Remove duplicatas

            $prioritarios = [];
            $posteriores = [];

            foreach ($aRankings as $rank) {
                if (in_array($rank['IdFornecedor'], $aForneInabilitadosUnic)) {
                    $posteriores[] = $rank;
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

            $item['Ranking'] = $aForneReordenados;

            if($item['Lances'] == null){
                $item['Lances'] = $dados['Lances'];
            }

            $listaItens[] = $this->criar($item);
        }

        return $listaItens;
    }
}
