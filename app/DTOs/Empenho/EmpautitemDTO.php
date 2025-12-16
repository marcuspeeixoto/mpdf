<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpautitemDTO
{
    private const PREFIXO_TABELA = 'e55_';

    private ?int $e55_autori;
    private ?int $e55_item;
    private ?int $e55_sequen;
    private ?float $e55_quant;
    private ?float $e55_vltot;
    private ?string $e55_descr;
    private ?int $e55_codele;
    private ?float $e55_vlrun;
    private ?bool $e55_servicoquantidade;
    private ?int $e55_unid;
    private ?string $e55_marca;

    public function __construct(
        ?int $autori,
        ?int $item,
        ?int $sequen,
        ?float $quant,
        ?float $vltot,
        ?string $descr,
        ?int $codele,
        ?float $vlrun,
        ?bool $servicoquantidade,
        ?int $unid,
        ?string $marca
    )
    {
        $this->e55_autori = $autori;
        $this->e55_item   = $item;
        $this->e55_sequen = $sequen;
        $this->e55_quant  = $quant;
        $this->e55_vltot  = $vltot;
        $this->e55_descr  = $descr;
        $this->e55_codele = $codele;
        $this->e55_vlrun  = $vlrun;
        $this->e55_unid   = $unid;
        $this->e55_marca  = $marca;
        $this->e55_servicoquantidade = $servicoquantidade;
    }

    public static function fromArray(array $dados)
    {
        return new self (
            $dados['autori'],
            $dados['item'],
            $dados['sequen'],
            $dados['quant'],
            $dados['vltot'],
            $dados['descr'],
            $dados['codele'],
            $dados['vlrun'],
            $dados['servicoquantidade'],
            $dados['unid'],
            $dados['marca']
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn($valor) => $valor !== null);
    }

    public function getSequen() : ?int
    {
        return $this->e55_sequen;
    }

    public function setSequen(int $sequen) :void
    {
        $this->e55_sequen = $sequen;
    }

    public function getAutori() : ?int
    {
        return $this->e55_autori;
    }

    public function setAutori(int $autori) :void
    {
        $this->e55_autori = $autori;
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