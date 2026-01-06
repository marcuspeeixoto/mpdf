<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpempenhoDTO
{
    private const PREFIXO_TABELA = 'e60_';

    private ?int $e60_codemp;
    private ?int $e60_anousu;
    private ?int $e60_coddot;
    private ?int $e60_numcgm;
    private ?string $e60_emiss;
    private ?string $e60_vencim;
    private ?float $e60_vlrorc;
    private ?float $e60_vlremp;
    private ?float $e60_vlrliq;
    private ?float $e60_vlrpag;
    private ?float $e60_vlranu;
    private ?int $e60_codtipo;
    private ?string $e60_resumo;
    private ?string $e60_destin;
    private ?float $e60_salant;
    private ?int $e60_instit;
    private ?int $e60_codcom;
    private ?int $e60_tipol;
    private ?int $e60_numerol;
    private ?string $migra_elemento;
    private ?string $e60_concarpeculiar;
    private ?int $e60_convenio;
    private ?int $e60_numconvenio;
    private ?string $e60_dataconvenio;
    private ?int $e60_id_usuario;
    private ?string $e60_datasentenca;
    private ?int $e60_tipodespesa;
    private ?string $e60_informacaoop;
    private ?float $e60_vlrutilizado;
    private ?int $e60_emendaparlamentar;
    private ?int $e60_esferaemendaparlamentar;
    private ?string $e60_codco;
    private ?string $e60_id_documento_assinado;
    private ?string $e60_node_id_libresing;
    private ?int $e60_dividaconsolidada;
    private ?int $e60_numcgmordenador;
    private ?bool $e60_emendaimpositiva;

    public function __construct(
        ?int $codemp,
        ?int $anousu,
        ?int $coddot,
        ?int $numcgm,
        ?string $emiss,
        ?string $vencim,
        ?float $vlrorc,
        ?float $vlremp,
        ?float $vlrliq,
        ?float $vlrpag,
        ?float $vlranu,
        ?int $codtipo,
        ?string $resumo,
        ?string $destin,
        ?float $salant,
        ?int $instit,
        ?int $codcom,
        ?int $tipol,
        ?int $numerol,
        ?string $a_elemento,
        ?string $concarpeculiar,
        ?int $convenio,
        ?int $numconvenio,
        ?string $dataconvenio,
        ?int $id_usuario,
        ?string $datasentenca,
        ?int $tipodespesa,
        ?string $informacaoop,
        ?float $vlrutilizado,
        ?int $emendaparlamentar,
        ?int $esferaemendaparlamentar,
        ?string $codco,
        ?string $id_documento_assinado,
        ?string $node_id_libresing,
        ?int $dividaconsolidada,
        ?int $numcgmordenador,
        ?bool $emendaimpositiva
    )
    {
        $this->e60_codemp = $codemp;
        $this->e60_anousu = $anousu;
        $this->e60_coddot = $coddot;
        $this->e60_numcgm = $numcgm;
        $this->e60_emiss = $emiss;
        $this->e60_vencim = $vencim;
        $this->e60_vlrorc = $vlrorc;
        $this->e60_vlremp = $vlremp;
        $this->e60_vlrliq = $vlrliq;
        $this->e60_vlrpag = $vlrpag;
        $this->e60_vlranu = $vlranu;
        $this->e60_codtipo = $codtipo;
        $this->e60_resumo = $resumo;
        $this->e60_destin = $destin;
        $this->e60_salant = $salant;
        $this->e60_instit = $instit;
        $this->e60_codcom = $codcom;
        $this->e60_tipol = $tipol;
        $this->e60_numerol = $numerol;
        $this->migra_elemento = $a_elemento;
        $this->e60_concarpeculiar = $concarpeculiar;
        $this->e60_convenio = $convenio;
        $this->e60_numconvenio = $numconvenio;
        $this->e60_dataconvenio = $dataconvenio;
        $this->e60_id_usuario = $id_usuario;
        $this->e60_datasentenca = $datasentenca;
        $this->e60_tipodespesa = $tipodespesa;
        $this->e60_informacaoop = $informacaoop;
        $this->e60_vlrutilizado = $vlrutilizado;
        $this->e60_emendaparlamentar = $emendaparlamentar;
        $this->e60_esferaemendaparlamentar = $esferaemendaparlamentar;
        $this->e60_codco = $codco;
        $this->e60_id_documento_assinado = $id_documento_assinado;
        $this->e60_node_id_libresing = $node_id_libresing;
        $this->e60_dividaconsolidada = $dividaconsolidada;
        $this->e60_numcgmordenador = $numcgmordenador;
        $this->e60_emendaimpositiva = $emendaimpositiva;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['codemp'],
            $dados['anousu'],
            $dados['coddot'],
            $dados['numcgm'],
            $dados['emiss'],
            $dados['vencim'],
            $dados['vlrorc'],
            $dados['vlremp'],
            $dados['vlrliq'],
            $dados['vlrpag'],
            $dados['vlranu'],
            $dados['codtipo'],
            $dados['resumo'],
            $dados['destin'],
            $dados['salant'],
            $dados['instit'],
            $dados['codcom'],
            $dados['tipol'],
            $dados['numerol'],
            $dados['a_elemento'],
            $dados['concarpeculiar'],
            $dados['convenio'],
            $dados['numconvenio'],
            $dados['dataconvenio'],
            $dados['id_usuario'],
            $dados['datasentenca'],
            $dados['tipodespesa'],
            $dados['informacaoop'],
            $dados['vlrutilizado'],
            $dados['emendaparlamentar'],
            $dados['esferaemendaparlamentar'],
            $dados['codco'],
            $dados['id_documento_assinado'],
            $dados['node_id_libresing'],
            $dados['dividaconsolidada'],
            $dados['numcgmordenador'],
            $dados['emendaimpositiva']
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