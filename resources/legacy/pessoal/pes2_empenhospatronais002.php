<?php
/*
 *     E-cidade Software Publico para Gestao Municipal                
 *  Copyright (C) 2012  DBselller Servicos de Informatica             
 *                            www.dbseller.com.br                     
 *                         e-cidade@dbseller.com.br                   
 *                                                                    
 *  Este programa e software livre; voce pode redistribui-lo e/ou     
 *  modifica-lo sob os termos da Licenca Publica Geral GNU, conforme  
 *  publicada pela Free Software Foundation; tanto a versao 2 da      
 *  Licenca como (a seu criterio) qualquer versao mais nova.          
 *                                                                    
 *  Este programa e distribuido na expectativa de ser util, mas SEM   
 *  QUALQUER GARANTIA; sem mesmo a garantia implicita de              
 *  COMERCIALIZACAO ou de ADEQUACAO A QUALQUER PROPOSITO EM           
 *  PARTICULAR. Consulte a Licenca Publica Geral GNU para obter mais  
 *  detalhes.                                                         
 *                                                                    
 *  Voce deve ter recebido uma copia da Licenca Publica Geral GNU     
 *  junto com este programa; se nao, escreva para a Free Software     
 *  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA          
 *  02111-1307, USA.                                                  
 *  
 *  Copia da licenca no diretorio licenca/licenca_en.txt 
 *                                licenca/licenca_pt.txt 
 */
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("libs/db_utils.php");
include("dbforms/db_funcoes.php");
include("fpdf151/pdf.php");
include("libs/db_sql.php");
include("classes/db_relempenhospatronais_classe.php");
include("classes/db_basesr_classe.php");

$clbasesr = new cl_basesr;

$clrotulo = new rotulocampo;
$clrotulo->label('r06_codigo');
$clrotulo->label('r06_descr');
$clrotulo->label('r06_elemen');
$clrotulo->label('r06_pd');

const SALARIO_FAMILIA = "salarioFamilia";
const SALARIO_MATERNIDADE = "salarioMaternidade";

parse_str($HTTP_SERVER_VARS['QUERY_STRING']);
//db_postmemory($HTTP_SERVER_VARS,2);

db_inicio_transacao();
$clrelempenhospatronais = new cl_relempenhospatronais;
$clrelempenhospatronais->excluir(null, "rh170_tipo = '" . SALARIO_FAMILIA . "' AND rh170_usuario = " . db_getsession("DB_id_usuario") . " AND rh170_instit = " . db_getsession("DB_instit"));
$clrelempenhospatronais->excluir(null, "rh170_tipo = '" . SALARIO_MATERNIDADE . "' AND rh170_usuario = " . db_getsession("DB_id_usuario") . " AND rh170_instit = " . db_getsession("DB_instit"));

$arrSalarioFamilia = explode(",", $salarioFamilia);
foreach ($arrSalarioFamilia as $rubrica) {
  $clrelempenhospatronais->rh170_tipo = SALARIO_FAMILIA;
  $clrelempenhospatronais->rh170_rubric = $rubrica;
  $clrelempenhospatronais->rh170_instit = db_getsession("DB_instit");
  $clrelempenhospatronais->rh170_usuario = db_getsession("DB_id_usuario");
  $clrelempenhospatronais->incluir();
  if ($clrelempenhospatronais->erro_status == 0) {
    db_fim_transacao(true);
    db_redireciona('db_erros.php?fechar=true&db_erro=' . $clrelempenhospatronais->erro_banco);
  }
}

$arrSalarioMaternidade = explode(",", $salarioMaternidade);
foreach ($arrSalarioMaternidade as $rubrica) {
  $clrelempenhospatronais->rh170_tipo = SALARIO_MATERNIDADE;
  $clrelempenhospatronais->rh170_rubric = $rubrica;
  $clrelempenhospatronais->rh170_instit = db_getsession("DB_instit");
  $clrelempenhospatronais->rh170_usuario = db_getsession("DB_id_usuario");
  $clrelempenhospatronais->incluir();
  if ($clrelempenhospatronais->erro_status == 0) {
    db_fim_transacao(true);
    db_redireciona('db_erros.php?fechar=true&db_erro=' . $clrelempenhospatronais->erro_banco);
  }
}
db_fim_transacao(false);

