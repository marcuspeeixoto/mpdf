<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class InsertDataJulgfornelicstatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $data = [
            ['l37_label' => 'Normal', 'l37_desc' => 'Aberto à disputa regular dos itens, conforme as normas'],
            ['l37_label' => 'Desclassificado para todos os itens', 'l37_desc' => 'Fora da disputa e perde itens vencidos para o próximo habilitado'],
            ['l37_label' => 'Inabilitado para todos os itens', 'l37_desc' => 'Não pode ofertar nem vencer; itens vão para o próximo apto'],
        ];

        foreach ($data as &$item) {
            $item['l37_label'] = mb_convert_encoding($item['l37_label'], 'UTF-8', 'ISO-8859-1');
            $item['l37_desc'] = mb_convert_encoding($item['l37_desc'], 'UTF-8', 'ISO-8859-1');
        }

        DB::table('licitacao.julgfornelicstatus')->insert($data);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('licitacao.julgfornelicstatus')->whereIn('l37_label', [
            mb_convert_encoding('Normal', 'UTF-8', 'ISO-8859-1'),
            mb_convert_encoding('Desclassificado para todos os itens', 'UTF-8', 'ISO-8859-1'),
            mb_convert_encoding('Inabilitado para todos os itens', 'UTF-8', 'ISO-8859-1')
        ])->delete();
    }
}
