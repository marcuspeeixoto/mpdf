<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MigrateEmendasToEmendasparlamentaresrecebimentos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::transaction(function () {

            $exists = DB::selectOne("
                SELECT 1
                FROM information_schema.tables
                WHERE table_schema = 'recursoshumanos'
                AND table_name = 'emendasparlamentares'
            ");

            if ($exists) {
                DB::statement("
                    ALTER TABLE recursoshumanos.emendasparlamentares
                    SET SCHEMA public
                ");
            }

            $emendas = DB::table('public.emendasparlamentares')->get();

            foreach ($emendas as $emenda) {

                // Evita duplicar recebimentos
                $existe = DB::table('public.emendasparlamentaresrecebimentos')
                    ->where('c05_codigoemenda', $emenda->c04_codigo)
                    ->exists();

                if ($existe) {
                    continue;
                }

                if (!$emenda->c04_datadisrecurso) {
                    continue;
                }

                DB::table('public.emendasparlamentaresrecebimentos')->insert([
                    'c05_codigoemenda'         => $emenda->c04_codigo,
                    'c05_valorrecebido'        => $emenda->c04_valoralocado,
                    'c05_datadisponibilizacao' => $emenda->c04_datadisrecurso,
                    'c05_instit'               => $emenda->c04_instit,
                    'created_at'               => now(),
                    'updated_at'               => now(),
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('emendasparlamentaresrecebimentos', function (Blueprint $table) {
            //
        });
    }
}
