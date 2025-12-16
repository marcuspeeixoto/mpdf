<?php

namespace App\Repositories\Patrimonial\Licitacao\Sicom;

use Illuminate\Database\Capsule\Manager as DB;

class SicomLicitacaoRepository
{
    public function getProcessos($filtros)
    {

        $instituicao =  db_getsession("DB_instit");

        return DB::select("select distinct on (seq)
            seq,
            processo,
            modalidade,
            numeracao,
            objeto,
            adesao,
            status,
            codigoStatus,
            datareferencia,
            remessa
        from (

            -- Primeira consulta: Processos

            select
                l20_codigo as seq,
                (l20_edital || '/' || l20_anousu) AS processo,
                l03_descr as modalidade,
                l20_numero as numeracao,
                l20_objeto as objeto,
                'false' as adesao,
                l225_status as status,
                l20_statusenviosicom as codigostatus,
            CASE
                WHEN l20_statusenviosicom = 2 AND l20_licsituacao = 0 THEN '-'
                WHEN l20_statusenviosicom = 3 AND l20_licsituacao IN (0, 1) THEN '-'
                WHEN l20_licsituacao = 0 THEN to_char(l20_dtpublic, 'DD/MM/YYYY')
                WHEN l20_licsituacao = 1 THEN to_char(l11_data, 'DD/MM/YYYY')
                WHEN l20_licsituacao = 10 THEN to_char(l202_datahomologacao, 'DD/MM/YYYY')
                WHEN l20_statusenviosicom = 1 AND l20_licsituacao = 13 THEN to_char((select l11_data from liclicitasituacao where l11_liclicita = l20_codigo and l11_licsituacao = 1 ORDER BY l11_data desc limit 1), 'DD/MM/YYYY')
                WHEN l20_statusenviosicom = 2 AND l20_licsituacao = 13 THEN to_char((select l11_data from liclicitasituacao where l11_liclicita = l20_codigo and l11_licsituacao = 1 ORDER BY l11_data desc limit 1), 'DD/MM/YYYY')
                WHEN l20_statusenviosicom = 6 THEN to_char((select l206_datahab from habilitacaoforn where l11_liclicita = l206_licitacao  ORDER BY l206_sequencial limit 1), 'DD/MM/YYYY')
                ELSE '-'
                END AS datareferencia,
                l227_remessa as remessa
            from
                liclicita
            inner join cflicita on
                l03_codigo = l20_codtipocom
            inner join liclicitasituacao on
                liclicitasituacao.l11_liclicita = liclicita.l20_codigo
                and l11_licsituacao = l20_licsituacao
            left join statusenviosicom on
                l225_sequencial = l20_statusenviosicom
            left join homologacaoadjudica on
                l202_licitacao = l20_codigo and l202_datahomologacao is not null
            left join remessasicom on
                l227_licitacao = l20_codigo
            where
                l20_instit = $instituicao and l03_pctipocompratribunal in (48,49,50,51,52,53,54,110) and l20_statusenviosicom != 5
                and (
                    l20_anousu >= 2025
                    or (l20_licsituacao = 0 and (l20_dtpublic > '31-12-2024' and l20_dtpublic is not null))
                    or (l20_licsituacao = 1 and l11_data > '31-12-2024')
                    or (l20_licsituacao = 10 and l202_datahomologacao > '31-12-2024')
                )

            union all

            -- Segunda consulta: Dispensas

            select
                l20_codigo as seq,
                (l20_edital || '/' || l20_anousu) AS processo,
                l03_descr as modalidade,
                l20_numero as numeracao,
                l20_objeto as objeto,
                'false' as adesao,
                l225_status as status,
                l20_statusenviosicom as codigostatus,
                CASE
                    WHEN l20_dtpubratificacao IS NULL THEN '-'
                    ELSE to_char(l20_dtpubratificacao, 'DD/MM/YYYY')
                END AS datareferencia,
                l227_remessa as remessa
            from
                liclicita
            inner join cflicita on
                l03_codigo = l20_codtipocom
            left join statusenviosicom on
                l225_sequencial = l20_statusenviosicom
            left join remessasicom on
                l227_licitacao = l20_codigo
            where
                ( l20_dispensaporvalor = 'f' OR l20_dispensaporvalor IS NULL) and l20_instit = $instituicao and l03_pctipocompratribunal in (100, 101, 102, 103) and l20_statusenviosicom != 5
                and (
                    l20_anousu >= 2025
                    or l20_dtpubratificacao > '31-12-2024'
                ) and l20_licsituacao = 10

            union all

            -- Terceira consulta: Adesões

            select
                si06_sequencial as seq,
                (si06_numeroadm || '/' || si06_anomodadm) AS processo,
                'ADESÃO DE REGISTRO DE PREÇO' as modalidade,
                si06_nummodadm as numeracao,
                si06_objetoadesao as objeto,
                'true' as adesao,
                l225_status as status,
                si06_statusenviosicom as codigostatus,
                CASE
                    WHEN si06_dataadesao IS NULL THEN '-'
                    ELSE to_char(si06_dataadesao, 'DD/MM/YYYY')
                END AS datareferencia,
                l227_remessa as remessa
            from
                adesaoregprecos
            left join statusenviosicom on
                l225_sequencial = si06_statusenviosicom
           left join remessasicom on
                l227_adesao = si06_sequencial
            where si06_instit = $instituicao and si06_statusenviosicom != 5 and
                (si06_anomodadm >= 2025
                or si06_dataadesao > '31-12-2024')
        ) as processos where datareferencia is not null;");
    }

    public function getRemessa($codigoRemessa){

        $instituicao =  db_getsession("DB_instit");

         return DB::table('remessasicom')
            ->selectRaw("
                DISTINCT ON (
                    case 
                        when l227_licitacao is not null then l20_numero 
                        when l227_adesao is not null then si06_nummodadm
                        else null
                    end
                )
                l227_remessa as remessa,
                to_char(l227_dataenvio, 'DD/MM/YYYY') as dataenvio,
                db_usuarios.nome as usuario,
                case 
                    when l227_licitacao is not null then (l20_edital || '/' || l20_anousu) 
                    when l227_adesao is not null then (si06_numeroadm || '/' || si06_anomodadm)
                    else ''
                end as processo,
                case 
                    when l227_licitacao is not null then l03_descr 
                    when l227_adesao is not null then 'Adesão de registros de preços'
                    else ''
                end as modalidade,
                case 
                    when l227_licitacao is not null then l20_objeto 
                    when l227_adesao is not null then si06_objetoadesao
                    else ''
                end as objeto,
                case 
                    when l227_licitacao is not null then l20_numero 
                    when l227_adesao is not null then si06_nummodadm
                    else null
                end as numeracao,
                case 
                    when l03_pctipocompratribunal in (100,101,102,103) then 'Envio Completo' 
                    when l03_pctipocompratribunal is null then 'Envio Completo'
                    when l03_pctipocompratribunal in (48,49,50,51,52,53,54,110) and l20_statusenviosicom = 2 then 'Abertura Enviada' 
                    when l03_pctipocompratribunal in (48,49,50,51,52,53,54,110) and l20_statusenviosicom = 3 then 'Julgamento Enviado' 
                    when l03_pctipocompratribunal in (48,49,50,51,52,53,54,110) and l20_statusenviosicom = 5 then 'Envio Completo' 
                    else ''
                end as faseenviada
            ")
            ->leftJoin('db_usuarios', 'db_usuarios.id_usuario', '=', 'remessasicom.l227_usuario')
            ->leftJoin('liclicita', 'liclicita.l20_codigo', '=', 'remessasicom.l227_licitacao')
            ->leftJoin('cflicita', 'cflicita.l03_codigo', '=', 'liclicita.l20_codtipocom')
            ->leftJoin('adesaoregprecos', 'adesaoregprecos.si06_sequencial', '=', 'remessasicom.l227_adesao')
            ->where('remessasicom.l227_remessa', $codigoRemessa)
            ->where('remessasicom.l227_instit', $instituicao)
            ->get();        
    }

    public function getRemessas($dataInicial,$dataFinal){

        $instituicao =  db_getsession("DB_instit");

        return DB::select("
            SELECT DISTINCT ON (l227_remessa, COALESCE(l227_licitacao, -1), COALESCE(l227_adesao, -1))
            l227_remessa as remessa,
            TO_CHAR(l227_dataenvio, 'DD/MM/YYYY') AS dataenvio,
            nome AS usuario,
            CASE 
                WHEN l227_licitacao IS NOT NULL THEN (l20_edital || '/' || l20_anousu) 
                WHEN l227_adesao IS NOT NULL THEN (si06_numeroadm || '/' || si06_anomodadm)
                ELSE ''
            END AS processo,
            CASE 
                WHEN l227_licitacao IS NOT NULL THEN l03_descr 
                WHEN l227_adesao IS NOT NULL THEN 'Adesão de registros de preços'
                ELSE ''
            END AS modalidade,
            CASE 
                WHEN l227_licitacao IS NOT NULL THEN l20_objeto 
                WHEN l227_adesao IS NOT NULL THEN si06_objetoadesao
                ELSE ''
            END AS objeto,
            CASE 
                WHEN l227_licitacao is not null then l20_numero 
                WHEN l227_adesao is not null then si06_nummodadm
                else null
                end as numeracao,
            CASE 
                WHEN l227_arquivo = 7 THEN 'Abertura Enviada' 
                WHEN l227_arquivo = 8 THEN 'Julgamento Enviado' 
                WHEN l227_arquivo = 9 THEN 'Envio Completo' 
                WHEN l227_arquivo = 10 THEN 'Envio Completo' 
                WHEN l227_arquivo = 11 THEN 'Envio Completo' 
                ELSE ''
            END AS faseenviada
            FROM remessasicom
            LEFT JOIN db_usuarios ON id_usuario = l227_usuario
            LEFT JOIN liclicita ON l20_codigo = l227_licitacao
            LEFT JOIN cflicita ON l03_codigo = l20_codtipocom
            LEFT JOIN adesaoregprecos ON si06_sequencial = l227_adesao
            WHERE l227_dataenvio BETWEEN ? AND ?
            AND l227_arquivo IN (7,8,9,10,11)
            AND l227_instit = ?
            ORDER BY 
            l227_remessa,
            COALESCE(l227_licitacao, -1),
            COALESCE(l227_adesao, -1),
            l227_arquivo DESC
        ", [$dataInicial, $dataFinal,$instituicao]);

    }
}
