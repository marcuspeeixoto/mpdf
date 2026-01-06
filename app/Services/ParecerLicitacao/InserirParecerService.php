<?php

namespace App\Services\ParecerLicitacao;

use App\Models\Patrimonial\Licitacao\Cflicita;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Models\Patrimonial\Licitacao\ParecerLicitacao;
use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use App\Repositories\Patrimonial\Licitacao\HabilitacaoFornRepository;
use App\Repositories\Patrimonial\Licitacao\HistoricoCgmRepository;
use App\Repositories\Patrimonial\Licitacao\LiclicitaRepository;
use App\Repositories\Patrimonial\Licitacao\LicLicitaSituacaoRepository;
use App\Repositories\Patrimonial\Licitacao\ParecerLicitacaoRepository;
use App\Repositories\Patrimonial\Protocolo\CgmRepository;
use Illuminate\Database\Capsule\Manager as DB;

class InserirParecerService{

  private ParecerLicitacaoRepository $parecerLicitacaoRepository;
  private LiclicitaRepository $liclicitaRepository;
  private LicLicitaSituacaoRepository $licLicitaSituacaoRepository;
  private HistoricoCgmRepository $historicoCgmRepository;
  private CgmRepository $cgmRepository;
  private HabilitacaoFornRepository $habilitacaoFornRepository;
  private DbhistandamentosolicitacaoRepository $DbhistandamentosolicitacaoRepository;
  private SolicitaRepository $SolicitaRepository;

  public function __construct(){
    $this->parecerLicitacaoRepository = new ParecerLicitacaoRepository();
    $this->liclicitaRepository = new LiclicitaRepository();
    $this->licLicitaSituacaoRepository = new LicLicitaSituacaoRepository();
    $this->historicoCgmRepository = new HistoricoCgmRepository();
    $this->cgmRepository = new CgmRepository();
    $this->habilitacaoFornRepository = new HabilitacaoFornRepository();
    $this->DbhistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
    $this->SolicitaRepository = new SolicitaRepository();
  }

  public function execute(object $data){
    $oLicitacao = $this->liclicitaRepository->getLicitacao($data->l200_licitacao);
    $oLicSituacao = $this->licLicitaSituacaoRepository->findSituacaoParecer($oLicitacao->l20_codigo, 1);

    if ($oLicitacao->l20_lances === true) {

      $tipoCompra = Cflicita::where('l03_codigo', $oLicitacao->l20_codtipocom)->first();

      $tiposQueExigemAta = [48, 49, 50, 51, 52, 53, 54, 110];

      if (
        $tipoCompra &&
        in_array($tipoCompra->l03_pctipocompratribunal, $tiposQueExigemAta)
      ) {

        if ($oLicitacao->l20_licsituacao !== 1) {
          throw new \Exception(
            'A licitação deve estar julgada para inclusão do parecer.', 1
          );
        }

        if (!$this->liclicitaRepository->licitacaoPossuiAnexoDeAta($oLicitacao->l20_codigo)) {
          throw new \Exception(
            'Processo não possui Ata de Julgamento anexa!', 1
          );
        }
      }
    }

    if(date('Y-m-d', strtotime($data->l200_data)) > date('Y-m-d')){
      throw new \Exception("A data do parecer não pode ser superior a data atual.", 1);
    }

    if($data->l200_tipoparecer == 3){
      if($oLicitacao->l20_licsituacao == 0){
        throw new \Exception("Usuário, é necessário efetuar o julgamento da licitação.", 1);
      }
      if($oLicitacao->l20_licsituacao == 1 && $data->l200_data < $oLicSituacao->l11_data){
        $dtDataJulgShow = date('d/m/Y', strtotime($oLicSituacao->l11_data));
        throw new \Exception("Licitação julgada em $dtDataJulgShow. A data do parecer deverá ser igual ou superior a data de julgamento.", 1);
      }
      if($oLicitacao->l20_licsituacao == 10){
        throw new \Exception("Licitação já homologada.", 1);
      }
    }

    if($data->l200_tipoparecer == 2 && $data->l200_data < $oLicitacao->l20_dataaber){
      $dtDataEmissaoShow = date('d/m/Y', strtotime($oLicitacao->l20_dataaber));
      throw new \Exception("Edital emitido em '.$dtDataEmissaoShow.'. A data do parecer do tipo (2- Jurdico-Edital) não pode ser anterior a data de emissão do edital.", 1);
    }

    $oCgmTipo = $this->historicoCgmRepository->getNumeroByNumCgm($data->l200_numcgm, 1);
    if($data->datausu < $oCgmTipo->z09_datacadastro){
      throw new \Exception("Usuário: A data de cadastro do CGM informado é superior a data do procedimento que está sendo realizado. Corrija a data de cadastro do CGM e tente novamente!", 1);
    }

    $oCgm = $this->cgmRepository->getCgm($data->l200_numcgm);
    if(mb_strlen($oCgm->z01_cgccpf) > 11){
      throw new \Exception("O CGM selecionado deverá ser de Pessoa Física.", 1);
    }

    $oData = new ParecerLicitacao([
      'l200_licitacao'    => $oLicitacao->l20_codigo,
      'l200_exercicio'    => !empty($data->anousu) ? $data->anousu : null,
      'l200_data'         => !empty($data->l200_data) ? date('Y-m-d', strtotime($data->l200_data)) : null,
      'l200_tipoparecer'  => !empty($data->l200_tipoparecer) ? $data->l200_tipoparecer : null,
      'l200_numcgm'       => !empty($data->l200_numcgm) ? $data->l200_numcgm : null,
      'l200_descrparecer' => !empty($data->l200_descrparecer) ? $data->l200_descrparecer : null,
      'l200_enviosicom'   => false
    ]);

    DB::beginTransaction();
    try{
        $aTiposParecer = [1 => 'Técnico', 2 => 'Juridico - Edital', 3 => 'Juridico - Julgamento', 4 => 'Juridico - Outros'];

        $oDadosLicitacao = $this->SolicitaRepository->getSolicitaOnLicitacao($oLicitacao->l20_codigo);

        $oData = $this->parecerLicitacaoRepository->save($oData);

        $aAndamentoSolicitacao = [];
        $aAndamentoSolicitacao['db150_documento'] = $oData->l200_sequencial;
        $aAndamentoSolicitacao['db150_tipodocumento'] = 6;
        $aAndamentoSolicitacao['db150_descricao'] = 'Inclusão do Parecer '.$aTiposParecer[$oData->l200_tipoparecer].' - '.$oData->l200_sequencial;
        $aAndamentoSolicitacao['db150_usuario'] = db_getsession("DB_id_usuario");
        $aAndamentoSolicitacao['db150_data'] = date('Y-m-d');
        $aAndamentoSolicitacao['db150_hora']    = date("H:i:s");
        $aAndamentoSolicitacao['db150_departamento'] = db_getsession("DB_coddepto");
        $aAndamentoSolicitacao['db150_solicitacaoorigem'] = $oDadosLicitacao->pc10_numero;
        $aAndamentoSolicitacao['db150_ultimoandamento'] = ' - ';
        $this->DbhistandamentosolicitacaoRepository->insert($aAndamentoSolicitacao);

      DB::commit();
      return [
        'status' => 200,
        'message' => 'Parecer criada com sucesso',
        'data' => [
            'parecer' => $oData->toArray()
        ]
      ];
    } catch(\Throwable $e){
      DB::rollBack();
      return [
        'status' => 500,
        'message' => $e->getMessage()
      ];
    }
  }
}
