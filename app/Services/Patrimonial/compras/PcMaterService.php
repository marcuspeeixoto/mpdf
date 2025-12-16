<?php
namespace App\Services\Patrimonial\compras;
use Illuminate\Support\Facades\DB;


class PcMaterService
{

    public function verificaVinculoPcmater(int $pc01_codmater, int $nova_unid): array
    {

        $sql = "
            SELECT 
                EXISTS (
                    SELECT 1 
                    FROM solicitempcmater 
                    JOIN solicitem ON solicitem.pc11_codigo = solicitempcmater.pc16_solicitem
                    WHERE solicitempcmater.pc16_codmater = :codMater
                ) AS tem_solicitacao,

                EXISTS (
                    SELECT 1 
                    FROM liclicitem
                    JOIN pcprocitem ON liclicitem.l21_codpcprocitem = pcprocitem.pc81_codprocitem
                    JOIN solicitem ON solicitem.pc11_codigo = pcprocitem.pc81_solicitem
                    JOIN solicitempcmater ON solicitempcmater.pc16_solicitem = solicitem.pc11_codigo
                    WHERE solicitempcmater.pc16_codmater = :codMater
                ) AS tem_licitacao,

                EXISTS (
                    SELECT 1 
                    FROM acordoitem
                    JOIN acordoposicao ON acordoposicao.ac26_sequencial = acordoitem.ac20_acordoposicao
                    JOIN acordo ON acordo.ac16_sequencial = acordoposicao.ac26_acordo
                    WHERE acordoitem.ac20_pcmater = :codMater
                ) AS tem_contrato,

                EXISTS (
                    SELECT 1 
                    FROM empautitem 
                    WHERE e55_item = :codMater
                ) AS tem_autorizacao
        ";

        $result = DB::selectOne($sql, ['codMater' => $pc01_codmater]);

        return [
            'tem_solicitacao'  => (bool) $result->tem_solicitacao,
            'tem_licitacao'    => (bool) $result->tem_licitacao,
            'tem_contrato'     => (bool) $result->tem_contrato,
            'tem_autorizacao'  => (bool) $result->tem_autorizacao,
        ];
    }

    public function updateUnuidadesPcmater(int $pc01_codmater, int $pc01_unid, string $m61_descr): void
{

    DB::update("
        UPDATE historicomaterial 
        SET db150_codunid = ? 
        WHERE db150_pcmater = ?", [$pc01_unid, $pc01_codmater]);

    DB::update("
        UPDATE acordoitem 
        SET ac20_matunid = ? 
        WHERE ac20_pcmater = ?", [$pc01_unid, $pc01_codmater]);

    DB::update("
        UPDATE solicitemunid 
        SET pc17_unid = ? 
        WHERE pc17_codigo IN (
            SELECT pc17_codigo 
            FROM solicitemunid 
            INNER JOIN solicitem ON pc17_codigo = pc11_codigo
            INNER JOIN solicitempcmater ON pc16_solicitem = pc11_codigo
            WHERE pc16_codmater = ?
        )
    ", [$pc01_unid, $pc01_codmater]);

    DB::update("
        UPDATE itemprecoreferencia
        SET si02_codunidadeitem = ?
        WHERE si02_coditem = ?", [$pc01_unid, $pc01_codmater]);

    
    DB::update("
        UPDATE pcpcitem
        SET mpc02_un = ?
        WHERE mpc02_codmater = ?", [$pc01_unid, $pc01_codmater]);

    DB::update("
        UPDATE itensregpreco
        SET si07_codunidade = ?
        WHERE si07_item = ?", [$pc01_unid, $pc01_codmater]);

        $m61_descr_utf8 = mb_convert_encoding(
        $m61_descr,
        'UTF-8',
        mb_detect_encoding($m61_descr, 'UTF-8, ISO-8859-1', true)
        );

        DB::update("
            UPDATE licataregitem
            SET l222_unidade = ?
            WHERE l222_item = ?",
            [$m61_descr_utf8, $pc01_codmater]
        );
    
        DB::update("
        UPDATE empautitem
        SET e55_unid = ?
        WHERE e55_item = ?
        AND NOT EXISTS (
            SELECT 1
            FROM empempaut
            INNER JOIN empautoriza ON e61_autori = e54_autori
            WHERE e55_autori = e54_autori
        )
    ", [$pc01_unid, $pc01_codmater]);
}
}