$sql_in = $clbasesr->sql_query_file($ano, $mes, "B501", null, db_getsession("DB_instit"), "r09_rubric as salmaternidade");
$result_salmaternidade = db_query($sql_in);

$vir = "";
for ($i = 0; $i < pg_num_rows($result_salmaternidade); $i++) {
  $salmaternidade .= $vir . "'" . db_utils::fieldsMemory($result_salmaternidade, $i)->salmaternidade . "'";
  $vir = ",";
}
if (empty($salmaternidade))
  $salmaternidade = "''";

$sql_in = $clbasesr->sql_query_file($ano, $mes, "B502", null, db_getsession("DB_instit"), "r09_rubric as rubric_salmat13");
$result_salmaternidade13 = db_query($sql_in);
// db_criatabela($result_salmaternidade13);
// exit;
$vir = "";
for ($i = 0; $i < pg_num_rows($result_salmaternidade13); $i++) {
  $salmaternidade13 .= $vir . "'" . db_utils::fieldsMemory($result_salmaternidade13, $i)->rubric_salmat13 . "'";
  $vir = ",";
}
if (empty($salmaternidade13))
  $salmaternidade13 = "''";

$salarioFamilia = str_replace(',', "','", "'$salarioFamilia'");
$salarioMaternidade = str_replace(',', "','", "'$salarioMaternidade'");

$sql_prev1 = "select distinct r33_ppatro, coalesce(r33_aliqsuplprev, 0) as r33_aliqsuplprev, coalesce(r33_gilratajust, 0) as r33_gilratajust
        from inssirf 
        where r33_anousu = $ano 
          and r33_mesusu = $mes 
          and r33_codtab in ($selec)
          and r33_codtab > 2
          and r33_instit = " . db_getsession('DB_instit');

$res_prev1 = pg_query($sql_prev1);
if (pg_numrows($res_prev1) > 1) {
  db_redireciona('db_erros.php?fechar=true&db_erro=As previdência escolhidas possuem percentuais patronais diferentes. Verifique!');
} elseif (pg_numrows($res_prev1) > 0) {
  db_fieldsmemory($res_prev1, 0);
  $rub_base    = 'R992';
} else {
  $r33_ppatro = 8;
  $rub_base   = 'R991';
  $rub_ded    = '';
}

$sql_prev = "select distinct (cast(r33_codtab as integer)- 2) as r33_codtab,
              case when r33_codtab = 2 then 'FGTS' else r33_nome end as r33_nome
        from inssirf 
        where r33_anousu = $ano 
          and r33_mesusu = $mes 
          and r33_codtab in ($selec)
          and r33_codtab > 1
          and r33_instit = " . db_getsession('DB_instit');

$res_prev = pg_query($sql_prev);

$descr_prev = '';
$tab_prev   = '';
$virg       = '';
if (pg_numrows($res_prev) == 0) {
  db_redireciona('db_erros.php?fechar=true&db_erro=Problema na geração do relatório. Contate Suporte.');
} else {
  for ($xprev = 0; $xprev < pg_numrows($res_prev); $xprev++) {
    db_fieldsmemory($res_prev, $xprev);
    $descr_prev .= $virg . $r33_nome;
    $tab_prev   .= $virg . $r33_codtab;
    $virg = ', ';
  }
}
//echo '  descricao --> '.$descr_prev;
//db_criatabela($res_prev);exit;

