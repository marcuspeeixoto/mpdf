<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpemphistDTO
{
    private const PREFIXO_TABELA = 'e63_';

    private ?int $e63_numemp;
    private ?int $e63_codhist;

    public function __construct(
        ?int $numemp,
        ?int $codhist
    )
    {
        $this->e63_numemp = $numemp;
        $this->e63_codhist = $codhist;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numemp'],
            $dados['codhist']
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