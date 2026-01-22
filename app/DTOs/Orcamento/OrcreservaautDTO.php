<?php

namespace App\DTOs\Orcamento;

use Illuminate\Support\Str;

class OrcreservaautDTO
{
    private const PREFIXO_TABELA = 'o83_';

    private ?int $o83_codres;
    private ?int $o83_autori;

    public function __construct(?int $codres, ?int $autori)
    {
        $this->o83_codres = $codres;
        $this->o83_autori = $autori;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['codres'],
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
        }, []);
    }
}
