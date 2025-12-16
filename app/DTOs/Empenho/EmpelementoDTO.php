<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpelementoDTO
{
    private const PREFIXO_TABELA = 'e64_';

    private ?int $e64_numemp;
    private ?int $e64_codele;
    private ?float $e64_vlremp;
    private ?float $e64_vlrliq;
    private ?float $e64_vlranu;
    private ?float $e64_vlrpag;

    public function __construct(
        ?int $numemp,
        ?int $codele,
        ?float $vlremp,
        ?float $vlrliq,
        ?float $vlranu,
        ?float $vlrpag
    )
    {
        $this->e64_numemp = $numemp;
        $this->e64_codele = $codele;
        $this->e64_vlremp = $vlremp;
        $this->e64_vlrliq = $vlrliq;
        $this->e64_vlranu = $vlranu;
        $this->e64_vlrpag = $vlrpag;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numemp'],
            $dados['codele'],
            $dados['vlremp'],
            $dados['vlrliq'],
            $dados['vlranu'],
            $dados['vlrpag'],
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