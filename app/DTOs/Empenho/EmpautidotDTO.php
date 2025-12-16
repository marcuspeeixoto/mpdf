<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpautidotDTO
{
    private const PREFIXO_TABELA = 'e56_';

    private ?int $e56_autori;
    private ?int $e56_anousu;
    private ?int $e56_coddot;
    private ?int $e56_orctiporec;

    public function __construct(
        ?int $autori,
        ?int $anousu,
        ?int $coddot,
        ?int $orctiporec
    )
    {
        $this->e56_autori     = $autori;
        $this->e56_anousu     = $anousu;
        $this->e56_coddot     = $coddot;
        $this->e56_orctiporec = $orctiporec;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['autori'],
            $dados['anousu'],
            $dados['coddot'],
            $dados['orctiporec']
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