if ($salario == 's') {
  $descr_arq = 'SALÁRIO';
  $sql = "

  select 
         rh26_orgao,
         o40_descr,
         rh26_unidade,
         o41_descr,
         rh25_projativ,
         o55_descr,
         rh25_recurso,
         o15_descr,
         sum(inss) as inss, 
         sum(salario_familia) as salario_familia, 
         sum(salario_maternidade) as salario_maternidade,
         sum(salmat) as salmat,
         sum(salmat13) as salmat13,
         suplementar
  from 
  (
  select 
         rh26_orgao,
         o41_descr,
         rh26_unidade,
         o40_descr,
         rh25_projativ,
         o55_descr,
         rh25_recurso,
         o15_descr,
         inss, 
         salario_familia, 
         salario_maternidade,
         salmat,
         salmat13,
         false as suplementar
  from 
  (
  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         rh02_tbprev,
         case when r14_rubric = '$rub_base' then r14_valor else 0 end as inss,
         case when r14_rubric in ({$salarioFamilia}) then r14_valor else 0 end as salario_familia,
         case when r14_rubric in ({$salarioMaternidade}) then r14_valor else 0 end as salario_maternidade,
         case when r14_rubric in ({$salmaternidade}) then r14_valor else 0 end as salmat,
         case when r14_rubric in ({$salmaternidade13}) then r14_valor else 0 end as salmat13
  from gerfsal 
       inner join rhpessoalmov on rh02_anousu = r14_anousu 
                              and rh02_mesusu = r14_mesusu 
                              and rh02_regist = r14_regist
                              and rh02_instit = r14_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm  
  where r14_anousu = $ano 
    and r14_mesusu = $mes
    and r14_instit = " . db_getsession("DB_instit") . "
    and r14_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "

  union all

  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         rh02_tbprev,
         case when r48_rubric = '$rub_base' then r48_valor else 0 end as inss,
         case when r48_rubric in ({$salarioFamilia}) then r48_valor else 0 end as salario_familia,
         case when r48_rubric in ({$salarioMaternidade}) then r48_valor else 0 end as salario_maternidade,
         case when r48_rubric in ({$salmaternidade}) then r48_valor else 0 end as salmat,
         case when r48_rubric in ({$salmaternidade13}) then r48_valor else 0 end as salmat13
  from gerfcom
       inner join rhpessoalmov on rh02_anousu = r48_anousu 
                              and rh02_mesusu = r48_mesusu 
                              and rh02_regist = r48_regist
                              and rh02_instit = r48_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm
  where r48_anousu = $ano
    and r48_mesusu = $mes
    and r48_instit = " . db_getsession("DB_instit") . "
    and r48_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "
                   
  union all

  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         rh02_tbprev,
         case when r20_rubric = '$rub_base' then r20_valor else 0 end as inss,
         case when r20_rubric in ({$salarioFamilia}) then r20_valor else 0 end as salario_familia,
         case when r20_rubric in ({$salarioMaternidade}) then r20_valor else 0 end as salario_maternidade,
         case when r20_rubric in ({$salmaternidade}) then r20_valor else 0 end as salmat,
         case when r20_rubric in ({$salmaternidade13}) then r20_valor else 0 end as salmat13
  from gerfres
       inner join rhpessoalmov on rh02_anousu = r20_anousu 
                              and rh02_mesusu = r20_mesusu 
                              and rh02_regist = r20_regist
                              and rh02_instit = r20_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm
  where r20_anousu = $ano
    and r20_mesusu = $mes
    and r20_instit = " . db_getsession("DB_instit") . "
    and r20_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "
                   
  ) as x
  left join rhlota on rh02_lota = r70_codigo
                  and r70_instit = " . db_getsession("DB_instit") . "
  left join (select distinct rh25_codigo,rh25_projativ, rh25_recurso from rhlotavinc where rh25_anousu = $ano ) as rhlotavinc on rh25_codigo = r70_codigo
  left  join rhlotaexe  on r70_codigo = rh26_codigo and rh26_anousu = $ano
  left  join orcprojativ on o55_anousu = $ano
                        and o55_projativ = rh25_projativ
  left  join orcorgao    on o40_orgao = rh26_orgao
                        and o40_anousu = $ano
                        and o40_instit = " . db_getsession("DB_instit") . "
  left join orcunidade   on o41_anousu = $ano
                        and o41_orgao = rh26_orgao
                        and o41_unidade = rh26_unidade
  left join orctiporec   on o15_codigo = rh25_recurso
    left join (
      select distinct r33_codtab, r33_codele, r33_codelesupl, r33_tiporegime
      from inssirf
      where r33_anousu = $ano and r33_mesusu = $mes and r33_instit = " . db_getsession("DB_instit") . " and r33_codtab > 2
    ) as y on x.rh02_tbprev = y.r33_codtab - 2
  UNION ALL
    select 
         rh26_orgao,
         o41_descr,
         rh26_unidade,
         o40_descr,
         rh25_projativ,
         o55_descr,
         rh25_recurso,
         o15_descr,
         inss, 
         salario_familia, 
         salario_maternidade,
         salmat,
         salmat13,
         true as suplementar
  from 
  (
  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         rh02_tbprev,
         case when r14_rubric = '$rub_base' then r14_valor else 0 end as inss,
         case when r14_rubric in ({$salarioFamilia}) then r14_valor else 0 end as salario_familia,
         case when r14_rubric in ({$salarioMaternidade}) then r14_valor else 0 end as salario_maternidade,
         case when r14_rubric in ({$salmaternidade}) then r14_valor else 0 end as salmat,
         case when r14_rubric in ({$salmaternidade13}) then r14_valor else 0 end as salmat13
  from gerfsal 
       inner join rhpessoalmov on rh02_anousu = r14_anousu 
                              and rh02_mesusu = r14_mesusu 
                              and rh02_regist = r14_regist
                              and rh02_instit = r14_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm  
  where r14_anousu = $ano 
    and r14_mesusu = $mes
    and r14_instit = " . db_getsession("DB_instit") . "
    and r14_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "

  union all

  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         rh02_tbprev,
         case when r48_rubric = '$rub_base' then r48_valor else 0 end as inss,
         case when r48_rubric in ({$salarioFamilia}) then r48_valor else 0 end as salario_familia,
         case when r48_rubric in ({$salarioMaternidade}) then r48_valor else 0 end as salario_maternidade,
         case when r48_rubric in ({$salmaternidade}) then r48_valor else 0 end as salmat,
         case when r48_rubric in ({$salmaternidade13}) then r48_valor else 0 end as salmat13
  from gerfcom
       inner join rhpessoalmov on rh02_anousu = r48_anousu 
                              and rh02_mesusu = r48_mesusu 
                              and rh02_regist = r48_regist
                              and rh02_instit = r48_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm
  where r48_anousu = $ano
    and r48_mesusu = $mes
    and r48_instit = " . db_getsession("DB_instit") . "
    and r48_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "
                   
  union all

  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         rh02_tbprev,
         case when r20_rubric = '$rub_base' then r20_valor else 0 end as inss,
         case when r20_rubric in ({$salarioFamilia}) then r20_valor else 0 end as salario_familia,
         case when r20_rubric in ({$salarioMaternidade}) then r20_valor else 0 end as salario_maternidade,
         case when r20_rubric in ({$salmaternidade}) then r20_valor else 0 end as salmat,
         case when r20_rubric in ({$salmaternidade13}) then r20_valor else 0 end as salmat13
  from gerfres
       inner join rhpessoalmov on rh02_anousu = r20_anousu 
                              and rh02_mesusu = r20_mesusu 
                              and rh02_regist = r20_regist
                              and rh02_instit = r20_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm
  where r20_anousu = $ano
    and r20_mesusu = $mes
    and r20_instit = " . db_getsession("DB_instit") . "
    and r20_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "
                   
  ) as x
  left join rhlota on rh02_lota = r70_codigo
                  and r70_instit = " . db_getsession("DB_instit") . "
  left join (select distinct rh25_codigo,rh25_projativ, rh25_recurso from rhlotavinc where rh25_anousu = $ano ) as rhlotavinc on rh25_codigo = r70_codigo
  left  join rhlotaexe  on r70_codigo = rh26_codigo and rh26_anousu = $ano
  left  join orcprojativ on o55_anousu = $ano
                        and o55_projativ = rh25_projativ
  left  join orcorgao    on o40_orgao = rh26_orgao
                        and o40_anousu = $ano
                        and o40_instit = " . db_getsession("DB_instit") . "
  left join orcunidade   on o41_anousu = $ano
                        and o41_orgao = rh26_orgao
                        and o41_unidade = rh26_unidade
  left join orctiporec   on o15_codigo = rh25_recurso
    left join (
      select distinct r33_codtab, r33_codele, r33_codelesupl, r33_tiporegime
      from inssirf
      where r33_anousu = $ano and r33_mesusu = $mes and r33_instit = " . db_getsession("DB_instit") . " and r33_codtab > 2
    ) as y on x.rh02_tbprev = y.r33_codtab - 2
   where y.r33_codelesupl is not null and y.r33_codelesupl <> y.r33_codele
  ) as xxxx
  group by
        rh26_orgao,
        o40_descr,
        rh26_unidade,
        o41_descr,
        rh25_projativ,
        rh25_recurso,
        o15_descr,
        o55_descr,
        suplementar
  order by
        rh26_orgao,
        o40_descr,
        rh26_unidade,
        o41_descr,
        rh25_projativ,
        rh25_recurso,
        o15_descr,
        o55_descr
         ";
} elseif ($salario == 'd') {
  $descr_arq = '13o. SALÁRIO';
  $sql = "

  select 
         rh26_orgao,
         o40_descr,
         rh26_unidade,
         o41_descr,
         rh25_projativ,
         o55_descr,
         rh25_recurso,
         o15_descr,
         false as suplementar,
         sum(inss) as inss,
         sum(salario_familia) as salario_familia,
         sum(salario_maternidade) as salario_maternidade,
         sum(salmat) as salmat,
         sum(salmat13) as salmat13
  from 
  (
  select 
         rh26_orgao,
         o41_descr,
         rh26_unidade,
         o40_descr,
         rh25_projativ,
         o55_descr,
         rh25_recurso,
         o15_descr,
         round(sum(inss),2) as inss, 
         round(sum(salario_familia),2) as salario_familia, 
         round(sum(salario_maternidade),2) as salario_maternidade,
         round(sum(salmat),2) as salmat,
         round(sum(salmat13),2) as salmat13
  from 

  (
  select rh02_regist as r01_regist,
         z01_nome,
         rh02_lota,
         rh03_padrao as r01_padrao,
         rh02_instit,
         case when r35_rubric = '$rub_base' then r35_valor else 0 end as inss,
         case when r35_rubric in ({$salarioFamilia}) then r35_valor else 0 end as salario_familia,
         case when r35_rubric in ({$salarioMaternidade}) then r35_valor else 0 end as salario_maternidade,
         case when r35_rubric in ({$salmaternidade}) then r35_valor else 0 end as salmat,
         case when r35_rubric in ({$salmaternidade13}) then r35_valor else 0 end as salmat13
  from gerfs13 
       inner join rhpessoalmov on rh02_anousu = r35_anousu 
                              and rh02_mesusu = r35_mesusu 
                              and rh02_regist = r35_regist
                              and rh02_instit = r35_instit                
       inner join rhpessoal    on rh01_regist = rh02_regist												
       left join rhpespadrao   on rh03_seqpes = rhpessoalmov.rh02_seqpes
       inner join cgm on rh01_numcgm = z01_numcgm  
  where r35_anousu = $ano 
    and r35_mesusu = $mes
    and r35_instit = " . db_getsession("DB_instit") . "
    and r35_rubric in ('$rub_base',{$salarioFamilia},{$salarioMaternidade})
    " . ($tab_prev == 0 ? '' : " and rh02_tbprev in ($tab_prev)") . "
  ) as x
  left join rhlota on rh02_lota = r70_codigo
                  and r70_instit = " . db_getsession("DB_instit") . "
  left join (select distinct rh25_codigo,rh25_projativ, rh25_recurso from rhlotavinc where rh25_anousu = $ano ) as rhlotavinc on rh25_codigo = r70_codigo
  left  join rhlotaexe  on r70_codigo = rh26_codigo and rh26_anousu = $ano
  left  join orcprojativ on o55_anousu = $ano
                        and o55_projativ = rh25_projativ
  left  join orcorgao    on o40_orgao = rh26_orgao
                        and o40_anousu = $ano
                        and o40_instit = " . db_getsession("DB_instit") . "
  left join orcunidade   on o41_anousu = $ano
                        and o41_orgao = rh26_orgao
                        and o41_unidade = rh26_unidade
  left join orctiporec   on o15_codigo = rh25_recurso
  group by
        rh26_orgao,
        o40_descr,
        rh26_unidade,
        o41_descr,
        rh25_projativ,
        rh25_recurso,
        o15_descr,
        o55_descr
  order by
        rh26_orgao,
        o40_descr,
        rh26_unidade,
        o41_descr,
        rh25_projativ,
        rh25_recurso,
        o15_descr,
        o55_descr
  ) as xxxx
         ";
}

