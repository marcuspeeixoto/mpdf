<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OC25264FieldsToAddOrctiporecTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $jsonPath = base_path('database/migrations/2025_12_08_083608_oc25264_orctiporec.json');
        $jsonDados = file_get_contents($jsonPath);
        
        $dados = json_decode($jsonDados);
        
        if ($dados === null && json_last_error() !== JSON_ERROR_NONE) {
            echo "Erro ao decodificar JSON: " . json_last_error_msg();
            return;
        }
        
        foreach ($dados->fontes as $fonte) {
        
            // ?? Busca pr�ximo ID
            $db121_sequencial = DB::selectOne("SELECT nextval('db_estruturavalor_db121_sequencial_seq')")->nextval ?? null;
        
            $db121_db_estrutura        = 5;
            $db121_estrutural          = $fonte->FonteEcidade;
            $db121_descricao           = $fonte->DESCRICAO;
            $db121_estruturavalorpai   = 0;
            $db121_nivel               = 1;
            $db121_tipoconta           = 1;
        
            // ?? Verifica se j� existe na db_estruturavalor
            $checkInsert = DB::table('db_estruturavalor')
                ->where('db121_estrutural', $fonte->FonteEcidade)
                ->exists();
        
            if (!$checkInsert) {
                DB::table('db_estruturavalor')->insert([
                    'db121_sequencial'        => $db121_sequencial,
                    'db121_db_estrutura'      => $db121_db_estrutura,
                    'db121_estrutural'        => $db121_estrutural,
                    'db121_descricao'         => $db121_descricao,
                    'db121_estruturavalorpai' => $db121_estruturavalorpai,
                    'db121_nivel'             => $db121_nivel,
                    'db121_tipoconta'         => $db121_tipoconta,
                ]);
            }
        
            // ?? Busca novamente o registro inserido
            $checkInsert2 = DB::table('db_estruturavalor')
                ->where('db121_estrutural', $fonte->FonteEcidade)
                ->first();
        
            // ?? Verifica se j� existe na orctiporec
            $checkFonte = DB::table('orctiporec')
                ->where('o15_codigo', $fonte->FonteEcidade)
                ->exists();
        
            if ($checkInsert2 && !$checkFonte) {
        
                $o15_codigo             = intval($fonte->FonteEcidade);
                $o15_descr              = substr($fonte->DESCRICAO, 0, 59);
                $o15_codtri             = $fonte->FonteTCEMG;
                $o15_finali             = $fonte->FINALIDADE;
                $o15_tipo               = 2;
                $o15_db_estruturavalor  = DB::table('db_estruturavalor')
                    ->where('db121_estrutural', $fonte->FonteEcidade)
                    ->max('db121_sequencial');
                $o15_codstn             = null;
                $o15_codstnnovo         = intval($fonte->FonteSTN);
        
                DB::table('orctiporec')->insert([
                    'o15_codigo'            => $o15_codigo,
                    'o15_descr'             => $o15_descr,
                    'o15_codtri'            => $o15_codtri,
                    'o15_finali'            => $o15_finali,
                    'o15_tipo'              => $o15_tipo,
                    'o15_datalimite'        => null,
                    'o15_db_estruturavalor' => $o15_db_estruturavalor,
                    'o15_codstn'            => $o15_codstn,
                    'o15_codstnnovo'        => $o15_codstnnovo,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('add_orctiporec', function (Blueprint $table) {
            //
        });
    }
}
