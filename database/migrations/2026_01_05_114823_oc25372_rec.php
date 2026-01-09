<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc25372Rec extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("SELECT fc_putsession('DB_instit', '1')");

        $rec_caixa = DB::table('taborc')
            ->distinct()
            ->select([
                'k02_codigo',
                DB::raw('rec2026.o70_anousu as k02_anousu'),
                DB::raw('rec2026.o70_codrec as k02_codrec'),
                'o57_fonte as k02_estorc',
            ])

            // join orcreceita rec2025
            ->join('orcreceita as rec2025', function ($join) {
                $join->on('k02_codrec', '=', 'rec2025.o70_codrec')
                    ->on('k02_anousu', '=', 'rec2025.o70_anousu');
            })

            // join orcfontes
            ->join('orcfontes', function ($join) {
                $join->on('rec2025.o70_codfon', '=', 'orcfontes.o57_codfon')
                    ->where('orcfontes.o57_anousu', '=', 2026);
            })

            // join orcreceita rec2026
            ->join('orcreceita as rec2026', function ($join) {
                $join->on('rec2026.o70_codfon', '=', 'rec2025.o70_codfon')
                    ->where('rec2026.o70_anousu', '=', 2026);
            })

            // where
            ->where('k02_anousu', 2025)
            ->where('orcfontes.o57_anousu', 2026)
            ->where('k02_estorc', 'like', '4132101%')

            ->get();

        foreach ($rec_caixa as $item) {
                $taborcExiste = \DB::table('taborc')
                    ->where('k02_codigo', '=', $item->k02_codigo)
                    ->where('k02_anousu', '=', $item->k02_anousu)
                    ->where('k02_codrec', '=', $item->k02_codrec)
                    ->where('k02_estorc', '=', $item->k02_estorc)
                    ->exists();

                $orcReceitaExiste = \DB::table('orcreceita')
                    ->selectRaw('orcreceita.*')
                    ->join('orcfontes', function ($join) {
                        $join->on('o57_codfon', '=', 'o70_codfon');
                    })
                    ->where('o70_anousu', '=', $item->k02_anousu)
                    ->where('o57_anousu', '=', $item->k02_anousu)
                    ->where('o57_fonte', '=', $item->k02_estorc)
                    ->exists();

                if (!$taborcExiste && $orcReceitaExiste) {

                    \DB::table('taborc')
                        ->insert([
                            'k02_codigo' => $item->k02_codigo,
                            'k02_anousu' => $item->k02_anousu,
                            'k02_codrec' => $item->k02_codrec,
                            'k02_estorc' => $item->k02_estorc,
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
        //
    }
}
