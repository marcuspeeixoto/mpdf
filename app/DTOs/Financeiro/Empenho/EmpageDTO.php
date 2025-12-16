<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class EmpageDTO
{
    private const PREFIXO_TABELA = 'e80_';

        private ?string $e80_data;
        private ?string $e80_cancelado;
        private ?int $e80_instit;

    public function __construct(
        ?string $data,
        ?string $cancelado,
        ?int $instit
    )
    {
        $this->e80_data = $data;
        $this->e80_cancelado = $cancelado;
        $this->e80_instit = $instit;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['data'],
            $dados['cancelado'],
            $dados['instit'],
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