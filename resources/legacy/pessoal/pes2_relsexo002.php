<?

require_once("fpdf151/pdf.php");
require_once("libs/db_sql.php");
require_once("libs/db_utils.php");
require_once("classes/db_folha_classe.php");

$clrhpessoal = new cl_rhpessoal;

$sexo    = $_GET['sexo']    ?? '';
$ordem   = $_GET['ordem']   ?? '';
$ano     = $_GET['ano']     ?? '';
$mes     = $_GET['mes']     ?? '';
$formato = $_GET['formato'] ?? '';

$head3 = "RELATÓRIO SERVIDORES POR SEXO";
$head3 = "PERÍODO : " . $mes . " / " . $ano;

if ($sexo == 't') {
    $head5 = "TODOS OS SEXOS";
    $dbwhere = " AND rh01_sexo IN ('M', 'F')";
} elseif ($sexo == 'm') {
    $head5 = "MASCULINO";
    $dbwhere = " AND rh01_sexo = 'M'";
} elseif ($sexo == 'f') {
    $head5 = "FEMININO";
    $dbwhere = " AND rh01_sexo = 'F'";
} else {
    $head5 = "NÃO INFORMADO";
    $dbwhere = " AND rh01_sexo NOT IN ('M', 'F')";
}

if ($ordem == 'n') {
    $dbordem = "rh01_regist";
} else {
    $dbordem = "z01_nome";
}

$sSql = "SELECT DISTINCT rh01_regist,
                z01_nome,
                CASE WHEN rh01_sexo = 'M' THEN 'MASCULINO'
                     WHEN rh01_sexo = 'F' THEN 'FEMININO'
                     ELSE 'NÃO INFORMADO' 
                END AS rh01_sexo
        FROM rhpessoal
        JOIN rhpessoalmov ON rh02_regist = rh01_regist
        LEFT JOIN rhpesrescisao ON rh05_seqpes = rh02_seqpes
        JOIN cgm ON z01_numcgm = rh01_numcgm
        WHERE rh01_instit = " . db_getsession("DB_instit") . "
        AND rh05_recis is null
        AND rh02_anousu = $ano
        AND rh02_mesusu = $mes
              $dbwhere
        ORDER BY $dbordem";

$rsResult = $clrhpessoal->sql_record($sSql);
$iNumRows = $clrhpessoal->numrows;

if ($iNumRows == 0) {
    db_redireciona('db_erros.php?fechar=true&db_erro=Não existem funcionarios no periodo: ' . $mes . ' / ' . $ano);
}

$sNomeArquivo = 'tmp/relatorio_servidores_por_sexo';

if ($formato == 'pdf') {

    $oPdf = new PDF();
    $oPdf->Open();
    $oPdf->AliasNbPages();

    $func   = 0;
    $func_c = 0;
    $tot_c  = 0;
    $total  = 0;
    $troca  = 1;
    $alt    = 4;
    $rec    = '';

    $oPdf->setfillcolor(235);
    $oPdf->setfont('arial', 'b', 8);

    for ($i = 0; $i < $iNumRows; $i++) {

        $oDadosRelatorio = db_utils::fieldsmemory($rsResult, $i);

        if ($oPdf->gety() > $oPdf->h - 30 || $troca != 0) {

            $oPdf->addpage();
            $oPdf->setfont('arial', 'b', 8);

            $oPdf->cell(40, $alt, 'MATRÍCULA', 1, 0, "C", 1);
            $oPdf->cell(100, $alt, 'NOME', 1, 0, "C", 1);
            $oPdf->cell(50, $alt, 'SEXO', 1, 1, "C", 1);
            $troca = 0;
        }

        $oPdf->setfont('arial', '', 7);

        $oPdf->cell(40, $alt, $oDadosRelatorio->rh01_regist, 0, 0, "C", 0);
        $oPdf->cell(100, $alt, $oDadosRelatorio->z01_nome, 0, 0, "L", 0);
        $oPdf->cell(50, $alt, $oDadosRelatorio->rh01_sexo, 0, 1, "C", 0);

        $func   += 1;
        $func_c += 1;
        $tot_c  += $oDadosRelatorio->valor;
        $total  += $oDadosRelatorio->valor;
    }

    $oPdf->ln(3);
    $oPdf->cell(50, $alt, 'Total de Servidores  :  ', "T", 0, "L", 0);
    $oPdf->cell(50, $alt, $func, "T", 0, "L", 0);
    $oPdf->cell(90, $alt, '', "T", 0, "L", 0);

    $sArquivo = $sNomeArquivo . '.pdf';

    $oPdf->Output();
} else if ($formato == 'csv') {

    $aDadosRelatorio = db_utils::getCollectionByRecord($rsResult, true);

    $aLinhas    = array();
    $oCabecalho = new stdClass();

    $sArquivo   = $sNomeArquivo . '.csv';
    $fArquivo = fopen($sArquivo, "w");

    $oCabecalho->matricula      = "Matricula";
    $oCabecalho->nome           = "Nome";
    $oCabecalho->sexo           = "Sexo";

    $aLinhas[] = $oCabecalho;

    foreach ($aDadosRelatorio as $oRegistro) {

        $oConteudo = new stdClass();

        $oConteudo->rh01_regist = $oRegistro->rh01_regist;
        $oConteudo->z01_nome    = $oRegistro->z01_nome;
        $oConteudo->rh01_sexo   = $oRegistro->rh01_sexo;

        $aLinhas[] = $oConteudo;
    }

    foreach ($aLinhas as $oLinha) {

        fputcsv($fArquivo, (array)$oLinha, ";");
    }

    fclose($fArquivo);

    echo "
    <script>
    window.opener.js_detectaarquivo('{$sArquivo}');
    </script>";
}
