<?php

use App\Support\Database\InsertMenu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Oc24670 extends Migration
{
    use InsertMenu;

    private const TABELA = 'empdiaria';
    private const COLUNA = 'e140_objetivo';

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(self::TABELA, function (Blueprint $table){
            $table->string(self::COLUNA, 2000)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(self::TABELA, function (Blueprint $table){
            $table->string(self::COLUNA, 500)->change();
        });
    }
}
