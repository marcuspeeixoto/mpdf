<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class Oc25451 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('inssirf')
            ->where('r33_anousu', 2026)
            ->where('r33_mesusu', 1)
            ->where('r33_codtab', 1)
            ->where('r33_inic', 0.1)
            ->where('r33_fim', 2428.8)
            ->where('r33_perc', 0.0)
            ->where('r33_deduzi', 0.0)
            ->where('r33_nome', '')
            ->where('r33_tipo', '')
            ->update([
                'r33_inic' => 0.01,
            ]);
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
            ->where('r33_inic', 0.01)
            ->where('r33_fim', 2428.8)
            ->where('r33_perc', 0.0)
            ->where('r33_deduzi', 0.0)
            ->where('r33_nome', '')
            ->where('r33_tipo', '')
            ->update([
                'r33_inic' => 0.1,
            ]);
    }
}
