<?


use App\Services\Licitacao\Sicom\SicomLicitacaoService;

require_once("fpdf151/pdf.php");
require_once("libs/db_utils.php");

$head2 = "PROCESSOS SUBMETIDOS AO SICOM";
$oPDF = new PDF();
$oPDF->Open();
$oPDF->AliasNbPages();
$oPDF->setfillcolor(235);

$iAlt = 5;

$oPDF->addpage();

$sicomLicitacaoService = new SicomLicitacaoService;

$registros = $tipoRelatorio == "remessa" ? $sicomLicitacaoService->getRemessa($codigoRemessa) : $sicomLicitacaoService->getRemessas($dataInicial,$dataFinal);
//dd($registros);
$remessaAnterior = null;

foreach ($registros as $registro) {

    if ($registro->remessa !== $remessaAnterior && $remessaAnterior != null) {  
        $oPDF->AddPage();
    }

    if ($registro->remessa !== $remessaAnterior) {
    
        $oPDF->ln(5);

        $oPDF->setfont('arial', 'b', 12);
        $oPDF->cell(180, $iAlt, 'RELATÓRIO DE PROCESSOS SUBMETIDOS AO SICOM ', 0, 1, "C", 0);
        
        $oPDF->setfont('arial', '', 12);
        $oPDF->ln(5);
        
        $oPDF->MultiCell(180, $iAlt, 'Declaro, para os devidos fins, que os processos relacionados abaixo foram devidamente submetidos ao Sistema Informatizado de Contas dos Municípios(SICOM).', 0, "J", 0);
        
        $oPDF->ln(10);

        $oPDF->setfont('arial', 'b', 12);
        $oPDF->cell(30, $iAlt, "Data de Envio: ", 0, 0, "L", 0);
        $oPDF->setfont('arial', '', 12);
        $oPDF->cell(50, $iAlt, $registro->dataenvio, 0, 1, "L", 0);

        $oPDF->setfont('arial', 'b', 12);
        $oPDF->cell(45, $iAlt, 'Usuário Responsável: ', 0, 0, "L", 0);
        $oPDF->setfont('arial', '', 12);
        $oPDF->cell(50, $iAlt, $registro->usuario, 0, 1, "L", 0);

        $oPDF->ln(10);

    }

    $oPDF->setfont('arial', 'b', 8);
    $oPDF->cell(35, $iAlt, 'Nº do Processo ', 0, 0, "C", 1);
    $oPDF->cell(60, $iAlt, 'Modalidade ', 0, 0, "C", 1);
    $oPDF->cell(35, $iAlt, 'Numeração', 0, 0, "C", 1);
    $oPDF->cell(60, $iAlt, 'Fase Enviada', 0, 1, "C", 1);

    $oPDF->setfont('arial', '', 8);
    $oPDF->cell(35, $iAlt, $registro->processo, 0, 0, "C", 2);
    $oPDF->cell(60, $iAlt, $registro->modalidade, 0, 0, "C", 2);
    $oPDF->cell(35, $iAlt, $registro->numeracao, 0, 0, "C", 2);
    $oPDF->cell(60, $iAlt, $registro->faseenviada, 0, 1, "C", 2);

    $oPDF->setfont('arial', 'b', 8);
    $oPDF->cell(190, $iAlt, 'Objeto:', 0, 1, "L", 1);
    $oPDF->setfont('arial', '', 8);
    $oPDF->MultiCell(190, $iAlt, $registro->objeto, 0, "L", 2);

    $remessaAnterior = $registro->remessa;

}

$oPDF->Output();
