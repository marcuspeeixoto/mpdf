<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OC24584 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('acordos.acordoleis', function (Blueprint $table) {
            $table->boolean('ac54_ativa')->default(true)->nullable(false);
        });

        DB::table('acordos.acordoleis')->insert([
            ['ac54_sequencial' => 101, 'ac54_descricao' => 'Lei 14.133/2021', 'ac54_ativa' => true],
            ['ac54_sequencial' => 102, 'ac54_descricao' => 'Lei 8.666/1993',  'ac54_ativa' => true],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
         DB::table('acordos.acordoleis')
            ->whereIn('ac54_sequencial', [101, 102])
            ->delete();

        Schema::table('acordos.acordoleis', function (Blueprint $table) {
            $table->dropColumn('ac54_ativa');
        });
    }
}
