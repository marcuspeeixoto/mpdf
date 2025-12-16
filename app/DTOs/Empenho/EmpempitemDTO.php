<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpempitemDTO
{
    private const PREFIXO_TABELA = 'e62_';

    private ?int $e62_numemp;
    private ?int $e62_item;
    private ?int $e62_sequen;
    private ?float $e62_quant;
    private ?float $e62_vltot;
    private ?string $e62_descr;
    private ?int $e62_codele;
    private ?float $e62_vlrun;
    private ?bool $e62_servicoquantidade;

    public function __construct(
        ?int $numemp,
        ?int $item,
        ?int $sequen,
        ?float $quant,
        ?float $vltot,
        ?string $descr,
        ?int $codele,
        ?float $vlrun,
        ?bool $servicoquantidade
    )
    {
        $this->e62_numemp = $numemp;
        $this->e62_item = $item;
        $this->e62_sequen = $sequen;
        $this->e62_quant = $quant;
        $this->e62_vltot = $vltot;
        $this->e62_descr = $descr;
        $this->e62_codele = $codele;
        $this->e62_vlrun = $vlrun;
        $this->e62_servicoquantidade = $servicoquantidade;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numemp'],
            $dados['item'],
            $dados['sequen'],
            $dados['quant'],
            $dados['vltot'],
            $dados['descr'],
            $dados['codele'],
            $dados['vlrun'],
            $dados['servicoquantidade'],
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn($valor) => $valor !== null);
    }

    public function getSequen() : ?int
    {
        return $this->e62_sequen;
    }

    public function setSequen(int $sequen) :void
    {
        $this->e62_sequen = $sequen;
    }

    public function getNumemp() : ?int
    {
        return $this->e62_numemp;
    }

    public function setNumemp(int $autori) :void
    {
        $this->e62_numemp = $autori;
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