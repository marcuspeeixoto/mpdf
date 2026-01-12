<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class Oc25448 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $exists = DB::table('inssirf')
            ->where('r33_mesusu', 1)
            ->where('r33_anousu', 2026)
            ->where('r33_inic', '<>', 0.1)
            ->where('r33_fim', '<>', 2428.8)
            ->exists();

        if ($exists) {
            $sequencial = DB::selectOne("SELECT nextval('inssirf_r33_codigo_seq') as seq")->seq;

            DB::table('inssirf')->insert([
                'r33_codigo' => $sequencial,
                'r33_anousu' => 2026,
                'r33_mesusu' => 1,
                'r33_codtab' => 1,
                'r33_inic' => 0.1,
                'r33_fim' => 2428.8,
                'r33_perc' => 0.0,
                'r33_deduzi' => 0.0,
                'r33_nome' => '',
                'r33_tipo' => '',
                'r33_instit' => 1,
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
        DB::table('inssirf')
            ->where('r33_anousu', 2026)
            ->where('r33_mesusu', 1)
            ->where('r33_codtab', 1)
            ->where('r33_instit', 1)
            ->where('r33_inic', 0.1)
            ->where('r33_fim', 2428.8)
            ->where('r33_perc', 0.0)
            ->where('r33_deduzi', 0.0)
            ->where('r33_nome', '')
            ->where('r33_tipo', '')
            ->delete();
    }
}
