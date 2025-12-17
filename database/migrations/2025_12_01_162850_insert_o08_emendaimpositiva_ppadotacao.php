<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InsertO08EmendaimpositivaPpadotacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
    {
        Schema::table('ppadotacao', function (Blueprint $table) {
            $table->boolean('o08_emendaimpositiva')
                ->default(0);
        });
    }

   public function down(): void
    {
        Schema::table('ppadotacao', function (Blueprint $table) {
            $table->dropColumn('o08_emendaimpositiva');
        });
    }
}
