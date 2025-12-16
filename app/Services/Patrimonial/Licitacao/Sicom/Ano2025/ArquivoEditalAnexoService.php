<?php


namespace App\Services\Licitacao\Sicom\Ano2025;

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");
require_once 'dbforms/db_funcoes.php';
require_once 'libs/db_conecta.php';
require_once 'libs/db_sessoes.php';

use App\Repositories\Patrimonial\Licitacao\Sicom\Ano2025\ArquivoAberlicRepository;
use App\Repositories\Patrimonial\Licitacao\Sicom\Ano2025\ArquivoDispensaRepository;
use App\Repositories\Patrimonial\Licitacao\Sicom\Ano2025\ArquivoEditalAnexoRepository;
use App\Repositories\Patrimonial\Licitacao\Sicom\Ano2025\ArquivoJulglicRepository;
use App\Repositories\Patrimonial\Licitacao\Sicom\Ano2025\ArquivoRegadesaoRepository;
use GerarAM;
use db_utils;

class ArquivoEditalAnexoService extends GerarAM
{

    /**
     * @var ArquivoEditalAnexoRepository
     */
    private $ArquivoEditalAnexoRepository;

    public function __construct()
    {
        $this->ArquivoEditalAnexoRepository = new ArquivoEditalAnexoRepository();
    }

