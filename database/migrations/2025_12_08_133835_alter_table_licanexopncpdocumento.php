<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableLicanexopncpdocumento extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE licanexopncpdocumento ADD COLUMN l216_anexo oid');+

        $valor = DB::table('tipoanexo')
                    ->where('l213_descricao', 'Termo de Revogação')
                    ->first();

        if (!$valor) {
            DB::table('tipoanexo')->insert([
                'l213_sequencial' => DB::raw('(select max(l213_sequencial)+1 from tipoanexo)'),
                'l213_descricao'       => 'Termo de Revogação'
            ]);
        }

        $valorAnulacao = DB::table('tipoanexo')
                    ->where('l213_descricao', 'Termo de Anulação')
                    ->first();

        if (!$valorAnulacao) {
            DB::table('tipoanexo')->insert([
                'l213_sequencial' => DB::raw('(select max(l213_sequencial)+1 from tipoanexo)'),
                'l213_descricao'       => 'Termo de Anulação'
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE licanexopncpdocumento DROP COLUMN l216_anexo');

        DB::table('tipoanexo')
            ->where('l213_descricao', 'Termo de Revogação')
            ->delete();

        DB::table('tipoanexo')
            ->where('l213_descricao', 'Termo de Anulação')
            ->delete();
    }
}
