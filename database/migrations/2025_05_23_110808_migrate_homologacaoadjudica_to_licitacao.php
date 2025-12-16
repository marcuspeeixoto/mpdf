<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MigrateHomologacaoadjudicaToLicitacao extends Migration
{
    public function up()
    {

        // Verifica se a tabela existe no schema licitacao
        $tabelaLicitacao = DB::selectOne("SELECT to_regclass('licitacao.homologacaoadjudica') AS nome");
        // Verifica se a tabela existe no schema public
        $tabelaPublic = DB::selectOne("SELECT to_regclass('public.homologacaoadjudica') AS nome");

        if ($tabelaLicitacao && $tabelaLicitacao->nome && !$tabelaPublic) {
            // Tabela existe somente no licitacao, nada para mover, segue direto para o resto das alterações
            return;  // para a migration aqui, se quiser parar por completo ou continue as alterações abaixo
        }
        
        if (!$tabelaLicitacao || !$tabelaLicitacao->nome) {
            // Se não existir, verifica se a tabela public.homologacaoadjudica existe
            $tabelaPublic = DB::selectOne("SELECT to_regclass('public.homologacaoadjudica') AS nome");
            
            if ($tabelaPublic && $tabelaPublic->nome) {
                // Move a tabela public.homologacaoadjudica para o schema licitacao
                DB::statement("
                    ALTER TABLE public.homologacaoadjudica
                    SET SCHEMA licitacao;
                ");
            } else {
                // Se não existir em nenhum schema, opcionalmente lança exceção ou apenas retorna
                throw new Exception('Tabela homologacaoadjudica não encontrada em nenhum schema.');
            }
        }

        // Permitir NULL na coluna l202_datahomologacao (se existir)
        DB::statement("
            ALTER TABLE licitacao.homologacaoadjudica
            ALTER COLUMN l202_datahomologacao DROP NOT NULL;
        ");

        // Verifica se a coluna l202_datareferencia existe, se não, cria
        $checkColumn = DB::select("
            SELECT column_name 
            FROM information_schema.columns 
            WHERE table_schema = 'licitacao' 
              AND table_name = 'homologacaoadjudica' 
              AND column_name = 'l202_datareferencia'
        ");

        if (count($checkColumn) === 0) {
            DB::statement("
                ALTER TABLE licitacao.homologacaoadjudica
                ADD COLUMN l202_datareferencia DATE;
            ");
        }

        // Verifica existência das tabelas nos dois schemas
        $tabelaPublic = DB::selectOne("SELECT to_regclass('public.homologacaoadjudica') AS nome");
        $tabelaLicitacao = DB::selectOne("SELECT to_regclass('licitacao.homologacaoadjudica') AS nome");

        $existePublic = $tabelaPublic && $tabelaPublic->nome;
        $existeLicitacao = $tabelaLicitacao && $tabelaLicitacao->nome;

        if ($existePublic && $existeLicitacao) {
            // Move dados do public para licitacao
            DB::statement("
                INSERT INTO licitacao.homologacaoadjudica
                SELECT * FROM public.homologacaoadjudica
                ON CONFLICT DO NOTHING;
            ");

            // Remove a constraint antiga
            DB::statement('
                ALTER TABLE public.itenshomologacao 
                DROP CONSTRAINT IF EXISTS itenshomologacao_homologaadjudicacao_fk;
            ');
        
                // Cria a nova constraint apontando para licitacao.homologacaoadjudica
            DB::statement('
                ALTER TABLE public.itenshomologacao
                ADD CONSTRAINT itenshomologacao_homologaadjudicacao_fk
                FOREIGN KEY (l203_homologaadjudicacao)
                REFERENCES licitacao.homologacaoadjudica (l202_sequencial);
            ');

            // Após mover, pode remover a tabela do public (opcional)
            DB::statement("DROP TABLE IF EXISTS public.homologacaoadjudica;");
        } elseif ($existePublic) {
            // Se só existir no public, move a tabela inteira
            DB::statement("
                ALTER TABLE public.homologacaoadjudica 
                SET SCHEMA licitacao;
            ");
        }
    }

    public function down()
    {
        // Rollback: move a tabela de volta para o schema public, se existir no licitacao
        $tabelaLicitacao = DB::selectOne("SELECT to_regclass('licitacao.homologacaoadjudica') AS nome");

        if ($tabelaLicitacao && $tabelaLicitacao->nome) {
            DB::statement("
                ALTER TABLE licitacao.homologacaoadjudica 
                SET SCHEMA public;
            ");
        }
    }
}
