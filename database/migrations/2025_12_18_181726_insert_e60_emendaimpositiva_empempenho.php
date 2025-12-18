<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InsertE60EmendaimpositivaEmpempenho extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
    {
        Schema::table('empempenho', function (Blueprint $table) {
            $table->boolean('e60_emendaimpositiva')
                ->default(0);
        });
    }

   public function down(): void
    {
        Schema::table('empempenho', function (Blueprint $table) {
            $table->dropColumn('e60_emendaimpositiva');
        });
    }
}
