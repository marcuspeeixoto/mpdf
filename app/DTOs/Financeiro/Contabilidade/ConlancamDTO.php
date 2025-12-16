<?php

namespace App\DTOs\Financeiro\Contabilidade;

use Illuminate\Support\Str;

class ConlancamDTO
{
    private const PREFIXO_TABELA = 'c70_';

        private ?int $c70_anousu;
        private ?string $c70_data;
        private ?float $c70_valor;

    public function __construct(
        ?int $anousu,
        ?string $data,
        ?float $valor
    )
    {
        $this->c70_anousu = $anousu;
        $this->c70_data = $data;
        $this->c70_valor = $valor;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['anousu'],
            $dados['data'],
            $dados['valor'],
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