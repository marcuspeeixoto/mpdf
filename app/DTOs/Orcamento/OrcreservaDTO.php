<?php

namespace App\DTOs\Orcamento;

use Illuminate\Support\Str;

class OrcreservaDTO
{
    private const PREFIXO_TABELA = 'o80_';

    private ?int $o80_anousu;
    private ?int $o80_coddot;
    private ?string $o80_dtfim;
    private ?string $o80_dtini;
    private ?string $o80_dtlanc;
    private ?float $o80_valor;
    private ?string $o80_descr;
    private ?string $o80_justificativa;
    private ?float $o80_vlranu;
    private ?string $o80_dtanu;

    public function __construct(
        ?int $anousu,
        ?int $coddot,
        ?string $dtfim,
        ?string $dtini,
        ?string $dtlanc,
        ?float $valor,
        ?string $descr,
        ?string $justificativa,
        ?float $vlranu,
        ?string $dtanu
    ) {
        $this->o80_anousu = $anousu;
        $this->o80_coddot = $coddot;
        $this->o80_dtfim = $dtfim;
        $this->o80_dtini = $dtini;
        $this->o80_dtlanc = $dtlanc;
        $this->o80_valor = $valor;
        $this->o80_descr = $descr;
        $this->o80_justificativa = $justificativa;
        $this->o80_vlranu = $vlranu;
        $this->o80_dtanu = $dtanu;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['anousu'] ?? null,
            $dados['coddot'] ?? null,
            $dados['dtfim'] ?? null,
            $dados['dtini'] ?? null,
            $dados['dtlanc'] ?? null,
            isset($dados['valor']) ? (float)$dados['valor'] : null,
            $dados['descr'] ?? null,
            $dados['justificativa'] ?? null,
            isset($dados['vlranu']) ? (float)$dados['vlranu'] : null,
            $dados['dtanu'] ?? null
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
?>