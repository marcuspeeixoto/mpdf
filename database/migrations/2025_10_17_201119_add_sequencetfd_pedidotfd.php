<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSequencetfdPedidotfd extends Migration
{
    public function up(): void
    {
        // Cria a sequência (caso não exista)
        DB::statement("
            DO $$
            BEGIN
                IF NOT EXISTS (
                    SELECT 1 FROM pg_class c
                    JOIN pg_namespace n ON n.oid = c.relnamespace
                    WHERE c.relkind = 'S'
                      AND n.nspname = 'tfd'
                      AND c.relname = 'tfd_pedidotfd_tf01_i_codigo_seq'
                ) THEN
                    CREATE SEQUENCE tfd.tfd_pedidotfd_tf01_i_codigo_seq
                        START WITH 1
                        INCREMENT BY 1
                        OWNED BY tfd.tfd_pedidotfd.tf01_i_codigo;
                END IF;
            END
            $$;
        ");

        // Vincula a sequência à coluna tf01_i_codigo
        DB::statement("
            ALTER TABLE tfd.tfd_pedidotfd
            ALTER COLUMN tf01_i_codigo
            SET DEFAULT nextval('tfd.tfd_pedidotfd_tf01_i_codigo_seq');
        ");
    }

    public function down(): void
    {
        // Remove o default e a sequência (reversão)
        DB::statement("
            ALTER TABLE tfd.tfd_pedidotfd
            ALTER COLUMN tf01_i_codigo DROP DEFAULT;
        ");

        DB::statement("
            DROP SEQUENCE IF EXISTS tfd.tfd_pedidotfd_tf01_i_codigo_seq;
        ");
    }
}