$head2 = "EMPENHOS DO " . strtoupper($descr_prev);
$rub_basee   = 'R991';
$head4 = "ARQUIVO : " . $descr_arq;
$head6 = "PERÍODO : " . $mes . " / " . $ano;

$result = pg_exec($sql);

$agrupados = [];
for ($x = 0; $x < pg_numrows($result); $x++) {
    db_fieldsmemory($result, $x);

    $chave = $rh26_orgao . '|' . $rh26_unidade . '|' . $rh25_projativ . '|' . $rh25_recurso;

    if (!isset($agrupados[$chave])) {
        $agrupados[$chave] = [
            'rh26_orgao' => $rh26_orgao,
            'o40_descr' => $o40_descr,
            'rh26_unidade' => $rh26_unidade,
            'o41_descr' => $o41_descr,
            'rh25_projativ' => $rh25_projativ,
            'o55_descr' => $o55_descr,
            'rh25_recurso' => $rh25_recurso,
            'o15_descr' => $o15_descr,
            'inss' => 0,
            'salario_familia' => 0,
            'salario_maternidade' => 0,
            'salmat13' => 0,
            'inssBase' => $inss,
            'salario_familiaBase' => $salario_familia,
            'salario_maternidadeBase' => $salario_maternidade,
            'salmat13Base' => $salmat13,
            'salmat' => $salmat,
        ];
    }

    if ($suplementar === 'f') {
      $inss = ($inss - $salario_maternidade) / 100 * ($r33_ppatro + $r33_gilratajust);
    } else {
      $inss = ($inss - $salario_maternidade) / 100 * $r33_aliqsuplprev;
    }

    $agrupados[$chave]['inss'] += $inss;
    $agrupados[$chave]['salario_familia'] += $salario_familia;
    $agrupados[$chave]['salario_maternidade'] += $salario_maternidade;
    $agrupados[$chave]['salmat13'] += isset($salmat13) ? $salmat13 : 0;
    $agrupados[$chave]['salmat'] += isset($salmat) ? $salmat : 0;
}

