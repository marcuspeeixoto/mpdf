<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::transaction(function () {
            
            // 1. Adicionar campos na tabela db_config
            DB::statement("ALTER TABLE configuracoes.db_config ADD COLUMN IF NOT EXISTS trib_transfdebitosentrecgm varchar(255) NULL");
            DB::statement("ALTER TABLE configuracoes.db_config ADD COLUMN IF NOT EXISTS trib_excluirpgtoparcial varchar(255) NULL");
            DB::statement("ALTER TABLE configuracoes.db_config ADD COLUMN IF NOT EXISTS trib_cancelabaixabanco varchar(255) NULL");
            DB::statement("ALTER TABLE configuracoes.db_config ADD COLUMN IF NOT EXISTS trib_retornaparcelamentos varchar(255) NULL");

            // 2. Acertar o sequencial
            DB::statement("SELECT setval('configuracoes.db_syscampo_codcam_seq', (SELECT max(codcam) FROM configuracoes.db_syscampo))");

            // 3. Incluir dados na db_syscampo (Removido acentos para evitar erro de encoding)
            $campos = [
                ['trib_transfdebitosentrecgm', 'Codigo dos usuarios habilitados a usar a rotina: Transferencia de Debitos entre CGM', 'Usuarios habilitados: Transfer.Debitos entre CGM', 'Usuarios: Transf.de Debitos entre CGM'],
                ['trib_cancelabaixabanco', 'Codigo dos usuarios habilitados a usar a rotina: Cancela Baixa Banco', 'Usuarios habilitados: Cancela Baixa Banco', 'Usuarios: Cancela Baixa Banco'],
                ['trib_excluirpgtoparcial', 'Codigo dos usuarios habilitados a usar a rotina: Exclui Pgto Parcial', 'Usuarios habilitados: Exclui Pgto Parcial', 'Usuarios: Exclui Pgto Parcial'],
                ['trib_retornaparcelamentos', 'Codigo dos usuarios habilitados a usar a rotina: Retorna Parcelamentos', 'Usuarios habilitados: Retorna Parcelamentos', 'Usuarios: Retorna Parcelamentos'],
            ];

            foreach ($campos as $campo) {
                $existe = DB::table('configuracoes.db_syscampo')->where('nomecam', $campo[0])->exists();
                
                if (!$existe) {
                    DB::table('configuracoes.db_syscampo')->insert([
                        'codcam'       => DB::raw("nextval('configuracoes.db_syscampo_codcam_seq')"),
                        'nomecam'      => $campo[0],
                        'conteudo'     => 'varchar(255)',
                        'descricao'    => $campo[1],
                        'valorinicial' => '',
                        'rotulo'       => $campo[2],
                        'tamanho'      => 255,
                        'nulo'         => 't',
                        'maiusculo'    => 'f',
                        'autocompl'    => 'f',
                        'aceitatipo'   => 0,
                        'tipoobj'      => 'text',
                        'rotulorel'    => $campo[3]
                    ]);
                }
            }

            // 4. Incluir dados na db_sysarqcamp
            DB::statement("
                INSERT INTO configuracoes.db_sysarqcamp (codarq, codcam, seqarq, codsequencia)
                SELECT 83, codcam, 
                (SELECT coalesce(max(seqarq), 0) FROM configuracoes.db_sysarqcamp WHERE codarq = 83) + row_number() OVER (ORDER BY codcam), 0
                FROM configuracoes.db_syscampo 
                WHERE nomecam IN ('trib_transfdebitosentrecgm', 'trib_cancelabaixabanco', 'trib_excluirpgtoparcial', 'trib_retornaparcelamentos')
                AND codcam NOT IN (SELECT codcam FROM configuracoes.db_sysarqcamp WHERE codarq = 83)
            ");
        });
    }

    public function down()
    {
        DB::transaction(function () {
            $nomesCampos = ['trib_transfdebitosentrecgm', 'trib_excluirpgtoparcial', 'trib_cancelabaixabanco', 'trib_retornaparcelamentos'];

            DB::table('configuracoes.db_sysarqcamp')
                ->whereIn('codcam', function($query) use ($nomesCampos) {
                    $query->select('codcam')->from('configuracoes.db_syscampo')->whereIn('nomecam', $nomesCampos);
                })->delete();

            DB::table('configuracoes.db_syscampo')->whereIn('nomecam', $nomesCampos)->delete();

            DB::statement("ALTER TABLE configuracoes.db_config DROP COLUMN IF EXISTS trib_transfdebitosentrecgm");
            DB::statement("ALTER TABLE configuracoes.db_config DROP COLUMN IF EXISTS trib_excluirpgtoparcial");
            DB::statement("ALTER TABLE configuracoes.db_config DROP COLUMN IF EXISTS trib_cancelabaixabanco");
            DB::statement("ALTER TABLE configuracoes.db_config DROP COLUMN IF EXISTS trib_retornaparcelamentos");
        });
    }
};