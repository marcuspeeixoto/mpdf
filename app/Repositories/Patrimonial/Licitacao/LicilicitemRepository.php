<?php

namespace App\Repositories\Patrimonial\Licitacao;
use cl_liclicitem;
use App\Models\Patrimonial\Licitacao\Liclicitem;
use App\Support\String\StringHelper;
use Illuminate\Support\Facades\DB;

class LicilicitemRepository
{
    private Liclicitem $model;

    public function __construct()
    {
        $this->model = new Liclicitem();
    }

    /**
     * Retorna todos os registros da tabela Liclicitem.
     * 
     * @return \Illuminate\Database\Eloquent\Collection Retorna todos os registros encontrados.
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Encontra registros no banco de dados com base em uma coluna e condição fornecidas.
     *
     * @param string $column Nome da coluna para aplicar a condição de pesquisa.
     * @param mixed $conditions Valor da condição para a busca.
     * @return Liclicitem
     */
    public function find($column, $conditions)
    {
        return $this->model->where($column, $conditions)->get();
    }

    /**
     * Encontra um registro pelo ID ou gera uma exceção se não encontrado.
     * 
     * @param int $id Identificador único do registro.
     * @return Liclicitem Retorna o registro encontrado.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Se o registro não for encontrado.
     */
    public function findId($id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Insere um novo registro no banco de dados.
     *
     * Esta função gera um novo código de item (`l21_codigo`) utilizando o método `getNextval` 
     * do modelo `Liclicitem` e em seguida cria um novo registro com os dados fornecidos.
     *
     * @param array $dados Dados a serem inseridos no novo registro.
     *
     * @return Liclicitem|null Retorna a instância do modelo `Liclicitem` com os dados inseridos, 
     * ou `null` em caso de falha.
     */
    public function insert(array $dados): ?Liclicitem
    {
        $l21_codigo = $this->model->getNextval();
        $dados['l21_codigo'] =  $l21_codigo;
        return $this->model->create($dados);
    }

    /**
     * Remove um registro de Liclicitem pelo código.
     *
     * Esta função executa uma consulta SQL diretamente para excluir um item da tabela `liclicitem`
     * com o código fornecido.
     *
     * @param int $l21_codigo Código do item a ser removido.
     *
     * @return bool Retorna `true` se a operação de exclusão foi bem-sucedida, 
     * ou `false` em caso de falha.
     */
    public function delete($l21_codigo)
    {
        $sql = "DELETE FROM liclicitem WHERE l21_codigo = $l21_codigo";
        return DB::statement($sql);
    }

    /**
     * Obtém a ordem dos itens para uma licitação específica.
     *
     * Esta função utiliza uma instância da classe `cl_liclicitem` para realizar uma consulta 
     * e retornar a ordem dos itens relacionados ao código de licitação fornecido.
     *
     * @param int $l20_codigo Código da licitação.
     *
     * @return array Resultados da consulta que contém a ordem dos itens da licitação.
     */
    public function getOrdemItens($l20_codigo)
    {
        $cllicitem = new cl_liclicitem();
        $sql = $cllicitem->queryOrdemItens($l20_codigo);
        return DB::select($sql);
    }

    public function getItensLicitacao($l20_codigo,$l224_forne,$lote)
    {
        $cllicitem = new cl_liclicitem();
        $sql = $cllicitem->getItensLicitacao($l20_codigo,$l224_forne,$lote);
        return DB::select($sql);
    }
    public function getPrecoReferencia($l20_codigo)
    {
        $cllicitem = new cl_liclicitem();
        $sql = $cllicitem->getPrecoReferencia($l20_codigo);
        return DB::select($sql);
    }

    public function getBiddingItems($liclicita, $orcamforne, $loteNumero)
    {
        $query = DB::table('liclicitem')
            ->distinct()
            ->select(
                'l20_mododisputa',
                'l21_ordem',
                'pc22_orcamitem',
                'pc01_codmater',
                'pc01_descrmater',
                'pc01_taxa',
                'pc01_tabela',
                'pc01_complmater',
                'l04_seq',
                'l04_codigo',
                'l04_descricao',
                'm61_descr as unidade',
                'l224_quant as quantidade',
                DB::raw("'-' as percentual"),
                'l224_vlrun as vlr_unitario',
                'l224_valor as vlr_total',
                'l224_marca as marca',
                'pc11_codigo',
                'pc11_numero',
                'pc11_reservado',
                'pc23_obs'
            )
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita') // licitacao.liclicita
            ->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem') // compras.pcprocitem
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem') // compras.solicitem
            ->join('compras.solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'compras.solicitem.pc11_codigo') // compras.solicitempcmater
            ->join('compras.pcmater', 'pcmater.pc01_codmater', '=', 'compras.solicitempcmater.pc16_codmater') // compras.pcmater
            ->join('compras.solicitemunid', 'solicitemunid.pc17_codigo', '=', 'compras.solicitem.pc11_codigo') // compras.solicitemunid
            ->join('material.matunid', 'matunid.m61_codmatunid', '=', 'compras.solicitemunid.pc17_unid') // material.matunid
            ->join('licitacao.licpropostavinc', 'licpropostavinc.l223_liclicita', '=', 'licitacao.liclicitem.l21_codliclicita') // licitacao.licpropostavinc
            ->join('licitacao.licproposta', function ($join) { // licproposta.licproposta
                $join->on('l224_codigo', '=', 'licitacao.licpropostavinc.l223_codigo')
                    ->on('l224_propitem', '=', 'licitacao.liclicitem.l21_codpcprocitem');
            })
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo') // licitacao.pcorcamitemlic
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem') // compras.pcorcamitem
            ->leftJoin('compras.pcorcamval', function ($join) use ($orcamforne) {
                $join->on('pc23_orcamitem', '=', 'compras.pcorcamitem.pc22_orcamitem')
                    ->where('pc23_orcamforne', '=', $orcamforne);
            })
            ->leftJoin('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo') // licitacao.liclicitemlote
            ->where('l21_codliclicita', $liclicita)
            ->where('l223_fornecedor', $orcamforne)
            ->where('l04_numerolote', $loteNumero);
        
        return $query->orderBy('l21_ordem')->get();
    }

    public function getBiddingItemsWithoutProposal($liclicita, $orcamforne, $loteNumero)
    {
        $query = DB::table('liclicitem')
            ->distinct()
            ->select(
                'l20_mododisputa',
                'l21_ordem',
                'pc22_orcamitem',
                'pc01_codmater',
                'pc01_descrmater',
                'pc01_taxa',
                'pc01_tabela',
                'pc01_complmater',
                'l04_seq',
                'l04_codigo',
                'l04_descricao',
                'm61_descr as unidade',
                'pc11_quant as quantidade',
                DB::raw("'-' as percentual"),
                DB::raw("NULL vlr_unitario"),
                DB::raw("NULL as vlr_total"),
                DB::raw("NULL as marca"),
                'pc11_codigo',
                'pc11_numero',
                'pc11_reservado',
                'pc23_obs'
            )
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita') // licitacao.liclicita
            ->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem') // compras.pcprocitem
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem') // compras.solicitem
            ->join('compras.solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'compras.solicitem.pc11_codigo') // compras.solicitempcmater
            ->join('compras.pcmater', 'pcmater.pc01_codmater', '=', 'compras.solicitempcmater.pc16_codmater') // compras.pcmater
            ->join('compras.solicitemunid', 'solicitemunid.pc17_codigo', '=', 'compras.solicitem.pc11_codigo') // compras.solicitemunid
            ->join('material.matunid', 'matunid.m61_codmatunid', '=', 'compras.solicitemunid.pc17_unid') // material.matunid
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo') // licitacao.pcorcamitemlic
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem') // compras.pcorcamitem
            ->leftJoin('compras.pcorcamval', function ($join) use ($orcamforne) {
                $join->on('pc23_orcamitem', '=', 'compras.pcorcamitem.pc22_orcamitem')
                    ->where('pc23_orcamforne', '=', $orcamforne);
            })
            ->leftJoin('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo') // licitacao.liclicitemlote
            ->where('l21_codliclicita', $liclicita)
            ->where('l04_numerolote', $loteNumero);
        
        return $query->orderBy('l21_ordem')->get();
    }

    public function getLowestBidWithoutBidding($liclicita, $loteNumero)
    {
        $query = DB::table('liclicitem')
            ->select(
                'licproposta.l224_codigo',
                DB::raw('SUM(licproposta.l224_valor) as total_valor')
            )
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('licitacao.licpropostavinc', 'licpropostavinc.l223_liclicita', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('licitacao.licproposta', function ($join) {
                $join->on('l224_codigo', '=', 'licitacao.licpropostavinc.l223_codigo')
                    ->on('l224_propitem', '=', 'licitacao.liclicitem.l21_codpcprocitem');
            })
            ->leftJoin('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->where('l21_codliclicita', $liclicita)
            ->where('l04_numerolote', $loteNumero)
            ->groupBy('licproposta.l224_codigo')
            ->orderBy('total_valor', 'asc');
        
        return $query->orderBy('total_valor', 'asc')->first();    
    }

    public function getBidItemQuantities($liclicita, $loteNumero, $orcamforne)
    {
        $query = liclicitem::select(
                'l21_ordem',
                'pc11_quant'
            )
            ->distinct()
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita') // licitacao.liclicita
            ->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem') // compras.pcprocitem
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem') // compras.solicitem
            ->leftJoin('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo') // licitacao.liclicitemlote
            ->where('l21_codliclicita', $liclicita)
            ->where('l04_numerolote', $loteNumero);
        
        return $query->orderBy('l21_ordem')->get();
    }
    
    public function getItensLotes($l20_codigo, $limit, $offset, $isPaginate){
        $query = $this->model->query();

        $query->select(
            'pc81_codprocitem',
            'pc01_codmater',
            'pc01_descrmater',
            'pc11_quant',
            DB::raw('
                CASE
                    WHEN pc80_criterioadjudicacao = 3 THEN si02_vlprecoreferencia
                    ELSE si02_vlpercreferencia
                END as vlrun
            '),
            'si02_vlprecoreferencia',
            DB::raw('
                CASE
                    WHEN pc11_reservado = \'t\' THEN \'SIM\'
                    ELSE \'NÃO\'
                END as reservado
            '),
            'l21_codigo',
            'l04_codigo',
            'l04_descricao',
            'l21_situacao',
            'l04_codlilicitalote',
            DB::raw('l04_codlilicitalote as lote_id'),
            DB::raw('l04_descricao as lote')
        );

        $query->leftJoin(
            'liclicitemlote',
            'liclicitemlote.l04_liclicitem',
            '=',
            'liclicitem.l21_codigo'
        );

        $query->join(
            'liclicita',
            'liclicita.l20_codigo',
            '=',
            'liclicitem.l21_codliclicita'
        );
        $query->join(
            'pcprocitem',
            'liclicitem.l21_codpcprocitem',
            '=',
            'pcprocitem.pc81_codprocitem'
        );
        $query->join(
            'pcproc',
            'pcproc.pc80_codproc',
            '=',
            'pcprocitem.pc81_codproc'
        );
        $query->join(
            'solicitem',
            'solicitem.pc11_codigo',
            '=',
            'pcprocitem.pc81_solicitem'
        );
        $query->join(
            'solicita',
            'solicita.pc10_numero',
            '=',
            'solicitem.pc11_numero'
        );
        $query->join(
            'db_depart',
            'db_depart.coddepto',
            '=',
            'solicita.pc10_depto'
        );
        $query->join(
            'db_usuarios',
            'solicita.pc10_login',
            '=',
            'db_usuarios.id_usuario'
        );
        $query->leftJoin(
            'pcorcamitemproc',
            'pc31_pcprocitem',
            '=',
            'pc81_codprocitem'
        );
        $query->leftJoin(
            'itemprecoreferencia',
            'si02_itemproccompra',
            '=',
            'pc31_orcamitem'
        );
        $query->leftJoin(
            'solicitemunid',
            'solicitemunid.pc17_codigo',
            '=',
            'solicitem.pc11_codigo'
        );
        $query->leftJoin(
            'matunid',
            'matunid.m61_codmatunid',
            '=',
            'solicitemunid.pc17_unid'
        );
        $query->leftJoin(
            'solicitempcmater',
            'solicitempcmater.pc16_solicitem',
            '=',
            'solicitem.pc11_codigo'
        );
        $query->leftJoin(
            'pcmater',
            'pcmater.pc01_codmater',
            '=',
            'solicitempcmater.pc16_codmater'
        );
        $query->leftJoin(
            'solicitemele',
            'solicitemele.pc18_solicitem',
            '=',
            'solicitem.pc11_codigo'
        );

        $query->where('l21_codliclicita', $l20_codigo);

        $query->orderBy('pc81_codprocitem', 'ASC');
        $query->orderBy('l04_codigo', 'ASC');

        $total = $query->count();

        if($isPaginate){
            $query->limit($limit);
            $query->offset(($offset * $limit));
        }

        $data = $query->get()->toArray();

        return ['total' => $total, 'data' => $data];
    }

    public function getItensByDispensa($l20_codigo){
        return $this->model->where('l21_codliclicita', $l20_codigo)->get()->toArray();
    }

    public function getAll(int $l20_codigo){
        return $this->model
            ->where('l21_codliclicita', $l20_codigo)
            ->orderBy('l21_codigo', 'asc')
            ->get()
            ->toArray();
    }

    public function updateSeq($l21_codigo, $l21_ordem){
        return $this->model->where('l21_codigo', $l21_codigo)->update(['l21_ordem' => $l21_ordem]);
    }

    public function deleteByLicitacao($l20_codigo){
        return $this->model
            ->where('l21_codliclicita', $l20_codigo)
            ->delete();
    }

    public function getCriterioAdjudicacaoByProcessoDecompra($l20_codigo){
        return $this->model->select('pcproc.pc80_criterioadjudicacao')
            ->join(
                'pcprocitem',
                'pcprocitem.pc81_codprocitem',
                '=',
                'liclicitem.l21_codpcprocitem'
            )
            ->join(
                'pcproc',
                'pcproc.pc80_codproc',
                '=',
                'pcprocitem.pc81_codproc'
            )
            ->where('l21_codliclicita', $l20_codigo)
            ->groupBy('pc80_criterioadjudicacao')
            ->get();
    }

    public function getReferencePrice($codigoLicitacao, $codigoLicitacaoItem)
    {
        return Liclicitem::select('sicom.itemprecoreferencia.si02_vltotalprecoreferencia', 'sicom.itemprecoreferencia.si02_vlprecoreferencia', 'sicom.itemprecoreferencia.si02_qtditem')
            ->join('compras.pcprocitem', 'liclicitem.l21_codpcprocitem', '=', 'pcprocitem.pc81_codprocitem')
            ->join('compras.pcproc', 'pcproc.pc80_codproc', '=', 'pcprocitem.pc81_codproc')
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
            ->join('compras.solicita', 'solicita.pc10_numero', '=', 'solicitem.pc11_numero')
            ->join('compras.pcorcamitemproc', 'pcorcamitemproc.pc31_pcprocitem', '=', 'pcprocitem.pc81_codprocitem')
            ->join('compras.pcorcamitem as orcpcproc', 'orcpcproc.pc22_orcamitem', '=', 'pcorcamitemproc.pc31_orcamitem')
            ->join('sicom.itemprecoreferencia', 'itemprecoreferencia.si02_itemproccompra', '=', 'orcpcproc.pc22_orcamitem')
            ->where('licitacao.liclicitem.l21_codliclicita', $codigoLicitacao)
            ->where('licitacao.liclicitem.l21_ordem', $codigoLicitacaoItem)
            ->first();
    }

    public function getReferencePriceLot($codigoLicitacao, $numeroLoteCodigo)
    {
        return Liclicitem::selectRaw('
                SUM(sicom.itemprecoreferencia.si02_vltotalprecoreferencia) as si02_vlprecoreferencia
            ')
            ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcprocitem', 'liclicitem.l21_codpcprocitem', '=', 'pcprocitem.pc81_codprocitem')
            ->join('compras.pcproc', 'pcproc.pc80_codproc', '=', 'pcprocitem.pc81_codproc')
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
            ->join('compras.solicita', 'solicita.pc10_numero', '=', 'solicitem.pc11_numero')
            ->join('compras.pcorcamitemproc', 'pcorcamitemproc.pc31_pcprocitem', '=', 'pcprocitem.pc81_codprocitem')
            ->join('compras.pcorcamitem as orcpcproc', 'orcpcproc.pc22_orcamitem', '=', 'pcorcamitemproc.pc31_orcamitem')
            ->join('sicom.itemprecoreferencia', 'itemprecoreferencia.si02_itemproccompra', '=', 'orcpcproc.pc22_orcamitem')
            ->where('licitacao.liclicitem.l21_codliclicita', $codigoLicitacao)
            ->where('licitacao.liclicitemlote.l04_numerolote', $numeroLoteCodigo)
            ->first();
    }
    
    /**
     * Obtém o código do item de julgamento baseado nos códigos da licitação e do item de licitação.
     *
     * Esta função realiza uma série de junções entre tabelas para obter o código do item de julgamento 
     * com base nos códigos da licitação e do item de licitação fornecidos.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $codigoLicitacaoItem Código do item da licitação.
     *
     * @return Liclicitem|null Retorna o código do item de julgamento encontrado, ou `null` caso não encontrado.
     */
    public function getJulgItemCode($codigoLicitacao, $codigoLicitacaoItem)
    {
        return Liclicitem::select('l30_codigo', 'pc22_orcamitem')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->leftJoin('licitacao.julgitem', 'julgitem.l30_orcamitem', '=', 'compras.pcorcamitem.pc22_orcamitem')
            // ->join('compras.pcorcamval', 'pcorcamval.pc23_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
            ->where('liclicita.l20_codigo', $codigoLicitacao)
            ->where('liclicitem.l21_ordem', $codigoLicitacaoItem)
            ->distinct()
            ->first();
    }

    /**
     * Obtém a lista de fornecedores e propostas para um item de licitação.
     *
     * Esta função realiza uma consulta para obter a lista de fornecedores e suas propostas para 
     * um item de licitação específico, incluindo o valor da proposta.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $codigoLicitacaoItem Código do item da licitação.
     *
     * @return array Lista de fornecedores e suas propostas ordenadas pelo valor da proposta.
     */
    public function getProposalSupplierList($codigoLicitacao, $codigoLicitacaoItem, $valorDeReferencia)
    {
        $query = Liclicitem::select(
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'julgfornelic.l38_julgfornelicstatus',
            'pcorcamitem.pc22_orcamitem',
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_numcgm',
            'cgm.z01_cgccpf',
            'cgm.z01_nome',
            'licproposta.l224_sequencial',
            'licproposta.l224_vlrun'
        )
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
        ->leftJoin('licitacao.julgforne', function($join) {
            $join->on('licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgforne.l34_orcamitem', '=', 'pcorcamitem.pc22_orcamitem');
        })
        ->leftJoin('licitacao.julgfornelic', function($join) {
            $join->on('licitacao.julgfornelic.l38_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgfornelic.l38_liclicita', '=', 'liclicita.l20_codigo');
        })
        ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')

        ->join('licitacao.pcorcamfornelic', 'licitacao.pcorcamfornelic.pc31_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
        ->join('compras.pcorcamitem as orcitemcompras', 'orcitemcompras.pc22_orcamitem', '=', 'compras.pcorcamitemproc.pc31_orcamitem')

        ->join('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
        })

        ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'orcitemcompras.pc22_orcamitem')
        ->where('liclicita.l20_codigo', '=', $codigoLicitacao)
        ->where('liclicitem.l21_ordem', '=', $codigoLicitacaoItem)

        ->where(function($query) {
            $query->whereNotIn('julgfornelic.l38_julgfornelicstatus', [2, 3])
                  ->orWhereNull('julgfornelic.l38_julgfornelicstatus');
        });

        if (!empty($valorDeReferencia)) {
            $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
            ]);
        }

        $query->orderByRaw("
                CASE 
                    WHEN licproposta.l224_sequencial IS NULL AND licproposta.l224_vlrun IS NULL THEN 0 
                    ELSE 1 
                END
            ")
            ->orderByRaw("
                CASE 
                    WHEN licproposta.l224_sequencial IS NULL AND licproposta.l224_vlrun IS NULL THEN cgm.z01_nome
                    ELSE NULL
                END ASC
            ")
            ->orderByDesc(DB::raw("
                CASE 
                    WHEN licproposta.l224_sequencial IS NOT NULL AND licproposta.l224_vlrun IS NOT NULL 
                    THEN licproposta.l224_vlrun 
                    ELSE NULL 
                END
            "));

        return $query->get();
    }
    
    public function getSupplierList($codigoLicitacao, $codigoLicitacaoItem, $valorDeReferencia)
    {
        $query = Liclicitem::select(
            'liclicita.l20_codigo',
            'liclicitem.l21_codigo',
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'julgfornelic.l38_julgfornelicstatus',
            'pcorcamitem.pc22_orcamitem',
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_numcgm',
            'cgm.z01_cgccpf',
            'cgm.z01_nome',
            'licproposta.l224_sequencial',
            'licproposta.l224_vlrun'
        )
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
        ->leftJoin('licitacao.julgforne', function($join) {
            $join->on('licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgforne.l34_orcamitem', '=', 'pcorcamitem.pc22_orcamitem');
        })
        ->leftJoin('licitacao.julgfornelic', function($join) {
            $join->on('licitacao.julgfornelic.l38_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgfornelic.l38_liclicita', '=', 'liclicita.l20_codigo');
        })
        ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')

        ->join('licitacao.pcorcamfornelic', 'licitacao.pcorcamfornelic.pc31_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
        ->join('compras.pcorcamitem as orcitemcompras', 'orcitemcompras.pc22_orcamitem', '=', 'compras.pcorcamitemproc.pc31_orcamitem')

        ->leftJoin('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
        })

        ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'orcitemcompras.pc22_orcamitem')
        ->where('liclicita.l20_codigo', '=', $codigoLicitacao)
        ->where('liclicitem.l21_ordem', '=', $codigoLicitacaoItem)
        ->where(function($query) {
            $query->whereNotIn('julgfornelic.l38_julgfornelicstatus', [2, 3])
                  ->orWhereNull('julgfornelic.l38_julgfornelicstatus');
        });

        if (!empty($valorDeReferencia)) {
            $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
            ]);
        }

        $query->orderByRaw("
                CASE 
                    WHEN licproposta.l224_sequencial IS NULL AND licproposta.l224_vlrun IS NULL THEN 0 
                    ELSE 1 
                END
            ")
            ->orderByRaw("
                CASE 
                    WHEN licproposta.l224_sequencial IS NULL AND licproposta.l224_vlrun IS NULL THEN cgm.z01_nome
                    ELSE NULL
                END ASC
            ")
            ->orderByDesc(DB::raw("
                CASE 
                    WHEN licproposta.l224_sequencial IS NOT NULL AND licproposta.l224_vlrun IS NOT NULL 
                    THEN licproposta.l224_vlrun 
                    ELSE NULL 
                END
            "));

        return $query->get();
    }

    /**
     * Obtém a lista de fornecedores e propostas para um lote da licitação.
     *
     * Esta função realiza uma consulta para obter a lista de fornecedores e suas propostas para 
     * um lote de uma licitação específica, incluindo o valor da proposta.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $numeroLoteCodigo Código do lote da licitação.
     *
     * @return array Lista de fornecedores e suas propostas ordenadas pelo valor da proposta.
     */
    public function getProposalSupplierListLots($codigoLicitacao, $numeroLoteCodigo, $valorDeReferencia)
    {
        $query = Liclicitem::select(
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'julgfornelic.l38_julgfornelicstatus',
            'liclicitemlote.l04_numerolote',
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_cgccpf',
            'cgm.z01_nome',
            'licproposta.l224_codigo',
            DB::raw('SUM(licproposta.l224_valor) as l224_vlrun')
        )
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
        ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->leftJoin('licitacao.julgforne', function($join) {
            $join->on('licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgforne.l34_numerolote', '=', 'liclicitemlote.l04_numerolote');
        })
        ->leftJoin('licitacao.julgfornelic', function($join) {
            $join->on('licitacao.julgfornelic.l38_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgfornelic.l38_liclicita', '=', 'licitacao.liclicitem.l21_codliclicita');
        })
        ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
        ->join('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'licitacao.liclicitem.l21_codpcprocitem');
        })
        ->leftJoin('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'pcorcamitem.pc22_orcamitem')
        ->where('licitacao.liclicitem.l21_codliclicita', '=', $codigoLicitacao)
        ->where('liclicitemlote.l04_numerolote', '=', $numeroLoteCodigo)
        ->where(function($query) {
            $query->whereNotIn('julgfornelic.l38_julgfornelicstatus', [2, 3])
                ->orWhereNull('julgfornelic.l38_julgfornelicstatus');
        })
        ->groupBy([
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'julgfornelic.l38_julgfornelicstatus',
            'liclicitemlote.l04_numerolote',
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_cgccpf',
            'cgm.z01_nome',
            'licproposta.l224_codigo',
        ]);

        if (!empty($valorDeReferencia)) {
            $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
            ]);
        }

        $query->orderByRaw("
                CASE 
                    WHEN licproposta.l224_vlrun IS NULL THEN 0 
                    ELSE 1 
                END
            ")
            ->orderByRaw("
                CASE 
                    WHEN licproposta.l224_vlrun IS NULL THEN cgm.z01_nome
                    ELSE NULL
                END ASC
            ")
            ->orderByDesc(DB::raw("
                CASE 
                    WHEN licproposta.l224_vlrun IS NOT NULL 
                    THEN licproposta.l224_vlrun 
                    ELSE NULL 
                END
            "));

        return $query->get();
    }

    public function getSupplierListLots($codigoLicitacao, $numeroLoteCodigo, $valorDeReferencia)
    {
        $query = Liclicitem::select(
                'julgforne.l34_codigo',
                'julgforne.l34_julgfornestatus',
                'julgfornelic.l38_julgfornelicstatus',
                'liclicitemlote.l04_numerolote',
                'pcorcamforne.pc21_orcamforne',
                'cgm.z01_cgccpf',
                'cgm.z01_nome',
                DB::raw('MIN(licproposta.l224_sequencial) AS l224_sequencial'),
                DB::raw('SUM(licproposta.l224_valor) AS l224_vlrun')
            )
            ->join('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'liclicitem.l21_codigo')
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'liclicitem.l21_codliclicita')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('compras.pcorcam', 'pcorcam.pc20_codorc', '=', 'pcorcamitem.pc22_codorc')
            ->join('compras.pcorcamforne', 'pcorcamforne.pc21_codorc', '=', 'pcorcam.pc20_codorc')
            ->leftJoin('licitacao.julgforne', function($join) {
                $join->on('julgforne.l34_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
                    ->on('julgforne.l34_numerolote', '=', 'liclicitemlote.l04_numerolote');
            })
            ->leftJoin('licitacao.julgfornelic', function($join) {
                $join->on('julgfornelic.l38_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
                    ->on('julgfornelic.l38_liclicita', '=', 'liclicita.l20_codigo');
            })
            ->leftJoin('licitacao.licproposta', function($join) {
                $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                    ->on('licitacao.licproposta.l224_propitem', '=', 'licitacao.liclicitem.l21_codpcprocitem');
            })
            ->join('protocolo.cgm', 'cgm.z01_numcgm', '=', 'pcorcamforne.pc21_numcgm')
            ->where('liclicita.l20_codigo', $codigoLicitacao)
            ->where('liclicitemlote.l04_numerolote', $numeroLoteCodigo)
            ->where(function($query) {
                $query->whereNotIn('julgfornelic.l38_julgfornelicstatus', [2, 3])
                    ->orWhereNull('julgfornelic.l38_julgfornelicstatus');
            })
            ->groupBy([
                'julgforne.l34_codigo',
                'julgforne.l34_julgfornestatus',
                'julgfornelic.l38_julgfornelicstatus',
                'liclicitemlote.l04_numerolote',
                'pcorcamforne.pc21_orcamforne',
                'cgm.z01_cgccpf',
                'cgm.z01_nome'
            ]);

            
        if (!empty($valorDeReferencia)) {
            $query->havingRaw("
                SUM(licproposta.l224_valor) BETWEEN
                (
                    (CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL)
                    / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL))
                    * (1 - (CAST(? AS DECIMAL) / 100))
                )
                AND
                (
                    (CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL)
                    / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL))
                    * (1 + (CAST(? AS DECIMAL) / 100))
                )
            ", [$valorDeReferencia, $valorDeReferencia]);
        }

        $query->orderByRaw("
                CASE 
                    WHEN MIN(licproposta.l224_sequencial) IS NULL THEN 0
                    ELSE 1
                END
            ")
            ->orderByRaw("
                CASE
                    WHEN MIN(licproposta.l224_sequencial) IS NULL THEN cgm.z01_nome
                    ELSE NULL
                END ASC
            ")
            ->orderByRaw('SUM(licproposta.l224_valor) DESC');

            return $query->get();
    }

    public function getProposalSupplier($codigoLicitacao, $codigoLicitacaoItem, $codigoOrcamforne)
    {
        $query = Liclicitem::select(
            'pcorcamitem.pc22_orcamitem',
            'pcorcamforne.pc21_orcamforne',
            'licproposta.l224_sequencial',
            'licproposta.l224_vlrun'
        )

        // pcorcamitem (Licitação)
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')

        // liclicita
        ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')

        // pcorcamforne (Compras)
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')

        // pcprocitem (Compras)
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')

        // licproposta
        ->join('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
        })

        ->where('liclicita.l20_codigo', '=', $codigoLicitacao)
        ->where('liclicitem.l21_ordem', '=', $codigoLicitacaoItem)
        ->where('pcorcamforne.pc21_orcamforne', '=', $codigoOrcamforne);

        $query->orderByDesc('licitacao.licproposta.l224_sequencial');

        return $query->first();
    }

    /**
     * Obtém a lista de fornecedores e propostas para um item de licitação.
     *
     * Esta função realiza uma consulta para obter a lista de fornecedores e suas propostas para 
     * um item de licitação específico, incluindo o valor da proposta.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $codigoLicitacaoItem Código do item da licitação.
     *
     * @return array Lista de fornecedores e suas propostas ordenadas pelo valor da proposta.
     */
    public function getProposalListOfSuppliersAvailableForBidding($codigoLicitacao, $codigoLicitacaoItem)
    {
        return Liclicitem::select(
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'pcorcamitem.pc22_orcamitem',
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_cgccpf',
            'cgm.z01_nome',
            'licproposta.l224_sequencial',
            'licproposta.l224_vlrun'
        )
        ->join('compras.pcprocitem', 'licitacao.liclicitem.l21_codpcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
        ->leftJoin('licitacao.julgforne', 'licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
        ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
        ->join('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
        })
        ->where('liclicita.l20_codigo', '=', $codigoLicitacao)
        ->where('liclicitem.l21_ordem', '=', $codigoLicitacaoItem)
        ->where(function($query) {
            $query->whereNull('julgforne.l34_julgfornestatus')
                  ->orWhere('julgforne.l34_julgfornestatus', '=', 1);
        })
        ->orderByDesc('licitacao.licproposta.l224_sequencial')
        ->get();
    }

    /**
     * Obtém o código do item do orçamento relacionado a um item de licitação específico.
     *
     * Esta função realiza uma consulta para recuperar o código do item de orçamento para um item de licitação.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $codigoLicitacaoItem Código do item de licitação.
     *
     * @return mixed O código do item de orçamento se encontrado, ou `null` se não houver correspondência.
     */
    public function getOrcamItemCode($codigoLicitacao, $codigoLicitacaoItem)
    {
        return Liclicitem::select('pc22_orcamitem', 'l30_julgitemstatus')
            ->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'liclicitem.l21_codpcprocitem')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
            ->join('compras.solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
            ->join('compras.pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
            ->join('compras.solicitemunid', 'solicitemunid.pc17_codigo', '=', 'solicitem.pc11_codigo')
            ->join('licitacao.liclicita', 'liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->leftJoin('licitacao.julgitem', 'julgitem.l30_orcamitem', '=', 'compras.pcorcamitem.pc22_orcamitem')
            ->where('liclicita.l20_codigo', $codigoLicitacao)
            ->where('liclicitem.l21_ordem', $codigoLicitacaoItem)
            ->first();
    }

    /**
     * Obtém os dados do item selecionado de uma licitação.
     *
     * Esta função consulta informações detalhadas sobre um item selecionado para uma licitação específica, 
     * incluindo descrição do material e unidade de medida.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $codigoLicitacaoItem Código do item de licitação.
     *
     * @return array|null Dados do item selecionado ou `null` caso não encontrado.
     */
    public function getDataItemSelected($codigoLicitacao, $codigoLicitacaoItem)
    {
        return Liclicitem::select('pc22_orcamitem', 'l21_ordem', 'pc01_descrmater', 'pc01_complmater', 'pc01_codmater', 'm61_descr')
            ->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')

            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')

            ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
            ->join('compras.solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
            ->join('compras.pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
            ->join('compras.solicitemunid', 'solicitemunid.pc17_codigo', '=', 'solicitem.pc11_codigo')
            ->join('material.matunid', 'matunid.m61_codmatunid', '=', 'solicitemunid.pc17_unid')

            ->where('liclicitem.l21_codliclicita', $codigoLicitacao)
            ->where('liclicitem.l21_ordem', $codigoLicitacaoItem)
            ->first();
    }

    /**
     * Obtém a proposta mais baixa para um item de licitação.
     *
     * Esta função realiza uma consulta para encontrar a proposta com o menor valor para um item de licitação específico.
     *
     * @param int $codigoLicitacao Código da licitação.
     * @param int $codigoLicitacaoItem Código do item da licitação.
     *
     * @return Liclicitem|null Retorna a proposta mais baixa ou `null` se não encontrada.
     */
    public function getTheLowestBid($codigoLicitacao, $codigoLicitacaoItem, $valorDeReferencia)
    {
        $query = Liclicitem::select(
                'compras.pcorcamforne.pc21_orcamforne',
                'compras.pcprocitem.pc81_codprocitem',
                'licitacao.liclicitem.l21_ordem',
                'licitacao.licproposta.l224_vlrun'
            )
            ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('licitacao.pcorcamitemlic', 'licitacao.liclicitem.l21_codigo', '=', 'licitacao.pcorcamitemlic.pc26_liclicitem')
            ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
            ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
            ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
            ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
            ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
            ->join('compras.pcorcamitem as orcitemcompras', 'orcitemcompras.pc22_orcamitem', '=', 'compras.pcorcamitemproc.pc31_orcamitem')
            ->join('licitacao.licproposta', function($join) {
                $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                    ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
            })
            ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'orcitemcompras.pc22_orcamitem')
            ->where('licitacao.liclicita.l20_codigo', $codigoLicitacao)
            ->where('licitacao.liclicitem.l21_ordem', $codigoLicitacaoItem)
            ->orderBy('licitacao.licproposta.l224_vlrun', 'asc');

        if (!empty($valorDeReferencia)) {
            $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
            ]);
        }

        return $query->first();
    }

    public function getTheLowestBidLot($codigoLicitacao, $numeroLote, $valorDeReferencia)
    {
        $query = Liclicitem::select(
            'compras.pcorcamforne.pc21_orcamforne',
            DB::raw('SUM(licproposta.l224_valor) as l224_vlrun')
        )
        ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
        ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
        ->join('compras.pcorcamitem as orcitemcompras', 'orcitemcompras.pc22_orcamitem', '=', 'compras.pcorcamitemproc.pc31_orcamitem')
        ->join('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
        })
        ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'orcitemcompras.pc22_orcamitem')
        ->where('liclicita.l20_codigo', '=', $codigoLicitacao)
        ->where('liclicitemlote.l04_numerolote', '=', $numeroLote)
        ->groupBy([
            'compras.pcorcamforne.pc21_orcamforne'
        ])
        ->orderBy('l224_vlrun', 'asc');

        if (!empty($valorDeReferencia)) {
            $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
            ]);
        }

        return $query->first();
    }

    public function getLowestBidDetailsForSupplier($liclicita, $liclicitem, $pcorcamforne, $pcorcamitem)
    {
        $subquery = DB::table('licitacao.julglances')
            ->join('licitacao.julgforne', 'licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo')
            ->where('licitacao.julgforne.l34_orcamforne', $pcorcamforne)
            ->where('licitacao.julgforne.l34_orcamitem', $pcorcamitem)
            ->whereNotNull('licitacao.julglances.l32_lance')
            ->min('licitacao.julglances.l32_lance');

        $query = Liclicitem::select(
                'pcorcamitem.pc22_orcamitem',
                'pcorcamforne.pc21_orcamforne',
                'julglances.l32_lance',
                'compras.solicitem.pc11_quant',
                'julgforne.l34_julgfornestatus'
            )
            ->join('compras.pcprocitem', 'licitacao.liclicitem.l21_codpcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
            ->join('compras.solicitem', 'compras.solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
            ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
            ->join('licitacao.julgforne', 'licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
            ->join('licitacao.julgitem', 'licitacao.julgitem.l30_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
            ->join('licitacao.julglances', function ($join) {
                $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                    ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
            })
            ->leftJoin('licitacao.licproposta', function ($join) {
                $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                    ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
            })
            ->where('licitacao.liclicita.l20_codigo', $liclicita)
            ->where('licitacao.liclicitem.l21_ordem', $liclicitem)
            ->where('compras.pcorcamforne.pc21_orcamforne', $pcorcamforne);

            if (!is_null($subquery)) {
                $query->where('julglances.l32_lance', $subquery);
            }

            $query->orderBy('licitacao.julglances.l32_lance', 'asc');
            return $query->first();
    }

    public function getLowestBidDetailsForSupplierLot($liclicita, $pcorcamforne, $numeroLote)
    {
        $subquery = DB::table('licitacao.julglances')
            ->join('licitacao.julgforne', 'licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo')
            ->where('licitacao.julgforne.l34_orcamforne', $pcorcamforne)
            ->where('licitacao.julgforne.l34_numerolote', $numeroLote)
            ->whereNotNull('licitacao.julglances.l32_lance')
            ->min('licitacao.julglances.l32_lance');

        $query = Liclicitem::select(
                'pcorcamitem.pc22_orcamitem',
                'pcorcamforne.pc21_orcamforne',
                'julglances.l32_lance',
                'compras.solicitem.pc11_quant',
                'julgforne.l34_julgfornestatus'
            )
            ->join('compras.pcprocitem', 'licitacao.liclicitem.l21_codpcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
            ->join('compras.solicitem', 'compras.solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
            ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
            ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('licitacao.julgforne', 'licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
            ->join('licitacao.julgitem', 'licitacao.julgitem.l30_numerolote', '=', 'licitacao.liclicitemlote.l04_numerolote')
            ->join('licitacao.julglances', function ($join) {
                $join->on('licitacao.julglances.l32_julgitem', '=', 'licitacao.julgitem.l30_codigo')
                    ->on('licitacao.julglances.l32_julgforne', '=', 'licitacao.julgforne.l34_codigo');
            })
            ->join('licitacao.licproposta', function ($join) {
                $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                    ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
            })
            ->where('licitacao.liclicita.l20_codigo', $liclicita)
            ->where('licitacao.liclicitemlote.l04_numerolote', '=', $numeroLote)
            ->where('compras.pcorcamforne.pc21_orcamforne', $pcorcamforne);

            if (!is_null($subquery)) {
                $query->where('julglances.l32_lance', $subquery);
            }

            $query->orderBy('licitacao.julglances.l32_lance', 'asc');
            return $query->get();
    }

    public function getSuppliersWithAMicroEnterprise($liclicita, $liclicitem, $valorDeReferencia=null)
    {
        $query = Liclicitem::select(
                'pcorcamitem.pc22_orcamitem',
                'compras.pcorcamforne.pc21_orcamforne',
                'cgm.z01_nome',
                'pcorcamfornelic.pc31_liclicitatipoempresa'
            )
            ->join('compras.pcprocitem', 'licitacao.liclicitem.l21_codpcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
            ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
            ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
            ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')
            ->join('licitacao.pcorcamfornelic', 'licitacao.pcorcamfornelic.pc31_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
            ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
            ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')  
            ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'pcorcamitemproc.pc31_orcamitem') 

            ->join('licitacao.licproposta', function($join) {
                $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                    ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
            })

            ->where('licitacao.liclicita.l20_codigo', $liclicita)
            ->where('licitacao.liclicitem.l21_ordem', $liclicitem)
            ->where('licitacao.pcorcamfornelic.pc31_liclicitatipoempresa', 2);

            if (!empty($valorDeReferencia)) {
                $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                    DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                    DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
                ]);
            }

            return $query->get();
    }

    public function getSuppliersWithAMicroEnterpriseLot($liclicita, $numeroLote, $valorDeReferencia=null)
    {

        $query = Liclicitem::select(
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_nome',
            'liclicitemlote.l04_numerolote',
            'pcorcamfornelic.pc31_liclicitatipoempresa'
        )
        ->join('licitacao.liclicita', 'licitacao.liclicita.l20_codigo', '=', 'licitacao.liclicitem.l21_codliclicita')
        ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')

        ->join('compras.pcorcamitemproc', 'compras.pcorcamitemproc.pc31_pcprocitem', '=', 'compras.pcprocitem.pc81_codprocitem')
        ->join('compras.pcorcamitem as orcitemcompras', 'orcitemcompras.pc22_orcamitem', '=', 'compras.pcorcamitemproc.pc31_orcamitem')

        ->join('sicom.itemprecoreferencia', 'sicom.itemprecoreferencia.si02_itemproccompra', '=', 'orcitemcompras.pc22_orcamitem')

        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('compras.pcorcam', 'compras.pcorcam.pc20_codorc', '=', 'compras.pcorcamitem.pc22_codorc')
        ->join('compras.pcorcamforne', 'compras.pcorcamforne.pc21_codorc', '=', 'compras.pcorcam.pc20_codorc')

        ->join('licitacao.pcorcamfornelic', 'licitacao.pcorcamfornelic.pc31_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
        ->join('protocolo.cgm', 'protocolo.cgm.z01_numcgm', '=', 'compras.pcorcamforne.pc21_numcgm')
        
        ->leftJoin('licitacao.julgforne', function($join) {
            $join->on('licitacao.julgforne.l34_orcamforne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.julgforne.l34_numerolote', '=', 'liclicitemlote.l04_numerolote');
        })

        ->join('licitacao.licproposta', function($join) {
            $join->on('licitacao.licproposta.l224_forne', '=', 'compras.pcorcamforne.pc21_orcamforne')
                ->on('licitacao.licproposta.l224_propitem', '=', 'compras.pcprocitem.pc81_codprocitem');
        })

        ->where('liclicita.l20_codigo', '=', $liclicita)
        ->where('liclicitemlote.l04_numerolote', '=', $numeroLote)
        ->where('licitacao.pcorcamfornelic.pc31_liclicitatipoempresa', 2)

        ->groupBy([
            'pcorcamforne.pc21_orcamforne',
            'cgm.z01_nome',
            'liclicitemlote.l04_numerolote',
            'pcorcamfornelic.pc31_liclicitatipoempresa'
        ]);

        if (!empty($valorDeReferencia)) {
            $query->whereBetween('licitacao.licproposta.l224_vlrun', [
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 - (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))'),
                DB::raw('(CAST(sicom.itemprecoreferencia.si02_vltotalprecoreferencia AS DECIMAL) / CAST(sicom.itemprecoreferencia.si02_qtditem AS DECIMAL)) * (1 + (CAST(' . $valorDeReferencia . ' AS DECIMAL) / CAST(100 AS DECIMAL)))')
            ]);
        }

        return $query->get();
    }

    public function getItensBidding($liclicita)
    {
        return Liclicitem::select(
            'licitacao.liclicitem.l21_ordem',
            'compras.pcmater.pc01_codmater',
            'compras.pcmater.pc01_descrmater',
            'licitacao.julgitemstatus.l31_codigo',
            'licitacao.julgitemstatus.l31_label',
            'compras.pcorcamitem.pc22_orcamitem',
            'compras.pcmater.pc01_complmater'
        )
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('compras.solicitem', 'compras.solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem')
        ->join('compras.solicitempcmater', 'compras.solicitempcmater.pc16_solicitem', '=', 'compras.solicitem.pc11_codigo')
        ->join('compras.pcmater', 'compras.pcmater.pc01_codmater', '=', 'compras.solicitempcmater.pc16_codmater')
        ->join('licitacao.pcorcamitemlic', 'licitacao.pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
        ->leftJoin('licitacao.julgitem', 'licitacao.julgitem.l30_orcamitem', '=', 'compras.pcorcamitem.pc22_orcamitem')
        ->leftJoin('licitacao.julgitemstatus', 'licitacao.julgitemstatus.l31_codigo', '=', 'licitacao.julgitem.l30_julgitemstatus')
        ->where('licitacao.liclicitem.l21_codliclicita', $liclicita)
        ->get();
    }

    public function getLotsBidding($liclicita)
    {
        return Liclicitem::select(
            'licitacao.liclicitemlote.l04_numerolote', 
            'licitacao.liclicitemlote.l04_descricao', 
            'licitacao.julgitemstatus.l31_codigo',
            'licitacao.julgitemstatus.l31_label'
        )
        ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('compras.solicitem', 'compras.solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem')
        ->join('compras.solicitempcmater', 'compras.solicitempcmater.pc16_solicitem', '=', 'compras.solicitem.pc11_codigo')
        ->join('compras.pcmater', 'compras.pcmater.pc01_codmater', '=', 'compras.solicitempcmater.pc16_codmater')
        ->join('licitacao.pcorcamitemlic', 'licitacao.pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->leftJoin('licitacao.julgitem', 'licitacao.julgitem.l30_numerolote', '=', 'licitacao.liclicitemlote.l04_numerolote')
        ->leftJoin('licitacao.julgitemstatus', 'licitacao.julgitemstatus.l31_codigo', '=', 'licitacao.julgitem.l30_julgitemstatus')
        ->where('licitacao.liclicitem.l21_codliclicita', $liclicita)
        ->groupBy('licitacao.liclicitemlote.l04_numerolote', 'licitacao.liclicitemlote.l04_descricao', 'licitacao.julgitemstatus.l31_codigo', 'licitacao.julgitemstatus.l31_label')
        ->get();
    }

    public function getItemsFromLot($lotNumber)
    {
        return Liclicitem::select(
            'licitacao.liclicitem.l21_ordem', 
            'compras.pcorcamitem.pc22_orcamitem'
        )
        ->distinct()
        ->join('licitacao.pcorcamitemlic', 'licitacao.pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->where('licitacao.liclicitemlote.l04_numerolote', '=', $lotNumber)
        ->orderBy('licitacao.liclicitem.l21_ordem', 'asc')
        ->get();
    }

    public function getPcorcamitemThroughLiclicitemAndLiclicta($codigoLicitacao, $codigoLicitacaoItem)
    {
        return Liclicitem::from('licitacao.liclicitem as liclicitem')
            ->select('pcorcamitem.pc22_orcamitem')
            ->join('licitacao.pcorcamitemlic as pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
            ->join('compras.pcorcamitem as pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
            ->join('licitacao.liclicita as liclicita', 'liclicita.l20_codigo', '=', 'liclicitem.l21_codliclicita')
            ->where('liclicita.l20_codigo', $codigoLicitacao)
            ->where('liclicitem.l21_ordem', $codigoLicitacaoItem)
            ->first();
    }

    public function getPcorcamitemThroughLiclicitemloteAndLiclicta($codigoLicitacao, $numeroLoteCodigo)
    {
        return Liclicitem::select(
            'pcorcamitem.pc22_orcamitem'
        )
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->where('licitacao.liclicitem.l21_codliclicita', '=', $codigoLicitacao)
        ->where('liclicitemlote.l04_numerolote', '=', $numeroLoteCodigo)
        ->first();
    }

    public function getReportMapDataWinnersMap($licicitaCodigo) {
        return Liclicitem::select([
            'liclicitem.l21_ordem as seqitem',
            DB::raw("CONCAT(pcmater.pc01_codmater, ' - ', pcmater.pc01_descrmater, '. ', pcmater.pc01_complmater) as descricao"),
            'matunid.m61_descr as unidade',
            'pcorcamval.pc23_obs as marca',
            'pcorcamval.pc23_quant as qtde',
            'pcorcamval.pc23_vlrun as vlrunit',
            'pcorcamval.pc23_valor as vlrtotal',
            'itemprecoreferencia.si02_vltotalprecoreferencia as vltotalprecoreferencia',
            DB::raw('ROUND(((itemprecoreferencia.si02_vltotalprecoreferencia - pcorcamval.pc23_valor) / itemprecoreferencia.si02_vltotalprecoreferencia) * 100, 2) as porcento'),
            DB::raw("
                CASE 
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 1 THEN CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', cgm.z01_nome, ' - NORMAL')
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 2 THEN CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', cgm.z01_nome, ' - ME')
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 3 THEN CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', cgm.z01_nome, ' - EPP')
                END as fornecedor
            "),
            'liclicitemlote.l04_descricao',
            'cgm.z01_numcgm'
        ])
        ->join('pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'liclicitem.l21_codpcprocitem')
        ->join('pcorcamitemproc', 'pcorcamitemproc.pc31_pcprocitem', '=', 'pcprocitem.pc81_codprocitem')
        ->join('pcorcamitem as estimado', 'estimado.pc22_orcamitem', '=', 'pcorcamitemproc.pc31_orcamitem')
        ->join('itemprecoreferencia', 'itemprecoreferencia.si02_itemproccompra', '=', 'estimado.pc22_orcamitem')
        ->join('solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
        ->join('solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
        ->join('pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('pcorcamval', 'pcorcamval.pc23_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
        ->join('pcorcamforne', 'pcorcamforne.pc21_orcamforne', '=', 'pcorcamval.pc23_orcamforne')
        ->leftJoin('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
        ->join('pcorcamjulg', function($join) {
            $join->on('pcorcamjulg.pc24_orcamitem', '=', 'pcorcamval.pc23_orcamitem')
                ->on('pcorcamjulg.pc24_orcamforne', '=', 'pcorcamval.pc23_orcamforne');
        })
        ->join('situacaoitemcompra', 'situacaoitemcompra.l218_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
        ->join('matunid', 'matunid.m61_codmatunid', '=', 'pcmater.pc01_unid')
        ->join('pcorcamfornelic', 'pcorcamfornelic.pc31_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->join('cgm', 'cgm.z01_numcgm', '=', 'pcorcamforne.pc21_numcgm')
        ->where('liclicitem.l21_codliclicita', $licicitaCodigo)
        ->where('pcorcamjulg.pc24_pontuacao', 1)
        ->get();
    }

    public function getReportMapDataBidMap($licicitaCodigo)
    {
        return Liclicitem::select([
            'liclicitem.l21_ordem as seqitem',
            DB::raw("
                CASE 
                    WHEN liclicita.l20_tipojulg = 1 THEN 
                        CONCAT(liclicitem.l21_ordem, ' - ', pcmater.pc01_descrmater, '. ', pcmater.pc01_complmater)
                    WHEN liclicita.l20_tipojulg = 3 THEN 
                        CONCAT(liclicitemlote.l04_numerolote, ' - ', liclicitemlote.l04_descricao)
                END as itemoulote
            "),
            DB::raw("
                CASE 
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 1 THEN 
                        CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', TRIM(cgm.z01_nome), ' - NORMAL')
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 2 THEN 
                        CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', TRIM(cgm.z01_nome), ' - ME')
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 3 THEN 
                        CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', TRIM(cgm.z01_nome), ' - EPP')
                END as fornecedor
            "),
            'liclicitemlote.l04_descricao',
            'julgitem.l30_codigo',
            'julgitemstatus.l31_label',
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'julgfornestatus.l35_label',
            'julgfornelic.l38_codigo',
            'julgfornelic.l38_julgfornelicstatus',
            'julgfornelicstatus.l37_label',
            'julglances.l32_codigo',
            'julglances.l32_lance',
            'cgm.z01_numcgm'
        ])
        // Join para licitação
        ->join('liclicita', 'liclicita.l20_codigo', '=', 'liclicitem.l21_codliclicita')
        
        // Joins essenciais para buscar dados do item
        ->join('pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'liclicitem.l21_codpcprocitem')
        ->join('solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
        ->join('solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
        ->join('pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
        
        // Joins para dados do orçamento e fornecedor
        ->join('pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('pcorcam', 'pcorcam.pc20_codorc', '=', 'pcorcamitem.pc22_codorc')
        ->join('pcorcamforne', 'pcorcamforne.pc21_codorc', '=', 'pcorcam.pc20_codorc')
        ->join('pcorcamfornelic', 'pcorcamfornelic.pc31_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->join('cgm', 'cgm.z01_numcgm', '=', 'pcorcamforne.pc21_numcgm')
        
        // Joins para dados do lote e julgamento
        ->leftJoin('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('julgitem', 'julgitem.l30_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
        ->join('julgitemstatus', 'julgitemstatus.l31_codigo', '=', 'julgitem.l30_julgitemstatus')
        ->join('julgforne', 'julgforne.l34_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->join('julgfornestatus', 'julgfornestatus.l35_codigo', '=', 'julgforne.l34_julgfornestatus')
        ->join('julglances', function($join) {
            $join->on('julglances.l32_julgitem', '=', 'julgitem.l30_codigo')
                ->on('julglances.l32_julgforne', '=', 'julgforne.l34_codigo');
        })
        
        // Joins opcionais
        ->leftJoin('julgfornelic', 'julgfornelic.l38_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->leftJoin('julgfornelicstatus', 'julgfornelicstatus.l37_codigo', '=', 'julgfornelic.l38_julgfornelicstatus')
        
        // Condições WHERE
        ->where('liclicitem.l21_codliclicita', $licicitaCodigo)
        ->where(function($query) {
            $query->where('julgfornelic.l38_julgfornelicstatus', 1)
                ->orWhereNull('julgfornelic.l38_julgfornelicstatus');
        })
        ->whereNotIn('julgforne.l34_julgfornestatus', [3, 4])
        ->whereIn('julgitem.l30_julgitemstatus', [2])
        
        // Ordenação
        ->orderBy('liclicitem.l21_ordem')
        ->get();
    }

    public function getMapDataFromTheLotBiddingReport($licicitaCodigo)
    {
        return Liclicitem::select([
            'julgitem.l30_codigo as seqitem',
            DB::raw("
                CASE 
                    WHEN liclicita.l20_tipojulg = 1 THEN 
                        CONCAT(liclicitem.l21_ordem, ' - ', pcmater.pc01_descrmater, '. ', pcmater.pc01_complmater)
                    WHEN liclicita.l20_tipojulg = 3 THEN 
                        CONCAT(liclicitemlote.l04_numerolote, ' - ', liclicitemlote.l04_descricao)
                END as itemoulote
            "),
            DB::raw("
                CASE 
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 1 THEN 
                        CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', TRIM(cgm.z01_nome), ' - NORMAL')
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 2 THEN 
                        CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', TRIM(cgm.z01_nome), ' - ME')
                    WHEN pcorcamfornelic.pc31_liclicitatipoempresa = 3 THEN 
                        CONCAT('CNPJ/CPF: ', TRIM(cgm.z01_cgccpf), ' - ', TRIM(cgm.z01_nome), ' - EPP')
                END as fornecedor
            "),
            'liclicitemlote.l04_descricao',
            'julgitem.l30_codigo',
            'julgitemstatus.l31_label',
            'julgforne.l34_codigo',
            'julgforne.l34_julgfornestatus',
            'julgfornestatus.l35_label',
            'julgfornelic.l38_codigo',
            'julgfornelic.l38_julgfornelicstatus',
            'julgfornelicstatus.l37_label',
            'julglances.l32_codigo',
            'julglances.l32_lance',
            'cgm.z01_numcgm'
        ])
        // Join para licitação
        ->join('liclicita', 'liclicita.l20_codigo', '=', 'liclicitem.l21_codliclicita')
        
        // Joins essenciais para buscar dados do item
        ->join('pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'liclicitem.l21_codpcprocitem')
        ->join('solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
        ->join('solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
        ->join('pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
        
        // Joins para dados do orçamento e fornecedor
        ->join('pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('pcorcam', 'pcorcam.pc20_codorc', '=', 'pcorcamitem.pc22_codorc')
        ->join('pcorcamforne', 'pcorcamforne.pc21_codorc', '=', 'pcorcam.pc20_codorc')
        ->join('pcorcamfornelic', 'pcorcamfornelic.pc31_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->join('cgm', 'cgm.z01_numcgm', '=', 'pcorcamforne.pc21_numcgm')
        
        // Joins para dados do lote e julgamento
        ->leftJoin('licitacao.liclicitemlote', 'liclicitemlote.l04_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('julgitem', 'julgitem.l30_numerolote', '=', 'liclicitemlote.l04_numerolote')
        ->join('julgitemstatus', 'julgitemstatus.l31_codigo', '=', 'julgitem.l30_julgitemstatus')
        ->join('julgforne', 'julgforne.l34_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->join('julgfornestatus', 'julgfornestatus.l35_codigo', '=', 'julgforne.l34_julgfornestatus')
        ->join('julglances', function($join) {
            $join->on('julglances.l32_julgitem', '=', 'julgitem.l30_codigo')
                ->on('julglances.l32_julgforne', '=', 'julgforne.l34_codigo');
        })
        
        // Joins opcionais
        ->leftJoin('julgfornelic', 'julgfornelic.l38_orcamforne', '=', 'pcorcamforne.pc21_orcamforne')
        ->leftJoin('julgfornelicstatus', 'julgfornelicstatus.l37_codigo', '=', 'julgfornelic.l38_julgfornelicstatus')
        
        // Condições WHERE
        ->where('liclicitem.l21_codliclicita', $licicitaCodigo)
        ->where(function($query) {
            $query->where('julgfornelic.l38_julgfornelicstatus', 1)
                ->orWhereNull('julgfornelic.l38_julgfornelicstatus');
        })
        ->whereNotIn('julgforne.l34_julgfornestatus', [3, 4])
        ->whereIn('julgitem.l30_julgitemstatus', [2])
        ->distinct()

        // Ordenação
        ->orderBy('julgitem.l30_codigo')
        ->get();
    }

    public function getDetailsBidding($licicitaCodigo)
    {
        return Liclicitem::select([
            DB::raw("CONCAT(liclicita.l20_nroedital, ' / ', liclicita.l20_exercicioedital) as edital"),
            'liclicita.l20_numero as numero',
            'liclicita.l20_objeto as objeto',
            DB::raw("CONCAT(liclicita.l20_edital, ' / ', liclicita.l20_anousu) as processo"),
            'cflicita.l03_descr as modalidade'
        ])
        ->join('liclicita', 'liclicita.l20_codigo', '=', 'liclicitem.l21_codliclicita')
        ->join('cflicita', 'cflicita.l03_codigo', '=', 'liclicita.l20_codtipocom')
        ->where('liclicitem.l21_codliclicita', $licicitaCodigo)
        ->groupBy([
            'liclicita.l20_nroedital',
            'liclicita.l20_exercicioedital',
            'liclicita.l20_numero',
            'liclicita.l20_objeto',
            'liclicita.l20_edital',
            'liclicita.l20_anousu',
            'cflicita.l03_descr'
        ])
        ->first();
    }

    public function getReportLiclicitateFrustratedItems($licicitaCodigo)
    {
        $subJulgitemHist = DB::table('licitacao.julgitemhist')
            ->select('l33_julgitem', 'l33_motivo')
            ->whereRaw('l33_codigo = (
                SELECT MAX(l33_codigo)
                FROM licitacao.julgitemhist jh2
                WHERE jh2.l33_julgitem = licitacao.julgitemhist.l33_julgitem
            )');

        return Liclicitem::select([
            'liclicitem.l21_ordem',
            DB::raw("CONCAT(pcmater.pc01_codmater, ' - ', pcmater.pc01_descrmater, '. ', pcmater.pc01_complmater) as descricao"),
            'julgitemstatus.l31_label',
            'pcorcamitem.pc22_orcamitem',
            'julgitem.l30_julgitemstatus',
            'julgitemhist.l33_motivo'
        ])
        ->join('compras.pcprocitem', 'pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
        ->join('compras.solicitem', 'solicitem.pc11_codigo', '=', 'pcprocitem.pc81_solicitem')
        ->join('compras.solicitempcmater', 'solicitempcmater.pc16_solicitem', '=', 'solicitem.pc11_codigo')
        ->join('compras.pcmater', 'pcmater.pc01_codmater', '=', 'solicitempcmater.pc16_codmater')
        ->join('licitacao.pcorcamitemlic', 'pcorcamitemlic.pc26_liclicitem', '=', 'liclicitem.l21_codigo')
        ->join('compras.pcorcamitem', 'pcorcamitem.pc22_orcamitem', '=', 'pcorcamitemlic.pc26_orcamitem')
        ->join('licitacao.julgitem', 'julgitem.l30_orcamitem', '=', 'pcorcamitem.pc22_orcamitem')
        ->join('licitacao.julgitemstatus', 'julgitemstatus.l31_codigo', '=', 'julgitem.l30_julgitemstatus')
        ->joinSub($subJulgitemHist, 'julgitemhist', function ($join) {
            $join->on('julgitemhist.l33_julgitem', '=', 'julgitem.l30_codigo');
        })
        ->groupBy([
            'liclicitem.l21_ordem',
            'pcmater.pc01_codmater',
            'pcmater.pc01_descrmater',
            'julgitemstatus.l31_label',
            'pcorcamitem.pc22_orcamitem',
            'julgitem.l30_julgitemstatus',
            'julgitemhist.l33_motivo',
            'pcmater.pc01_complmater'
        ])
        ->where('liclicitem.l21_codliclicita', $licicitaCodigo)
        ->whereNotIn('julgitem.l30_julgitemstatus', [1, 2, 7])
        ->get();
    }

    public function getReportLiclicitaLotesFrustado($licicitaCodigo)
    {
        $subJulgitemHist = DB::table('licitacao.julgitemhist')
            ->select('l33_julgitem', 'l33_motivo')
            ->whereRaw('l33_codigo = (
                SELECT MAX(l33_codigo)
                FROM licitacao.julgitemhist jh2
                WHERE jh2.l33_julgitem = licitacao.julgitemhist.l33_julgitem
            )');

        return Liclicitem::select([
                'liclicitemlote.l04_numerolote',
                'liclicitemlote.l04_descricao',
                'julgitem.l30_julgitemstatus',
                'julgitemhist.l33_motivo',
                'julgitemstatus.l31_label'
            ])
            ->join('compras.pcprocitem', 'compras.pcprocitem.pc81_codprocitem', '=', 'licitacao.liclicitem.l21_codpcprocitem')
            ->join('compras.solicitem', 'compras.solicitem.pc11_codigo', '=', 'compras.pcprocitem.pc81_solicitem')
            ->join('compras.solicitempcmater', 'compras.solicitempcmater.pc16_solicitem', '=', 'compras.solicitem.pc11_codigo')
            ->join('compras.pcmater', 'compras.pcmater.pc01_codmater', '=', 'compras.solicitempcmater.pc16_codmater')
            ->join('licitacao.pcorcamitemlic', 'licitacao.pcorcamitemlic.pc26_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('compras.pcorcamitem', 'compras.pcorcamitem.pc22_orcamitem', '=', 'licitacao.pcorcamitemlic.pc26_orcamitem')
            ->leftJoin('licitacao.liclicitemlote', 'licitacao.liclicitemlote.l04_liclicitem', '=', 'licitacao.liclicitem.l21_codigo')
            ->join('licitacao.julgitem', 'licitacao.julgitem.l30_numerolote', '=', 'licitacao.liclicitemlote.l04_numerolote')
            ->join('licitacao.julgitemstatus', 'licitacao.julgitemstatus.l31_codigo', '=', 'licitacao.julgitem.l30_julgitemstatus')
            ->joinSub($subJulgitemHist, 'julgitemhist', function ($join) {
                $join->on('julgitemhist.l33_julgitem', '=', 'julgitem.l30_codigo');
            })
            ->groupBy([
                'liclicitemlote.l04_numerolote', 
                'liclicitemlote.l04_descricao', 
                'julgitem.l30_julgitemstatus', 
                'julgitemhist.l33_motivo',
                'julgitemstatus.l31_label'
            ])
            ->where('liclicitem.l21_codliclicita', $licicitaCodigo)
            ->whereNotIn('julgitem.l30_julgitemstatus', [1, 2, 7])
            ->get();
    }
}
