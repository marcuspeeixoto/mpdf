<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmendasParlamentaresRecebimentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('public.emendasparlamentaresrecebimentos', function (Blueprint $table) {

            $table->increments('c05_codigo');

            $table->unsignedBigInteger('c05_codigoemenda');
            $table->decimal('c05_valorrecebido', 15, 2);
            $table->date('c05_datadisponibilizacao')->nullable();
            $table->unsignedInteger('c05_instit');
            $table->timestamps();

            $table->foreign('c05_codigoemenda')
                ->references('c04_codigo')
                ->on('emendasparlamentares')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('public.emendasparlamentaresrecebimentos');
    }
}
