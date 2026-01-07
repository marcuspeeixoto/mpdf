<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcordoresponsavelTable extends Migration
{
    public function up(): void
    {
        Schema::create('acordos.acordoresponsavel', function (Blueprint $table) {
            $table->id('ar101_codigo');
            $table->integer('ar101_acordo');
            $table->integer('ar101_responsavel');
            $table->integer('ar101_tipo');
            $table->date('ar101_datainicial');
            $table->date('ar101_datafinal');
            
            $table->foreign('ar101_acordo')->references('ac16_sequencial')->on('acordos.acordo');
            $table->foreign('ar101_responsavel')->references('z01_numcgm')->on('protocolo.cgm');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acordos.acordoresponsavel');
    }
};