    public function gerarZip($licitacoes,$adesoes)
    {

        
        $anexos = [];
        $anexosJulgamento = [];
        $codmunicipio = "";
        $codorgao = "";
        $prefixoZero = "";

        $arquivoAberlicRepository = new ArquivoAberlicRepository();
        $registrosAberlic = !empty($licitacoes) ? $arquivoAberlicRepository->getDadosRegistro10($licitacoes) : null;
        $registrosAberlic = is_array($registrosAberlic) ? $registrosAberlic : [];
        $aAberlic = array_column($registrosAberlic, 'codlicitacao');

        $arquivoDispensaRepository = new ArquivoDispensaRepository();
        $registrosDispensa = !empty($licitacoes) ? $arquivoDispensaRepository->getDadosRegistro10($licitacoes) : null;
        $registrosDispensa = is_array($registrosDispensa) ? $registrosDispensa : [];
        $aDispensa = array_column($registrosDispensa, 'codlicitacao');

        $aProcessos = array_merge($aAberlic, $aDispensa);
        $seqlicitacoes = implode(',', $aProcessos);


        if($seqlicitacoes != ""){
            $anexos = $this->ArquivoEditalAnexoRepository->getAnexosDispensaEdital($seqlicitacoes);
        }

        $aListaAnexos = " ";

        $tiposAnexos = ['mc' => 'MINUTA_CONTRATO_','po' => 'PLANILHA_ORCAMENTARIA_','cr' => 'CRONOGRAMA_','cb' => 'COMPOSICAO_BDI_','fl' => 'FOTO_LOCAL_',];
        $tiposOrgaos = ["50","51","52","53","54","55","56","57","58"];
        $conn = pg_connect("host={$_SESSION['DB_servidor']} dbname={$_SESSION['DB_base']} port={$_SESSION['DB_porta']} user={$_SESSION['DB_user']} password={$_SESSION['DB_senha']}");

        foreach ($anexos ?? [] as $anexo) {

            $nomeArquivo = "";
            $unidade = in_array($anexo->si09_tipoinstit, $tiposOrgaos) ? $anexo->si09_codunidadesubunidade : ($anexo->unidade !== '' ? $anexo->unidade : '0');
            $extensao = pathinfo($anexo->nomearquivo, PATHINFO_EXTENSION);
            $codmunicipio = $anexo->codmunicipio;
            $anexo->codorgao = in_array($anexo->si09_tipoinstit, $tiposOrgaos) ? str_pad($anexo->codorgao, 3, "0", STR_PAD_LEFT)  : str_pad($anexo->codorgao, 2, "0", STR_PAD_LEFT);
            $codorgao = $anexo->codorgao;

            $prefixo = in_array($anexo->codigotribunal, [100, 101, 102, 103]) ? "DISPENSA_" : "EDITAL_";
            $prefixoZero = in_array($anexo->si09_tipoinstit, $tiposOrgaos) ? "" : "0";

            $tipoDocumento = $anexo->naturezaobjeto == "1" && isset($tiposAnexos[$anexo->tipo]) ? $tiposAnexos[$anexo->tipo] : "";

            $tipoprocesso = $prefixo == "DISPENSA_" ? "_{$anexo->tipoprocesso}" : "";

            $nomeArquivo .= "tmp/{$prefixo}{$tipoDocumento}$prefixoZero{$anexo->codmunicipio}_{$anexo->codorgao}_{$unidade}_{$anexo->exercicio}_{$anexo->nroprocesso}$tipoprocesso.$extensao";

            db_inicio_transacao();      
            pg_lo_export($conn, $anexo->arquivo, "$nomeArquivo");
            db_fim_transacao();
            $aListaAnexos .= $nomeArquivo . ' ';

        }

        $arquivoJulglicRepository = new ArquivoJulglicRepository();

        $registrosJulglic = [];

        if(!empty($licitacoes)){
            $dadosJulglic10 = $arquivoJulglicRepository->getDadosRegistro10($licitacoes);
            $dadosJulglic20 = $arquivoJulglicRepository->getDadosRegistro20($licitacoes);
            $dadosJulglic30 = $arquivoJulglicRepository->getDadosRegistro30($licitacoes);
            $dadosJulglic50 = $arquivoJulglicRepository->getDadosRegistro50($licitacoes);

            foreach ([$dadosJulglic10, $dadosJulglic20, $dadosJulglic30, $dadosJulglic50] as $dados) {
                if (!empty($dados)) { 
                    $registrosJulglic = $dados;
                    break;
                }
            }

            $aJulglic = array_column($registrosJulglic, 'codlicitacao');
            $seqlicitacoes = implode(',', $aJulglic);
    
            if($seqlicitacoes != ""){
                $anexosJulgamento = $this->ArquivoEditalAnexoRepository->getAnexosJulgamento($seqlicitacoes);
            }

        }

        foreach ($anexosJulgamento ?? [] as $anexoJulgamento) {

            $unidade = in_array($anexoJulgamento->si09_tipoinstit, $tiposOrgaos) ? $anexoJulgamento->si09_codunidadesubunidade : ($anexoJulgamento->unidade !== '' ? $anexoJulgamento->unidade : '0');
            $extensao = pathinfo($anexoJulgamento->nomearquivo, PATHINFO_EXTENSION);
            $codmunicipio = $anexoJulgamento->codmunicipio;
            $anexoJulgamento->codorgao = in_array($anexoJulgamento->si09_tipoinstit, $tiposOrgaos) ? str_pad($anexoJulgamento->codorgao, 3, "0", STR_PAD_LEFT)  : str_pad($anexoJulgamento->codorgao, 2, "0", STR_PAD_LEFT);
            $codorgao = $anexoJulgamento->codorgao;
            $prefixoZero = in_array($anexoJulgamento->si09_tipoinstit, $tiposOrgaos) ? "" : "0";

            $nomeArquivo = "tmp/ATA_JULGAMENTO_$prefixoZero{$anexoJulgamento->codmunicipio}_{$anexoJulgamento->codorgao}_{$unidade}_{$anexoJulgamento->exercicio}_{$anexoJulgamento->nroprocesso}.$extensao";

            db_inicio_transacao();      
            pg_lo_export($conn, $anexoJulgamento->arquivo, $nomeArquivo);
            db_fim_transacao();
            $aListaAnexos .= $nomeArquivo . ' ';

        }

        $arquivoRegAdesaoRepository = new ArquivoRegadesaoRepository();
        $registrosRegAdesao = !empty($adesoes) ? $arquivoRegAdesaoRepository->getDadosRegistro10($adesoes) : null;
        $registrosRegAdesao = is_array($registrosRegAdesao) ? $registrosRegAdesao : [];
        $aRegAdesao = array_column($registrosRegAdesao, 'si06_sequencial');
        $seqadesoes = implode(',', $aRegAdesao);

        if($seqadesoes != ""){
            $anexosAdesao = $this->ArquivoEditalAnexoRepository->getAnexosRegAdesao($seqadesoes);
        }

        foreach ($anexosAdesao ?? [] as $anexoAdesao) {

            $unidade = in_array($anexoAdesao->si09_tipoinstit, $tiposOrgaos) ? $anexoAdesao->si09_codunidadesubunidade : ($anexoAdesao->unidade !== '' ? $anexoAdesao->unidade : '0');
            $codmunicipio = $anexoAdesao->codmunicipio;
            $anexoAdesao->codorgao = in_array($anexoAdesao->si09_tipoinstit, $tiposOrgaos) ? str_pad($anexoAdesao->codorgao, 3, "0", STR_PAD_LEFT)  : str_pad($anexoAdesao->codorgao, 2, "0", STR_PAD_LEFT);
            $codorgao = $anexoAdesao->codorgao;
            $prefixoZero = in_array($anexoAdesao->si09_tipoinstit, $tiposOrgaos) ? "" : "0";

            if (is_resource($anexoAdesao->arquivo)) {
                $anexoAdesao->arquivo = stream_get_contents($anexoAdesao->arquivo);
            }

            $nomeArquivo = "tmp/TERMO_ADESAO_REGISTRO_PRECOS_$prefixoZero{$anexoAdesao->codmunicipio}_{$anexoAdesao->codorgao}_{$unidade}_{$anexoAdesao->nroprocesso}_{$anexoAdesao->exercicio}.pdf";            
            file_put_contents($nomeArquivo, base64_decode($anexoAdesao->arquivo));

            $aListaAnexos .= $nomeArquivo . ' ';

        }
        $exercicioReferencia = db_getsession("DB_anousu");


        if (trim($aListaAnexos)) {

            $exercicioReferencia = db_getsession("DB_anousu");
        
            // Remove o zip anterior
            system("rm -f tmp/EDITAL_ANEXO_{$prefixoZero}{$codmunicipio}_{$codorgao}_{$exercicioReferencia}.zip");
        
            // Gera o zip sem incluir a pasta 'tmp/' nos arquivos
            $listaArquivos = explode(' ', trim($aListaAnexos));
            $arquivosSemCaminho = implode(' ', array_map('basename', $listaArquivos));
            system("cd tmp && ../bin/zip -q EDITAL_ANEXO_{$prefixoZero}{$codmunicipio}_{$codorgao}_{$exercicioReferencia}.zip $arquivosSemCaminho");
        
            // Remove os PDFs temporários
            foreach ($listaArquivos as $arquivo) {
                if (!empty($arquivo)) {
                    unlink($arquivo);
                }
            }
        
            // Retorna o caminho do zip gerado
            return "tmp/EDITAL_ANEXO_{$prefixoZero}{$codmunicipio}_{$codorgao}_{$exercicioReferencia}.zip";
        }
        
        return "";
        

    }
}
