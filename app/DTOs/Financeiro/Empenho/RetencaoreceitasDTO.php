<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class RetencaoreceitasDTO
{
    private const PREFIXO_TABELA = 'e23_';

    private ?int $e23_retencaotiporec;
    private ?int $e23_retencaopagordem;
    private ?string $e23_dtcalculo;
    private ?float $e23_valor;
    private ?float $e23_deducao;
    private ?float $e23_valorbase;
    private ?float $e23_aliquota;
    private ?float $e23_valorretencao;
    private ?bool $e23_ativo;
    private ?bool $e23_recolhido;

    public function __construct(
        ?int $retencaotiporec,
        ?int $retencaopagordem,
        ?string $dtcalculo,
        ?float $valor,
        ?float $deducao,
        ?float $valorbase,
        ?float $aliquota,
        ?float $valorretencao,
        ?bool $ativo,
        ?bool $recolhido
    )
    {
        $this->e23_retencaotiporec = $retencaotiporec;
        $this->e23_retencaopagordem = $retencaopagordem;
        $this->e23_dtcalculo = $dtcalculo;
        $this->e23_valor = $valor;
        $this->e23_deducao = $deducao;
        $this->e23_valorbase = $valorbase;
        $this->e23_aliquota = $aliquota;
        $this->e23_valorretencao = $valorretencao;
        $this->e23_ativo = $ativo;
        $this->e23_recolhido = $recolhido;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['retencaotiporec'],
            $dados['retencaopagordem'],
            $dados['dtcalculo'],
            $dados['valor'],
            $dados['deducao'],
            $dados['valorbase'],
            $dados['aliquota'],
            $dados['valorretencao'],
            $dados['ativo'],
            $dados['recolhido'],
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