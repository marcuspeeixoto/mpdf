le<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnHistoricoManutencao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasColumn('benshistoricocalculo', 't57_bemmanutencao')) {
            Schema::table('benshistoricocalculo', function (Blueprint $table) {
                $table->foreignId('t57_bemmanutencao')
                    ->nullable()
                    ->references('t98_sequencial')
                    ->on('bemmanutencao')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('benshistoricocalculo', 't57_bemmanutencao')) {
            Schema::table('benshistoricocalculo', function (Blueprint $table) {
                $table->dropForeign(['t57_bemmanutencao']);
                $table->dropColumn('t57_bemmanutencao');
            });
        }
    }
}
