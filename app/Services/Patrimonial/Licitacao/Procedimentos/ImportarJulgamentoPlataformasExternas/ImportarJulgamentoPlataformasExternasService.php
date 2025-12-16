<?php

namespace App\Services\Patrimonial\Licitacao\Procedimentos\ImportarJulgamentoPlataformasExternas;

use App\Services\Cgm\CreateCgmService;
use App\Services\Cgm\FindCgmByCpfService;
use App\Services\Patrimonial\Fornecedores\PcForneService;
use Illuminate\Support\Facades\DB;
use Exception;

class ImportarJulgamentoPlataformasExternasService
{
    private $findCgmByCpfService;
    private $createCgmService;
    private $pcForneService;

    public function __construct()
    {
        $this->findCgmByCpfService = new FindCgmByCpfService();
        $this->createCgmService = new CreateCgmService();
        $this->pcForneService = new PcForneService();
    }
 
    public function createCgmWithPcforneIfNotExists(array $dados)
    {
        try {
            DB::beginTransaction();

            foreach ($dados['message']['Participantes'] as $key => $value) {
                $cgm = $this->findCgmByCpfService->execute($value['CNPJ']);

                if (empty($cgm['data'])) {
                    $cgmData = [
                        'z01_nome'              => substr($value['RazaoSocial'], 0, 40),
                        'z01_nomecomple'        => substr($value['RazaoSocial'], 0, 100),
                        'z01_cgccpf'            => !empty($value['CNPJ']) ? $value['CNPJ'] : (!empty($value['CPF']) ? $value['CPF'] : ''),
                        'z01_nomefanta'         => $value['NomeFantasia'],
                        'z01_ender'             => $value['Endereco'],
                        'z01_numero'            => $value['Numero'],
                        'z01_compl'             => $value['Complemento'],
                        'z01_bairro'            => $value['Bairro'],
                        'z01_telcel'            => $value['Telefone'],
                        'z01_email'             => $value['Email'],
                        'z01_cep'               => $value['CEP'],
                        'z01_munic'             => $value['Cidade'],
                        'z01_ibge'              => $value['CD_MUNICIPIO_IBGE'],
                        'z01_uf'                => $value['UF'],
                        'z01_obs'               => 'Importado via Portal de Compras Públicas',
                        'z01_naturezajuridica'  => 8885,
                    ];

                    $createCgm = $this->createCgmService->execute($cgmData);

                    $pcForne = $this->pcForneService->findFornecedor($createCgm['z01_numcgm']);

                    if (!$pcForne) {
                        $pcForne = $this->pcForneService->createFornecedor([
                            'pc60_numcgm' => $createCgm['z01_numcgm'],
                            'pc60_dtlanc' => date("Y-m-d", db_getsession('DB_datausu')),
                            'pc60_objsocial' => "Fornecedor criado de forma automática via Portal de Compras.",
                            'pc60_hora' => db_hora(),
                            'pc60_usuario' => db_getsession("DB_id_usuario"),
                            'pc60_orgaoreg' => "0",
                            'pc60_cnpjcpf' => $createCgm['z01_cgccpf'],
                            'pc60_uf' => $createCgm['z01_uf']
                        ]);
                    }

                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            throw new Exception("Erro ao criar Fornecedor: " . $e->getMessage(), 0, $e);
        }
    }
}
