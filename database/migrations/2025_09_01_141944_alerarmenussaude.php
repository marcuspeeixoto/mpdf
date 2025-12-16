<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Alerarmenussaude extends Migration
{
    public function up(): void
    {
        DB::beginTransaction();

        DB::statement("
            update db_modulos
            set nome_modulo='Regulação', descr_modulo='Regulação', nome_manual='REG'
            where nome_modulo='TFD';
        ");

        DB::statement("
            update db_itensmenu
            set descricao = 'Pedidos',
                help='Pedidos de Procedimentos, Exames, TFD, Cirurgias e casa de apoio',
                desctec='Pedidos de Procedimentos, Exames, TFD, Cirurgias e casa de apoio'
            where descricao='Pedido de TFD';
        ");

        DB::statement("
            update db_itensmenu
            set descricao = 'Consulta de Pedidos',
                help='Relatorio de Pedidos',
                desctec='Relatorio de Pedidos'
            where descricao='Pedido TFD';
        ");

        DB::statement("
            update db_itensmenu
            set descricao = 'Pedidos Solicitados',
                help='Pedidos Solicitados',
                desctec='Pedidos Solicitados'
            where descricao='Consultas/Exames Solicitados';
        ");

        DB::statement("
            update db_itensmenu
            set funcao='web/regulacao/relatorio/pedidos'
            where desctec='Pedidos Solicitados';
        ");

        DB::commit();
    }

    public function down(): void
    {
        DB::beginTransaction();

        // Reversão aproximada (ajuste conforme necessidade real)
        DB::statement("
            update db_modulos
            set nome_modulo='TFD', descr_modulo='TFD', nome_manual=null
            where nome_modulo='Regulação';
        ");

        DB::statement("
            update db_itensmenu
            set descricao = 'Pedido de TFD',
                help=null,
                desctec=null
            where descricao='Pedidos';
        ");

        DB::statement("
            update db_itensmenu
            set descricao = 'Pedido TFD',
                help=null,
                desctec=null
            where descricao='Consulta de Pedidos';
        ");

        DB::statement("
            update db_itensmenu
            set descricao = 'Consultas/Exames Solicitados',
                help=null,
                desctec=null
            where descricao='Pedidos Solicitados';
        ");

        DB::statement("
            update db_itensmenu
            set funcao=null
            where desctec='Pedidos Solicitados';
        ");

        DB::commit();
    }
}
