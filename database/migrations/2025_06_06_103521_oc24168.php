<?php

use App\Support\Database\InsertMenu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Oc24168 extends Migration
{
    use InsertMenu;

    private const SEQUENCIAL = 111;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('db_estrutura')
        ->insert([
            'db77_codestrut' => self::SEQUENCIAL,
            'db77_estrut' => '000',
            'db77_descr' => 'NÃO SE APLICA',
            'db77_permitesintetico' => false
        ]);

        DB::table('orcparametro')
        ->where('o50_anousu', '>=', 2025)
        ->update([
            'o50_estruturacp' => self::SEQUENCIAL
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $sequencial = DB::table('db_estrutura')
        ->where('db77_estrut', '00000000')
        ->select('db77_codestrut')
        ->first();
        
        DB::table('orcparametro')
        ->where('o50_anousu', '>=', 2025)
        ->update([
            'o50_estruturacp' => $sequencial->db77_codestrut ?? 5
        ]);

        DB::table('db_estrutura')
        ->where('db77_codestrut', self::SEQUENCIAL)
        ->delete();
    }
}
