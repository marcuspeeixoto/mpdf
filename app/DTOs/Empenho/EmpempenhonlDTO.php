<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpempenhonlDTO
{
    private const PREFIXO_TABELA = 'e68_';

    private ?int $e68_numemp;
    private ?string $e68_data;

    public function __construct(
        ?int $numemp,
        ?string $data
    )
    {
        $this->e68_numemp = $numemp;
        $this->e68_data = $data;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numemp'],
            $dados['data'],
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