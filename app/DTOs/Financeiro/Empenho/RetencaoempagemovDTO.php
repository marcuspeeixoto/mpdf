<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class RetencaoempagemovDTO
{
    private const PREFIXO_TABELA = 'e27_';

    private ?int $e27_retencaoreceitas;
    private ?int $e27_empagemov;
    private ?int $e27_principal;

    public function __construct(
        ?int $retencaoreceitas,
        ?int $empagemov,
        ?int $principal
    )
    {
        $this->e27_retencaoreceitas = $retencaoreceitas;
        $this->e27_empagemov = $empagemov;
        $this->e27_principal = $principal;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['retencaoreceitas'],
            $dados['empagemov'],
            $dados['principal'],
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