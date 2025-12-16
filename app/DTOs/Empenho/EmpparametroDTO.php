<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpparametroDTO
{
    private const PREFIXO_TABELA = 'e30_';

    private ?bool $e30_empsolicitadesdobramento;
    private ?bool $e30_anularpprocessado;
    private ?int $e30_retencaomesanterior;
    private ?int $e39_anousu;
    private ?int $e30_codemp;
    private ?int $e30_nroviaaut;
    private ?int $e30_nroviaemp;
    private ?int $e30_nroviaord;
    private ?int $e30_numdec;
    private ?bool $e30_opimportaresumo;
    private ?bool $e30_permconsempger;
    private ?bool $e30_autimportahist;
    private ?int $e30_trazobsultop;
    private ?bool $e30_empdataemp;
    private ?bool $e30_empdataserv;
    private ?int $e30_formvisuitemaut;
    private ?int $e30_verificarmatordem;
    private ?string $e30_notaliquidacao;
    private ?bool $e30_agendaautomatico;
    private ?bool $e30_usadataagenda;
    private ?bool $e30_impobslicempenho;
    private ?bool $e30_liberaempenho;
    private ?bool $e30_dadosbancoempenho;
    private ?int $e30_tipoanulacaopadrao;
    private ?bool $e30_atestocontinterno;
    private ?int $e30_prazoentordcompra;
    private ?bool $e30_lqddataserv;
    private ?bool $e30_controleprestacao;
    private ?bool $e30_obrigactapagliq;
    private ?bool $e30_empordemcron;
    private ?bool $e30_liquidacaodataanterior;
    private ?int $e30_modeloautempenho;
    private ?bool $e30_obrigadiarias;
    private ?int $e30_modeloop;
    private ?bool $e30_obrigadivida;
    private ?int $e30_buscarordenadores;
    private ?int $e30_buscarordenadoresliqui;

    public function __construct(
        ?bool $empsolicitadesdobramento,
        ?bool $anularpprocessado,
        ?int $retencaomesanterior,
        ?int $anousu,
        ?int $codemp,
        ?int $nroviaaut,
        ?int $nroviaemp,
        ?int $nroviaord,
        ?int $numdec,
        ?bool $opimportaresumo,
        ?bool $permconsempger,
        ?bool $autimportahist,
        ?int $trazobsultop,
        ?bool $empdataemp,
        ?bool $empdataserv,
        ?int $formvisuitemaut,
        ?int $verificarmatordem,
        ?string $notaliquidacao,
        ?bool $agendaautomatico,
        ?bool $usadataagenda,
        ?bool $impobslicempenho,
        ?bool $liberaempenho,
        ?bool $dadosbancoempenho,
        ?int $tipoanulacaopadrao,
        ?bool $atestocontinterno,
        ?int $prazoentordcompra,
        ?bool $lqddataserv,
        ?bool $controleprestacao,
        ?bool $obrigactapagliq,
        ?bool $empordemcron,
        ?bool $liquidacaodataanterior,
        ?int $modeloautempenho,
        ?bool $obrigadiarias,
        ?int $modeloop,
        ?bool $obrigadivida,
        ?int $buscarordenadores,
        ?int $buscarordenadoresliqui
    )
    {
        $this->e39_anousu                   = $anousu;
        $this->e30_codemp                   = $codemp;
        $this->e30_nroviaaut                = $nroviaaut;
        $this->e30_nroviaemp                = $nroviaemp;
        $this->e30_nroviaord                = $nroviaord;
        $this->e30_numdec                   = $numdec;
        $this->e30_opimportaresumo          = $opimportaresumo;
        $this->e30_permconsempger           = $permconsempger;
        $this->e30_autimportahist           = $autimportahist;
        $this->e30_trazobsultop             = $trazobsultop;
        $this->e30_empdataemp               = $empdataemp;
        $this->e30_empdataserv              = $empdataserv;
        $this->e30_formvisuitemaut          = $formvisuitemaut;
        $this->e30_verificarmatordem        = $verificarmatordem;
        $this->e30_notaliquidacao           = $notaliquidacao;
        $this->e30_agendaautomatico         = $agendaautomatico;
        $this->e30_retencaomesanterior      = $retencaomesanterior;
        $this->e30_usadataagenda            = $usadataagenda;
        $this->e30_impobslicempenho         = $impobslicempenho;
        $this->e30_liberaempenho            = $liberaempenho;
        $this->e30_dadosbancoempenho        = $dadosbancoempenho;
        $this->e30_tipoanulacaopadrao       = $tipoanulacaopadrao;
        $this->e30_atestocontinterno        = $atestocontinterno;
        $this->e30_prazoentordcompra        = $prazoentordcompra;
        $this->e30_lqddataserv              = $lqddataserv;
        $this->e30_controleprestacao        = $controleprestacao;
        $this->e30_obrigactapagliq          = $obrigactapagliq;
        $this->e30_empordemcron             = $empordemcron;
        $this->e30_liquidacaodataanterior   = $liquidacaodataanterior;
        $this->e30_modeloautempenho         = $modeloautempenho;
        $this->e30_obrigadiarias            = $obrigadiarias;
        $this->e30_modeloop                 = $modeloop;
        $this->e30_obrigadivida             = $obrigadivida;
        $this->e30_buscarordenadores        = $buscarordenadores;
        $this->e30_buscarordenadoresliqui   = $buscarordenadoresliqui;
        $this->e30_empsolicitadesdobramento = $empsolicitadesdobramento;
        $this->e30_anularpprocessado        = $anularpprocessado;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['anousu'],
            $dados['codemp'],
            $dados['nroviaaut'],
            $dados['nroviaemp'],
            $dados['nroviaord'],
            $dados['numdec'],
            $dados['opimportaresumo'],
            $dados['permconsempger'],
            $dados['autimportahist'],
            $dados['trazobsultop'],
            $dados['empdataemp'],
            $dados['empdataserv'],
            $dados['formvisuitemaut'],
            $dados['verificarmatordem'],
            $dados['notaliquidacao'],
            $dados['agendaautomatico'],
            $dados['retencaomesanterior'],
            $dados['usadataagenda'],
            $dados['impobslicempenho'],
            $dados['liberaempenho'],
            $dados['dadosbancoempenho'],
            $dados['tipoanulacaopadrao'],
            $dados['atestocontinterno'],
            $dados['prazoentordcompra'],
            $dados['lqddataserv'],
            $dados['controleprestacao'],
            $dados['obrigactapagliq'],
            $dados['empordemcron'],
            $dados['liquidacaodataanterior'],
            $dados['modeloautempenho'],
            $dados['obrigadiarias'],
            $dados['modeloop'],
            $dados['obrigadivida'],
            $dados['buscarordenadores'],
            $dados['buscarordenadoresliqui'],
            $dados['empsolicitadesdobramento'],
            $dados['anularpprocessado']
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