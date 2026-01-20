<?php

namespace App\Services\Configuracao\Empenho;

use App\Models\Empenho\EmpAutoriza;
use App\Services\Financeiro\Orcamento\OrcreservaService;
use App\Services\Financeiro\Orcamento\OrcreservaautService;
use App\Repositories\Configuracao\Empenho\EmpAutorizaRepository;
use App\Support\String\StringHelper;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

require_once('libs/db_liborcamento.php');
require_once('libs/db_stdlib.php');
require_once('dbforms/db_funcoes.php');


class EmpAutorizaService
{
    /**
     * @var EmpAutorizaRepository
     */
    private $empAutorizaRepository;

    /**
     * @var OrcreservaService
     */
    private $orcreservaService;

    /**
     * @var OrcreservaautService
     */
    private $orcreservaautService;
    
    public function __construct()
    {
        $this->empAutorizaRepository = new EmpAutorizaRepository();
        $this->orcreservaService = new OrcreservaService();
        $this->orcreservaautService = new OrcreservaautService();
    }

    public function inserirEmTransaction(array $dados): array
    {
        try {
            $result = $this->empAutorizaRepository->inserirEmTransaction($dados);

            if (!$result) {
                throw new \Exception("Não foi possivel inserir dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function excluirPorRegistro(array $aRegistro)
    {
        try {
            $result = $this->empAutorizaRepository->excluirPorRegistro($aRegistro);

            if (!$result) {
                throw new \Exception("Não foi possivel deletar dados.");
            }

            return ['status' => true];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function getByPrimaryKeyRange($iCodigoEmpenhoInicial, $iCodigoEmpenhoFinal)
    {
        if (!EmpAutoriza::find($iCodigoEmpenhoInicial)) {
            throw new Exception(mb_convert_encoding('Usuário: Código de autorização inicial não existe.', 'UTF-8', 'ISO-8859-1'));
        }

        if (!EmpAutoriza::find($iCodigoEmpenhoFinal)) {
            throw new Exception(mb_convert_encoding('Usuário: Código de autorização final não existe.', 'UTF-8', 'ISO-8859-1'));
        }

        return ($this->empAutorizaRepository->getByPrimaryKeyRange($iCodigoEmpenhoInicial, $iCodigoEmpenhoFinal));
    }

    public function updateDateByIds($dados)
    {
        $oErros = new \stdClass();
        $sMsgErro = '';
        $lSucesso = false;

        foreach ($dados as $id => $novaDataEmissao) {
            if (empty($novaDataEmissao)) {
                throw new \Exception(mb_convert_encoding('Usuário: preencha todas as datas das autorizações selecionadas.', 'UTF-8', 'ISO-8859-1'));
            }

            $novaDataEmissao = Carbon::createFromFormat('d/m/Y', $novaDataEmissao)->format('Y-m-d');
            $anoDataEmissao = Carbon::createFromFormat('Y-m-d', $novaDataEmissao)->year;

            // Consulta sql para verificar se a data de autorização é maior que a data do empenho.
            $rsVinculoEmpenho = DB::select(<<<SQL
                    SELECT 
                        *
                    FROM empautoriza
                    INNER JOIN empautidot ON e54_autori = e56_autori
                    LEFT JOIN empempaut ON e61_autori = e54_autori
                    LEFT JOIN empempenho ON e60_numemp = e61_numemp
                    left join orcreservaaut on o83_autori = e54_autori
                    WHERE e54_autori = ${id}
                SQL);

            if ($rsVinculoEmpenho[0]->e60_emiss !== null) {
                ($oErros->datasInvalidas ??= []);
                $oErros->datasInvalidas[] = $id;
                continue;
            }

            $fSaldoDotacao = DB::select("SELECT substr(fc_dotacaosaldo,133,12)::float8 as saldo FROM fc_dotacaosaldo(?,?,?,?,?)", [
                $anoDataEmissao,
                $rsVinculoEmpenho[0]->e56_coddot,
                3,
                $novaDataEmissao,
                $novaDataEmissao
            ])[0]->saldo;

            try{
                DB::beginTransaction();

                if ($rsVinculoEmpenho[0]->o83_codres !== null) {
                    $aRetorno = $this->orcreservaService->buscarPorReserva($rsVinculoEmpenho[0]->o83_codres);

                    if ($aRetorno['status'] === true) {
                        $aReserva = (array)$aRetorno['dados'][0];
                        
                        $this->orcreservaautService->excluir($rsVinculoEmpenho[0]->o83_codres);
                        
                        $this->orcreservaService->excluir($rsVinculoEmpenho[0]->o83_codres);

                        $aReserva['dtini'] = $aReserva['dtlanc'] = $novaDataEmissao;

                        $aNovaReserva = $this->orcreservaService->inserirEmTransaction($aReserva);

                        if ($aNovaReserva['status'] === false) {
                            throw new \Exception($aNovaReserva['message']);
                        }

                        $aDados = [
                            'codres' => $aNovaReserva['dados']->codres,
                            'autori' => $rsVinculoEmpenho[0]->e54_autori
                        ];

                        $aNovaReservaAut = $this->orcreservaautService->inserirEmTransaction($aDados);

                        if ($aNovaReservaAut['status'] === false) {
                            throw new \Exception($aNovaReservaAut['message']);
                        }
                    }
                    
                    if ($rsVinculoEmpenho[0]->e54_emiss > $novaDataEmissao && ((float)$fSaldoDotacao - (float)$rsVinculoEmpenho[0]->e54_valor) < 0) {
                        throw new \Exception("Saldo indisponível para a data informada.");
                    }

                    $this->empAutorizaRepository->updateDateByIds([$id => $novaDataEmissao]);
                }
                DB::commit();
            }catch(\Exception $e){
                DB::rollBack();
                ($oErros->aErroAtualizacao ??= []);
                $oErros->aErroAtualizacao[] = '<br>'.$id.' - '. $e->getMessage();
                continue;
            }
            
            $lSucesso = true;
        }

        if (!empty($oErros->datasInvalidas)) {
            $sMsgErro .= mb_convert_encoding('As autorizações ['.implode(',', $oErros->datasInvalidas).'] estão empenhadas. Data não alterada. </br>', 'UTF-8', 'ISO-8859-1');
        }

        if (!empty($oErros->aErroAtualizacao)) {
            $sMsgErro .= mb_convert_encoding("</br>Não foi possivel alterar a data devido a problema na atualização de registros para as autorizações: ".implode(',', $oErros->aErroAtualizacao)." .</br>", 'UTF-8', 'ISO-8859-1');
        }

        if ($lSucesso && $sMsgErro !== '') {
            $sMsgErro .= mb_convert_encoding("As demais autorizações foram atualizadas com sucesso.", 'UTF-8', 'ISO-8859-1');
        }

        return $sMsgErro;
    }
}
