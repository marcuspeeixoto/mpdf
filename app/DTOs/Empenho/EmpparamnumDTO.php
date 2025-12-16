<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpparamnumDTO
{
    private const PREFIXO_TABELA = 'e29_';

    private ?int $e29_anousu;
    private ?int $e29_instit;
    private ?int $e29_codemp;

    public function __construct(
        ?int $anousu,
        ?int $instit,
        ?int $codemp
    )
    {
        $this->e29_anousu = $anousu;
        $this->e29_instit = $instit;
        $this->e29_codemp = $codemp;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['anousu'],
            $dados['instit'],
            $dados['codemp'],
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