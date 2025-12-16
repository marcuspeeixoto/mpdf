<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class OperacaodecreditoDTO
{
    private const PREFIXO_TABELA = 'op01_';

    private ?string $op01_numerocontratoopc;
    private ?string $op01_dataassinaturacop;
    private ?string $op01_numeroleiautorizacao;
    private ?string $op01_dataleiautorizacao;
    private ?float $op01_valorautorizadoporlei;
    private ?int $op01_credor;
    private ?int $op01_tipocredor;
    private ?int $op01_tipolancamento;
    private ?int $op01_detalhamentodivida;
    private ?int $op01_subtipolancamento;
    private ?string $op01_objetocontrato;
    private ?string $op01_descricaodividaconsolidada;
    private ?string $op01_descricaocontapcasp;
    private ?string $op01_moedacontratacao;
    private ?string $op01_taxajurosdemaisencargos;
    private ?float $op01_valorcontratacao;
    private ?string $op01_dataquitacao;
    private ?int $op01_instituicao;
    private ?string $op01_datadepublicacaodalei;
    private ?string $op01_datadecadastro;

    public function __construct(
        ?string $numerocontratoopc,
        ?string $dataassinaturacop,
        ?string $numeroleiautorizacao,
        ?string $dataleiautorizacao,
        ?float $valorautorizadoporlei,
        ?int $credor,
        ?int $tipocredor,
        ?int $tipolancamento,
        ?int $detalhamentodivida,
        ?int $subtipolancamento,
        ?string $objetocontrato,
        ?string $descricaodividaconsolidada,
        ?string $descricaocontapcasp,
        ?string $moedacontratacao,
        ?string $taxajurosdemaisencargos,
        ?float $valorcontratacao,
        ?string $dataquitacao,
        ?int $instituicao,
        ?string $datadepublicacaodalei,
        ?string $datadecadastro
    )
    {
        $this->op01_numerocontratoopc          = $numerocontratoopc;
        $this->op01_dataassinaturacop          = $dataassinaturacop;
        $this->op01_numeroleiautorizacao       = $numeroleiautorizacao;
        $this->op01_dataleiautorizacao         = $dataleiautorizacao;
        $this->op01_valorautorizadoporlei      = $valorautorizadoporlei;
        $this->op01_credor                     = $credor;
        $this->op01_tipocredor                 = $tipocredor;
        $this->op01_tipolancamento             = $tipolancamento;
        $this->op01_detalhamentodivida         = $detalhamentodivida;
        $this->op01_subtipolancamento          = $subtipolancamento;
        $this->op01_objetocontrato             = $objetocontrato;
        $this->op01_descricaodividaconsolidada = $descricaodividaconsolidada;
        $this->op01_descricaocontapcasp        = $descricaocontapcasp;
        $this->op01_moedacontratacao           = $moedacontratacao;
        $this->op01_taxajurosdemaisencargos    = $taxajurosdemaisencargos;
        $this->op01_valorcontratacao           = $valorcontratacao;
        $this->op01_dataquitacao               = $dataquitacao;
        $this->op01_instituicao                = $instituicao;
        $this->op01_datadepublicacaodalei      = $datadepublicacaodalei;
        $this->op01_datadecadastro             = $datadecadastro;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numerocontratoopc'],
            $dados['dataassinaturacop'],
            $dados['numeroleiautorizacao'],
            $dados['dataleiautorizacao'],
            $dados['valorautorizadoporlei'],
            $dados['credor'],
            $dados['tipocredor'],
            $dados['tipolancamento'],
            $dados['detalhamentodivida'],
            $dados['subtipolancamento'],
            $dados['objetocontrato'],
            $dados['descricaodividaconsolidada'],
            $dados['descricaocontapcasp'],
            $dados['moedacontratacao'],
            $dados['taxajurosdemaisencargos'],
            $dados['valorcontratacao'],
            $dados['dataquitacao'],
            $dados['instituicao'],
            $dados['datadepublicacaodalei'],
            $dados['datadecadastro'],
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn($valor) => $valor !== null);
    }

    public static function retorno(array $aRetorno): object
    {
        return (object) array_reduce(array_keys($aRetorno), function ($arrayRetorno, $chave) use ($aRetorno) {
            $sChaveRetorno = Str::replaceFirst(self::PREFIXO_TABELA, '', $chave);
            $arrayRetorno[$sChaveRetorno] = $aRetorno[$chave];
            return $arrayRetorno;
        },[]);
    }
}
?>