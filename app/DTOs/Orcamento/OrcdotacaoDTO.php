<?php

namespace App\DTOs\Orcamento;

use Illuminate\Support\Str;

class OrcdotacaoDTO
{
    private const PREFIXO_TABELA = 'o58_';

    private ?int $o58_anousu;
    private ?int $o58_coddot;
    private ?int $o58_orgao;
    private ?int $o58_unidade;
    private ?int $o58_subfuncao;
    private ?int $o58_projativ;
    private ?int $o58_codigo;
    private ?int $o58_funcao;
    private ?int $o58_programa;
    private ?int $o58_codele;
    private ?float $o58_valor;
    private ?int $o58_instit;
    private ?int $o58_localizadorgastos;
    private ?string $o58_datacriacao;
    private ?string $o58_concarpeculiar;

    public function __construct(
        ?int $anousu,
        ?int $coddot,
        ?int $orgao,
        ?int $unidade,
        ?int $subfuncao,
        ?int $projativ,
        ?int $codigo,
        ?int $funcao,
        ?int $programa,
        ?int $codele,
        ?float $valor,
        ?int $instit,
        ?int $localizadorgastos,
        ?string $datacriacao,
        ?string $concarpeculiar
    )
    {
        $this->o58_anousu = $anousu;
        $this->o58_coddot = $coddot;
        $this->o58_orgao = $orgao;
        $this->o58_unidade = $unidade;
        $this->o58_subfuncao = $subfuncao;
        $this->o58_projativ = $projativ;
        $this->o58_codigo = $codigo;
        $this->o58_funcao = $funcao;
        $this->o58_programa = $programa;
        $this->o58_codele = $codele;
        $this->o58_valor = $valor;
        $this->o58_instit = $instit;
        $this->o58_localizadorgastos = $localizadorgastos;
        $this->o58_datacriacao = $datacriacao;
        $this->o58_concarpeculiar = $concarpeculiar;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['$anousu'],
            $dados['$coddot'],
            $dados['$orgao'],
            $dados['$unidade'],
            $dados['$subfuncao'],
            $dados['$projativ'],
            $dados['$codigo'],
            $dados['$funcao'],
            $dados['$programa'],
            $dados['$codele'],
            $dados['$valor'],
            $dados['$instit'],
            $dados['$localizadorgastos'],
            $dados['$datacriacao'],
            $dados['$concarpeculiar'],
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