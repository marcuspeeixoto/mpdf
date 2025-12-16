<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class EmpagemovDTO
{
    private const PREFIXO_TABELA = 'e81_';

    private ?int $e81_codage;
    private ?int $e81_numemp;
    private ?float $e81_valor;
    private ?string $e81_cancelado;
    private ?string $e81_numdoc;

    public function __construct(
        ?int $codage,
        ?int $numemp,
        ?float $valor,
        ?string $cancelado,
        ?string $numdoc
    )
    {
        $this->e81_codage = $codage;
        $this->e81_numemp = $numemp;
        $this->e81_valor = $valor;
        $this->e81_cancelado = $cancelado;
        $this->e81_numdoc = $numdoc;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['codage'],
            $dados['numemp'],
            $dados['valor'],
            $dados['cancelado'],
            $dados['numdoc'],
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