$xxnum = pg_numrows($result);
if ($xxnum == 0) {
  db_redireciona('db_erros.php?fechar=true&db_erro=Não existem movimentos cadastrados no período de ' . $mes . ' / ' . $ano);
}

$pdf = new PDF();
$pdf->Open();
$pdf->AliasNbPages();
$total = 0;
$pdf->setfillcolor(235);
$pdf->setfont('arial', 'b', 8);
$troca = 1;
$alt = 4;
$orgao = '';
$unidade = '';
$proj = '';
$val_fgts     = 0;
$val_fgts_seg = 0;
$val_fgts_pad = 0;
$val_ded      = 0;
$val_pat      = 0;
$val_extra    = 0;
$pat60        = 0;
$pat40        = 0;
$pat          = 0;
$teste        = 0;
$extra        = 0;
$totalSalarioFamilia = 0;
$totalSalarioMaternidade = 0;
$width_perc_extra = 0;
if (trim($perc_extra) != '') {
  $width_perc_extra = 3;
}

foreach ($agrupados as $dados) {
  extract($dados);
  if ($pdf->gety() > $pdf->h - 30 || $troca != 0) {
    $pdf->addpage();
    $pdf->setfont('arial', 'B', 7);
    $pdf->cell(95 - $width_perc_extra, $alt, 'DESCRIÇÃO', 1, 0, "C", 0);
    $pdf->cell(18 - $width_perc_extra, $alt, 'BASE', 1, 0, "R", 0);
    if ($tab_prev == 0) {
      $pdf->cell(18, $alt, "SEG. $r33_ppatro%", 1, 0, "R", 0);
      $pdf->cell(18, $alt, 'TOTAL', 1, 1, "R", 0);
    } else {
      $pdf->cell(18 - $width_perc_extra, $alt, 'PATRONAL', 1, 0, "R", 0);
      if (trim($perc_extra) != '') {
        $pdf->cell(18, $alt, "EXTRA {$perc_extra} %", 1, 0, "R", 0);
      }
      $pdf->cell(18 - $width_perc_extra, $alt, 'S/FAMÍLIA', 1, 0, "R", 0);
      $pdf->cell(22 - $width_perc_extra, $alt, 'S/MATERN.', 1, 0, "R", 0);
      $pdf->cell(18 - $width_perc_extra, $alt, 'TOTAL', 1, 1, "R", 0);
    }
    $troca = 0;
  }
  $pdf->setfont('arial', 'B', 7);
  if ($orgao != $rh26_orgao) {
    $pdf->cell(15, $alt, db_formatar($rh26_orgao, 'orgao'), 0, 0, "C", 1);
    $pdf->cell(0, $alt, $o40_descr, 0, 1, "L", 1);
    $orgao = $rh26_orgao;
  }
  if ($unidade != $rh26_orgao . $rh26_unidade) {
    $pdf->cell(5, $alt, '', 0, 0, "C", 1);
    $pdf->cell(14, $alt, db_formatar($rh26_orgao, 'orgao') . db_formatar($rh26_unidade, 'orgao'), 0, 0, "C", 1);
    $pdf->cell(0, $alt, $o41_descr, 0, 1, "L", 1);
    $unidade = $rh26_orgao . $rh26_unidade;
  }
  if ($proj != $rh25_projativ) {
    $pdf->cell(5, $alt, '', 0, 0, "C", 1);
    $pdf->cell(14, $alt, $rh25_projativ, 0, 0, "C", 1);
    $pdf->cell(0, $alt, $o55_descr, 0, 1, "L", 1);
    $proj = $rh25_projativ;
  }
  $pdf->setfont('arial', '', 6);
  //     if(db_formatar($rh26_orgao,'orgao').db_formatar($rh26_unidade,'orgao') == '0203'){ 
  //       $pat = $inss / 100 * 20;
  //     }else{
  $inssBase = $inssBase - $salario_maternidadeBase;
  //     }
  $aDescRecurso = quebrarTexto($o15_descr, 60);

  $altNovo = $alt * count($aDescRecurso);
  $pdf->cell(10, $altNovo, '', 0, 0, "C", 0);
  $pdf->cell(15 - $width_perc_extra, $altNovo, $rh25_recurso, 0, 0, "C", 0);
  if (count($aDescRecurso) > 1) {
    multiCell($pdf, $aDescRecurso, $alt, $altNovo, 70);
  } else {
    $pdf->cell(70, $altNovo, $o15_descr, 0, 0, "L", 0);
  }
  $pdf->cell(18 - $width_perc_extra, $altNovo, db_formatar($inssBase, 'v', '', 2), 0, 0, "R", 0);
  $pdf->cell(18 - $width_perc_extra, $altNovo, db_formatar($inss, 'v', '', 2), 0, 0, "R", 0);
  if (trim($perc_extra) != '') {
    $extra = round($inssBase / 100 * $perc_extra, 2);
    $pdf->cell(18, $altNovo, trim(db_formatar($extra, 'v', '', 2)), 0, 0, "R", 0);
  }
  if ($tab_prev != 0) {
    $pdf->cell(18 - $width_perc_extra, $altNovo, db_formatar($salario_familia, 'v', '', 2), 0, 0, "R", 0);
    $pdf->cell(22 - $width_perc_extra, $altNovo, db_formatar($salario_maternidade, 'v', '', 2), 0, 0, "R", 0);
  }
  $pdf->cell(18 - $width_perc_extra, $altNovo, db_formatar(($inss + $extra - $salario_familia - $salario_maternidade), 'v', '', 2), 0, 1, "R", 0);
  //   if(db_formatar($rh26_orgao,'orgao').db_formatar($rh26_unidade,'orgao') == '0203'){ 
  //     $val_pat      += (($inss+$sub)/100)*20;
  //   }else{
  $val_pat      += $inss;
  $val_extra    += round($inssBase * ($perc_extra  / 100), 2);
  //   }
  $val_fgts     += $inssBase;
  $val_ded      += ($salario_familia + $salario_maternidade);
  $totalSalarioFamilia += $salario_familia;
  $totalSalarioMaternidade += $salario_maternidade;
}

