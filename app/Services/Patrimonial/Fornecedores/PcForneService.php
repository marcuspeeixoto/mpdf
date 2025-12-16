<?php

namespace App\Services\Patrimonial\Fornecedores;

use App\Models\PcForne;
use App\Repositories\Patrimonial\Fornecedores\PcForneRepository;
use Illuminate\Support\Facades\DB;
use Exception;

class PcForneService
{
    /**
     * @var PcForneRepository
     */
    private $PcForneRepository;

    public function __construct()
    {
        $this->PcForneRepository = new PcForneRepository();
    }

    /**
     *
     * @param int $cgm
     * @return PcForne
     */

    public function get($cgm)
    {
        $PcForne = $this->PcForneRepository->get($cgm);

        return $PcForne;
    }


    /**
     *
     * @param array $aDados - dados
     * @return bool
     */

     public function cadastroAutomatico($aDados)
     {
 
         $rsCgm = DB::select("select * from cgm where z01_numcgm = {$aDados["pc60_numcgm"]}")[0];
 
         if($rsCgm->z01_cgccpf == "00000000000"){
             throw new Exception("Usuário: Erro ao cadastrar fornecedor. O CGM {$aDados["pc60_numcgm"]} não possui CPF válido preenchido.");
         }
 
         if($rsCgm->z01_cgccpf == ""){
             throw new Exception( "Usuário: Erro ao cadastrar fornecedor. O CGM {$aDados["pc60_numcgm"]} não possui CPF preenchido.");
         }
 
         $rsPcForne = $this->PcForneRepository->get($aDados["pc60_numcgm"]);
 
         if($rsPcForne){
             throw new Exception( "Usuário: Erro ao cadastrar fornecedor. Já existe fornecedor cadastrado para o CPF '{$rsCgm->z01_cgccpf}'. CGM cadastrado: '{$rsCgm->z01_numcgm}'. CPF: '{$rsCgm->z01_cgccpf}'");
         }
 
         $result = $this->PcForneRepository->cadastroAutomatico($aDados);
         return $result;
    }
 
    public function createFornecedor(array $data)
    {
        try {
            return PcForne::create($data);
        } catch (Exception $e) {
            throw new Exception("Erro ao criar Fornecedor: " . $e->getMessage(), 0, $e);
        }
    }
 
    public function findFornecedor($z01_numcgm)
    {
        try {
            return PcForne::where('pc60_numcgm', $z01_numcgm)->first();
        } catch (Exception $e) {
            throw new Exception("Erro ao encontrar Fornecedor: " . $e->getMessage(), 0, $e);
        }
    }
}
