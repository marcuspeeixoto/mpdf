<?php

namespace App\Repositories\Patrimonial\Licitacao\Sicom\Ano2026;

use Illuminate\Database\Capsule\Manager as DB;

class ArquivoPartlicRepository
{
    public function getDados($licitacoes)
    {
        $sql = "
            SELECT 
                DISTINCT '10' AS tipoRegistro,
                infocomplementaresinstit.si09_codorgaotce AS codOrgaoResp,
                (
                    SELECT 
                        CASE
                            WHEN o41_subunidade != 0 OR NOT NULL THEN 
                                LPAD(
                                    (CASE 
                                        WHEN o40_codtri = '0' OR NULL THEN o40_orgao::varchar 
                                        ELSE o40_codtri 
                                    END), 2, '0'
                                ) ||
                                LPAD(
                                    (CASE 
                                        WHEN o41_codtri = '0' OR NULL THEN o41_unidade::varchar 
                                        ELSE o41_codtri 
                                    END), 3, '0'
                                ) ||
                                LPAD(o41_subunidade::integer, 3, '0')
                            ELSE 
                                LPAD(
                                    (CASE 
                                        WHEN o40_codtri = '0' OR NULL THEN o40_orgao::varchar 
                                        ELSE o40_codtri 
                                    END), 2, '0'
                                ) ||
                                LPAD(
                                    (CASE 
                                        WHEN o41_codtri = '0' OR NULL THEN o41_unidade::varchar 
                                        ELSE o41_codtri 
                                    END), 3, '0'
                                )
                        END AS codunidadesub
                    FROM 
                        db_departorg
                        JOIN public.infocomplementares ON si08_instit = " . db_getsession("DB_instit") . "
                        JOIN orcunidade ON db01_orgao = o41_orgao AND db01_unidade = o41_unidade AND db01_anousu = o41_anousu
                        JOIN orcorgao ON o40_orgao = o41_orgao AND o40_anousu = o41_anousu
                    WHERE 
                        db01_coddepto = l20_codepartamento 
                        AND db01_anousu = EXTRACT(YEAR FROM l20_datacria)::INT
                    LIMIT 1
                ) AS codUnidadeSubResp,
                liclicita.l20_anousu AS exercicioLicitacao,
                liclicita.l20_edital AS nroProcessoLicitatorio,
                (
                    CASE LENGTH(cgm.z01_cgccpf)
                        WHEN 11 THEN 1
                        ELSE 2
                    END
                ) AS tipoDocumento,
                cgm.z01_cgccpf AS nroDocumento,
                manutencaolicitacao.manutlic_codunidsubanterior AS codunidsubant,
                infocomplementaresinstit.si09_codunidadesubunidade AS codUnidadeSubRespEstadual
            FROM 
                liclicita
                INNER JOIN pcorcamfornelic ON liclicita.l20_codigo = pcorcamfornelic.pc31_liclicita
                INNER JOIN pcorcamforne ON pcorcamfornelic.pc31_orcamforne = pcorcamforne.pc21_orcamforne
                INNER JOIN pcforne ON pcorcamforne.pc21_numcgm = pcforne.pc60_numcgm
                INNER JOIN cgm ON pcforne.pc60_numcgm = cgm.z01_numcgm
                INNER JOIN db_config ON liclicita.l20_instit = db_config.codigo
                LEFT JOIN public.infocomplementaresinstit ON db_config.codigo = public.infocomplementaresinstit.si09_instit
                INNER JOIN cflicita ON cflicita.l03_codigo = liclicita.l20_codtipocom
                INNER JOIN pctipocompratribunal ON cflicita.l03_pctipocompratribunal = pctipocompratribunal.l44_sequencial
                LEFT JOIN manutencaolicitacao ON manutencaolicitacao.manutlic_licitacao = liclicita.l20_codigo
          WHERE 
            db_config.codigo = " . db_getsession("DB_instit") . " 
            AND l03_pctipocompratribunal in (48,49,50,51,52,53,54,110) 
            AND (
                (l20_statusenviosicom = 1 and l20_licsituacao in (1,10,13) and l20_inversaofases in (1,2))
              OR (l20_statusenviosicom = 2 and l20_licsituacao in (1,13) and l20_inversaofases in (1,2))
              OR (l20_statusenviosicom = 2 and l20_licsituacao = 10 and l20_inversaofases = 1)
              OR (l20_statusenviosicom = 6 and l20_licsituacao in (0,1,10,13) and l20_inversaofases = 2)
            )
            AND l20_codigo in ($licitacoes)
        ";
        
        return DB::select($sql);
    }
}