$pdf->setfont('arial', 'B', 7);
$pdf->cell(95 - $width_perc_extra, $alt, 'TOTAL ', 0, 0, "C", 0);
$pdf->cell(18 - $width_perc_extra, $alt, db_formatar($val_fgts, 'v', '', 2), 0, 0, "R", 0);
$pdf->cell(18 - $width_perc_extra, $alt, db_formatar($val_pat, 'v', '', 2), 0, 0, "R", 0);
if (trim($perc_extra) != '') {
  $pdf->cell(18, $alt, db_formatar($val_extra, 'v', '', 2), 0, 0, "R", 0);
}
if ($tab_prev != 0) {
  $pdf->cell(18 - $width_perc_extra, $alt, db_formatar($totalSalarioFamilia, 'v', '', 2), 0, 0, "R", 0);
  $pdf->cell(22 - $width_perc_extra, $alt, db_formatar($totalSalarioMaternidade, 'v', '', 2), 0, 0, "R", 0);
}
$pdf->cell(18 - $width_perc_extra, $alt, db_formatar($val_pat + $val_extra - $val_ded, 'v', '', 2), 0, 1, "R", 0);

$pdf->Output();

function quebrarTexto($texto, $tamanho)
{

  $aTexto = explode(" ", $texto);
  $string_atual = "";
  foreach ($aTexto as $word) {
    $string_ant = $string_atual;
    $string_atual .= " " . $word;
    if (strlen($string_atual) > $tamanho) {
      $aTextoNovo[] = $string_ant;
      $string_ant   = "";
      $string_atual = $word;
    }
  }
  $aTextoNovo[] = $string_atual;
  return $aTextoNovo;
}

function multiCell($oPdf, $aTexto, $iTamFixo, $iTam, $iTamCampo)
{
  $pos_x = $oPdf->x;
  $pos_y = $oPdf->y;
  $oPdf->cell($iTamCampo, $iTam, "", 0, 0, 'L');
  $oPdf->x = $pos_x;
  $oPdf->y = $pos_y;
  foreach ($aTexto as $sProcedimento) {
    $sProcedimento = ltrim($sProcedimento);
    $oPdf->cell($iTamCampo, $iTamFixo, $sProcedimento, 0, 1, 'L');
    $oPdf->x = $pos_x;
  }
  $oPdf->x = $pos_x + $iTamCampo;
  $oPdf->y = $pos_y;
}
