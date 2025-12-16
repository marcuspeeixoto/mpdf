<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpempautDTO
{
    private const PREFIXO_TABELA = 'e61_';

    private ?int $e61_numemp;
    private ?int $e61_autori;

    public function __construct(
        ?int $numemp,
        ?int $autori
    )
    {
        $this->e61_numemp = $numemp;
        $this->e61_autori = $autori;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numemp'],
            $dados['autori']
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