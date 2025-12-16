<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpautorizaDTO
{
    private const PREFIXO_TABELA = 'e54_';

    private ?int $e54_autori;
    private ?int $e54_numcgm;
    private ?int $e54_login;
    private ?int $e54_codcom;
    private ?string $e54_destin;
    private ?float $e54_valor;
    private ?int $e54_anousu;
    private ?string $e54_tipol;
    private ?string $e54_numerl;
    private ?string $e54_praent;
    private ?string $e54_entpar;
    private ?string $e54_conpag;
    private ?string $e54_codout;
    private ?string $e54_contat;
    private ?string $e54_telef;
    private ?int $e54_numsol;
    private ?string $e54_anulad;
    private ?string $e54_emiss;
    private ?string $e54_resumo;
    private ?int $e54_codtipo;
    private ?int $e54_instit;
    private ?int $e54_depto;
    private ?string $e54_concarpeculiar;
    private ?int $e54_tipodespesa;
    private int $e54_gestaut;
    private ?int $e54_codlicitacao;
    private ?int $e54_nummodalidade;
    private ?int $e54_licoutrosorgaos;
    private ?int $e54_adesaoregpreco;
    private ?int $e54_tipoorigem;
    private ?int $e54_tipoautorizacao;
    private ?bool $e54_desconto;
    private ?int $e54_numerotermo;
    private ?string $e54_datainclusao;

    public function __construct(
        ?int $autori,
        ?int $numcgm,
        ?int $login,
        ?int $codcom,
        ?int $instit,
        ?int $depto,
        ?int $gestaut,
        ?string $destin,
        ?float $valor,
        ?int $anousu,
        ?string $tipol,
        ?string $numerl,
        ?string $praent,
        ?string $entpar,
        ?string $conpag,
        ?string $codout,
        ?string $contat,
        ?string $telef,
        ?int $numsol,
        ?string $anulad,
        ?string $emiss,
        ?string $resumo,
        ?int $codtipo,
        ?string $concarpeculiar,
        ?int $tipodespesa,
        ?int $codlicitacao,
        ?int $nummodalidade,
        ?int $licoutrosorgaos,
        ?int $adesaoregpreco,
        ?int $tipoorigem,
        ?int $tipoautorizacao,
        ?bool $desconto,
        ?int $numerotermo,
        ?string $datainclusao
    )
    {
        $this->e54_autori          = $autori;
        $this->e54_numcgm          = $numcgm;
        $this->e54_login           = $login;
        $this->e54_codcom          = $codcom;
        $this->e54_destin          = $destin;
        $this->e54_valor           = $valor;
        $this->e54_anousu          = $anousu;
        $this->e54_tipol           = $tipol;
        $this->e54_numerl          = $numerl;
        $this->e54_praent          = $praent;
        $this->e54_entpar          = $entpar;
        $this->e54_conpag          = $conpag;
        $this->e54_codout          = $codout;
        $this->e54_contat          = $contat;
        $this->e54_telef           = $telef;
        $this->e54_numsol          = $numsol;
        $this->e54_anulad          = $anulad;
        $this->e54_emiss           = $emiss;
        $this->e54_resumo          = $resumo;
        $this->e54_codtipo         = $codtipo;
        $this->e54_instit          = $instit;
        $this->e54_depto           = $depto;
        $this->e54_concarpeculiar  = $concarpeculiar;
        $this->e54_tipodespesa     = $tipodespesa;
        $this->e54_gestaut         = $gestaut;
        $this->e54_codlicitacao    = $codlicitacao;
        $this->e54_nummodalidade   = $nummodalidade;
        $this->e54_licoutrosorgaos = $licoutrosorgaos;
        $this->e54_adesaoregpreco  = $adesaoregpreco;
        $this->e54_tipoorigem      = $tipoorigem;
        $this->e54_tipoautorizacao = $tipoautorizacao;
        $this->e54_desconto        = $desconto;
        $this->e54_numerotermo     = $numerotermo;
        $this->e54_datainclusao    = $datainclusao;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['autori'],
            $dados['numcgm'],
            $dados['login'],
            $dados['codcom'],
            $dados['instit'],
            $dados['depto'],
            $dados['gestaut'],
            $dados['destin'],
            $dados['valor'],
            $dados['anousu'],
            $dados['tipol'],
            $dados['numerl'],
            $dados['praent'],
            $dados['entpar'],
            $dados['conpag'],
            $dados['codout'],
            $dados['contat'],
            $dados['telef'],
            $dados['numsol'],
            $dados['anulad'],
            $dados['emiss'],
            $dados['resumo'],
            $dados['codtipo'],
            $dados['concarpeculiar'],
            $dados['tipodespesa'],
            $dados['codlicitacao'],
            $dados['nummodalidade'],
            $dados['licoutrosorgaos'],
            $dados['adesaoregpreco'],
            $dados['tipoorigem'],
            $dados['tipoautorizacao'],
            $dados['desconto'],
            $dados['numerotermo'],
            $dados['datainclusao']
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn($valor) => $valor !== null);
    }

    public function setSequencial($sequencial): void
    {
        $this->e54_autori = $sequencial;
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