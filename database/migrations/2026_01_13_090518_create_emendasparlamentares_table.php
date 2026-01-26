<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmendasparlamentaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emendasparlamentares', function (Blueprint $table) {

            $table->increments('c04_codigo');
            $table->integer('c04_anoemenda');
            $table->text('c04_parlamentarproponente');
            $table->text('c04_identificacaoemenda');
            $table->string('c04_esfera', 20);
            $table->string('c04_tipoemenda', 20)->nullable();
            $table->string('c04_formarepasse', 35)->nullable();
            $table->integer('c04_funcao')->nullable();
            $table->integer('c04_subfuncao')->nullable();
            $table->string('c04_gruponatdespesa',35)->nullable();
            $table->text('c04_objetodespesa');
            $table->decimal('c04_valoralocado', 15, 2);
            $table->date('c04_datadisrecurso')->nullable();
            $table->integer('c04_contabancaria')->nullable();
            $table->date('c04_cronograma_inicio')->nullable();
            $table->date('c04_cronograma_fim')->nullable();
            $table->text('c04_orgaoentidadeexecutora');
            $table->text('c04_localidadebeneficiada');
            $table->integer('c04_recebedor')->nullable();
            $table->integer('c04_gestorresponsavel')->nullable();
            $table->string('c04_anuenciaprevsus', 20)->nullable();
            $table->string('c04_calamidadepublica', 5)->nullable();
            $table->integer('c04_convenio')->nullable();
            $table->unsignedBigInteger('c04_planotrabalho')->nullable();
            $table->string('c04_planotrabalho_nome', 255)->nullable();
            $table->unsignedBigInteger('c04_relatoriogestaorecursos')->nullable();
            $table->string('c04_relatoriogestaorecursos_nome', 255)->nullable();
            $table->integer('c04_instit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emendasparlamentares');
    }
}
