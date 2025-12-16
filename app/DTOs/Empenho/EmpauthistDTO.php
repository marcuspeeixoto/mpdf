<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpauthistDTO
{
    private const PREFIXO_TABELA = 'e57_';

    private ?int $e57_autori;
    private ?int $e57_codhist;

    public function __construct(
        ?int $autori,
        ?int $codhist
    )
    {
        $this->e57_autori  = $autori;
        $this->e57_codhist = $codhist;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['autori'],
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