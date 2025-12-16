<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class EmpagemovcontaDTO
{
    private const PREFIXO_TABELA = 'e98_';

    private ?int $e98_codmov;
    private ?int $e98_contabanco;

    public function __construct(
        ?int $codmov,
        ?int $contabanco
    )
    {
        $this->e98_codmov = $codmov;
        $this->e98_contabanco = $contabanco;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['codmov'],
            $dados['contabanco'],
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