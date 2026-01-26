<?php
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2013  DBselller Servicos de Informatica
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

//MODULO: empenho
require_once("classes/db_empparametro_classe.php");
require_once("dbforms/db_classesgenericas.php");
require_once("classes/db_pcmaterele_classe.php");
require_once("classes/db_empautitem_classe.php");
require_once("classes/db_credenciamentotermo_classe.php");

$cliframe_alterar_excluir = new cl_iframe_alterar_excluir;
$clempparametro         = new cl_empparametro;
$clpctabelaitem         = new cl_pctabelaitem;
$clpcmaterele           = new cl_pcmaterele;
$clempautitem           = new cl_empautitem;
$clcredenciamentotermo  = new cl_credenciamentotermo;

$clempautitem->rotulo->label();
$clrotulo = new rotulocampo;
//solicitemunid
$clrotulo->label("pc17_unid");
$clrotulo->label("e54_anousu");
$clrotulo->label("o56_elemento");
$clrotulo->label("pc01_descrmater");
?>


<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.25/datatables.min.css" />

<form name="form1" method="post" action="">
    <center>
        <fieldset style="margin-top:5px; width:1300px;">
            <legend><b>Elemento dos Itens</b></legend>
            <table border="0" cellpadding='0' cellspacing='0'>
                <tr id="trelemento" style="height: 20px; display: none">
                    <td nowrap title="">
                        <b>Elemento do item: </b>
                    </td>
                    <td>
                        <select id="pc07_codele" onchange="js_troca();">
                        </select>
                    </td>
                </tr>
            </table>
        </fieldset>
        <div class="" style="width:1300px;">
            <!-- Tabela de itens -->
            <table id="myTable" style="display: none;" >
                <!-- Cabeçalho da tabela -->
                <thead>
                    <tr>
                        <!-- Cabeçalhos das colunas -->
                        <th data-orderable="false"><input type="checkbox" style="display: block; margin-left: -4px;" onchange="changeCheckboxAll(this)" /></th>
                        <th data-orderable="false">Ordem</th>
                        <th data-orderable="false">Item</th>
                        <th data-orderable="false">Descrição Item</th>
                        <th data-orderable="false">Unidade</th>
                        <th data-orderable="false">Qtd. Solicitada</th>
                        <th data-orderable="false">Qtd. Disponivel</th>
                        <th data-orderable="false">Vlr. Disponivel</th>
                        <th data-orderable="false">Valor Unitário</th>
                        <th data-orderable="false">Qtd. a Autorizar</th>
                        <th data-orderable="false">Vlr. Total</th>
                        <th data-orderable="false" style="display: none;">Serviço Quantidade.</th>
                        <th data-orderable="false" style="display: none;">Cor.</th>
                    </tr>
                </thead>
            </table>
            <div class="text" style="text-align: left;margin-top:10px;">
                <span style="display:inline-block; width:15px; height:15px; background-color:rgb(192,192,192); border:1px solid #000; margin-right:5px;"></span>
                <strong>Item Autorizado</strong>
            </div>
            <div class="text" style="text-align: right;margin-top:-20px;">
                <div id="total_container" style="display: none;">
                    <label for="total"><strong>Qtd. Solicitada Total:</strong></label>
                    <input type="text" id="total" readonly style="width: 80px; margin-top: 5px; margin-right: 28px;">
                </div>
                <div id="total_valor_container">
                    <label for="total_valor"><strong>Total:</strong></label>
                    <input type="text" id="total_valor" readonly value="0" style="width: 80px; margin-top: 5px; margin-right: 28px;">
                </div>
            </div>
        
        </div>
        
        <br />
        <input name="Salvar" type="button" id="salvar" value="Salvar" onclick="js_salvar();">
        <input name="Excluir" type="button" id="excluir" value="Excluir" onclick="js_excluir();">
    </center>
</form>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script>
    function js_loadTable() {
        $('#myTable').show(); 
        $('#myTable').DataTable().clear().destroy();
        var table = $('#myTable').DataTable({
            autoWidth: false,
            columns: [
                { width: "10px" },
                { width: "40px" },
                { width: "40px" },
                { width: "200px" },
                { width: "40px" },
                { width: "40px" },
                { width: "40px" },
                { width: "40px" },
                { width: "40px" },
                { width: "40px" },
                { width: "40px" },  
                null,
                null      
            ],
            columnDefs: [
                {
                    targets: 11,
                    createdCell: function (td) {
                        $(td).css('display', 'none');
                    }
                },
                {
                    targets: 12,
                    createdCell: function (td) {
                        $(td).css('display', 'none');
                    }
                },
                { targets: [1, 2], className: "dt-center" },
                { targets: "_all", className: "dt-nowrap" }
            ],
            createdRow: function(row, data) {
                let cor = data[12]; // coluna da cor
                if (cor) {
                    $(row).css("background-color", cor);
                }
            },
            bInfo: false,
            searchable: false,
            paging: false,
            processing: true,
            serverSide: true,
            scrollY: "200px",
            language: {
                "sEmptyTable": "Nenhum registro encontrado",
                "sInfo": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando 0 até 0 de 0 registros",
                "sInfoFiltered": "(Filtrados de _MAX_ registros)",
                "sInfoPostFix": "",
                "sInfoThousands": ".",
                "sLengthMenu": "_MENU_ resultados por página",
                "sLoadingRecords": "Carregando...",
                "sProcessing": "Processando...",
                "sZeroRecords": "Nenhum registro encontrado",
                "sSearch": "Pesquisar",
                "oPaginate": {
                    "sNext": "Próximo",
                    "sPrevious": "Anterior",
                    "sFirst": "Primeiro",
                    "sLast": "Último"
                },
                "oAria": {
                    "sSortAscending": ": Ordenar colunas de forma ascendente",
                    "sSortDescending": ": Ordenar colunas de forma descendente"
                },
                buttons: {
                    pageLength: {
                        _: "Mostrar %d linhas",
                        '-1': "Mostrar todo"
                    }
                },
                select: {
                    rows: "%d linhas selecionadas"
                },
            },
            ajax: {
                url: "emp1_empautitemcredenciamentotermo.RPC.php",
                type: "POST",
                data: {
                    action: 'buscaItens',
                    autori: <?php echo $e55_autori ?>,
                    licitacao: <?php echo $e54_codlicitacao ?>,
                    codele: document.getElementById('pc07_codele').value,
                    fornecedor: <?php echo $z01_numcgm ?>,
                    dataType: "json"
                }
            },
            drawCallback: function(settings) {
                atualizarTotalGeral(); // Atualiza o campo total após o carregamento dos dados
            }
        });
    };

    function mostrarElemento() {

        let select = $('#pc07_codele');
        select.html('');

        // Cria option "default"
        let defaultOpt = document.createElement('option');
        defaultOpt.textContent = 'Selecione uma opção';
        select.append(defaultOpt);

        //Busco Elementos de acordo com a tabela
        let params = {
            action: 'getElementos',
            e55_autori: <?= $e55_autori ?>,
            e54_numcgm: <?= $z01_numcgm ?>,
            e54_codlicitacao: <?= $e54_codlicitacao ?>,
        };

        $.ajax({
            type: "POST",
            url: "emp1_empautitemcredenciamentotermo.RPC.php",
            data: params,
            success: function(data) {

                let elementos = JSON.parse(data);
                if (elementos.elementos.length != 0) {
                    elementos.elementos.forEach(function(oElementos, ele) {
                        let option = document.createElement('option');
                        option.value = oElementos.o56_elemento;
                        option.text = [oElementos.o56_elemento, oElementos.o56_descr.urlDecode()].join(' - ');
                        select.append(option);
                    });
                } else {
                    top.corpo.iframe_empautoriza.location.reload();
                }
            }
        });

        // Libera a Selecao do Elemento
        let tabela = $('#chave_tabela').val();

        if (tabela != "") {
            $('#trelemento').show();
        }
    }
    mostrarElemento();

    function js_troca() {
    if (document.getElementById('pc07_codele').value !== '...') {
      document.getElementById("myTable").style.display = "";
    //   document.getElementById("total_container").style.display = "";
      document.getElementById("salvar").disabled = false;
      document.getElementById("excluir").disabled = false;
      js_loadTable();
      
    } else {

      document.getElementById("myTable").style.display = "none";
    //   document.getElementById("total_container").style.display = "none";
      document.getElementById("salvar").disabled = true;
      document.getElementById("excluir").disabled = true;
    }
}
    

function js_calcula(id) {

    let quant = parseFloat($('#qtddautorizar_' + id).val().replace(',', '.'));
    let vlun  = parseFloat($('#vlr_' + id).val().replace(',', '.'));

    $('#qtddautorizar_' + id).val(mascara($('#qtddautorizar_' + id).val()));

    if (isNaN(quant)) quant = 0;
    if (isNaN(vlun))  vlun  = 0;

    const total = vlun * quant;

    // Formata com duas casas e converte para vírgula
    const totalFormatado = total.toFixed(2).replace('.', ',');

    $('#total_' + id).val(totalFormatado);

    atualizarTotalGeral();
}

function mascara(valor){
    // Remove tudo que não é número ou vírgula/ponto
    valor = valor.replace(/[^\d.,]/g, '');

    // Troca ponto por vírgula para padronizar
    valor = valor.replace(/\./g, ',');

    // Garante que só tenha uma vírgula
    const partes = valor.split(',');
    let inteiro = partes[0];
    let decimal = partes[1] || '';

    // Se o usuário digitou mais de uma vírgula, junta os decimais
    if (partes.length > 2) {
        decimal = partes.slice(1).join('').substring(0, 4);
    }

    // Limita os decimais a 4 dígitos
    decimal = decimal.substring(0, 4);

    // Limita o total de números (inteiro + decimal) a 14 (não conta a vírgula)
    const limiteMaximo = 14;
    const limiteInteiro = limiteMaximo - decimal.length;
    inteiro = inteiro.substring(0, limiteInteiro);

    // Junta tudo novamente
    if (decimal.length > 0 || valor.endsWith(',')) {
        return `${inteiro},${decimal}`;
    } else {
        return inteiro;
    }
}

// Adicionar evento de mudança para os campos de quantidade
$(document).on('change', 'input[id^="qtddautorizar_"]', function() {
    const id = this.id.split('_')[1]; // Obter o ID do item
    js_calcula(id); // Chamar a função js_calcula() ao alterar a quantidade
});

function js_calculaVrUnit(origem) {
    const item = origem.id.split('_');
    const id = item[1];

    origem.value = mascara(origem.value);

    let quant = parseFloat($('#qtddautorizar_' + id).val().replace(',', '.'));
    let vlun = parseFloat($('#vlr_' + id).val().replace(',', '.'));

    if (isNaN(quant)) { // Verificar se a quantidade é um número válido
        quant = 0; // Definir a quantidade como 0 se não for um número válido
    }

    if(isNaN(vlun)){
        vlun = 0;
    }

    // Calcular o novo valor total e atualizar os campos
    const total = vlun * quant;
    $('#qtddautorizar_' + id).val(mascara(quant.toString()));
    $('#total_' + id).val(mascara(roundTo(total, 2).toString()));

    // Atualizar o valor total geral
    atualizarTotalGeral();
}

function js_salvar() {

    if (!$("input[type='checkbox']").is(':checked')) {
        alert("É necessário marcar algum item");
        return false;
    }

    var oParam = {};
    oParam.action = "salvar";
    oParam.autori = <?= $e55_autori ?>;
    oParam.fornecedor = <?= $z01_numcgm ?>;
    oParam.licitacao = <?= $e54_codlicitacao ?>;
    oParam.codele = $('#pc07_codele').val();
    var oDados = {};
    var aDados = [];

    $("#mytable tr").each(function() {

        if ($(this).find("input[type='checkbox']").is(":checked")) {
            var qtdDisponivel = $(this).find("td").eq(6).find("input").val();
            var qtdSolicitada = $(this).find("td").eq(5).find("input").val();
            var qtdAutorizada = $(this).find("td").eq(9).find("input").val();
            var vlrDisponivel = $(this).find("td").eq(7).find("input").val();
            var vlrSolicitado = $(this).find("td").eq(8).find("input").val();

            qtdDisponivel =  qtdDisponivel.replace(/\./g, "").replace(",", ".");
            qtdAutorizada =  qtdAutorizada.replace(/\./g, "").replace(",", ".");
            vlrSolicitado =  vlrSolicitado.replace(/\./g, "").replace(",", ".");
            vlrDisponivel =  vlrDisponivel.replace(/\./g, "").replace(",", ".");
            let id = $(this).find("td").eq(2).html();

            if(Number(vlrSolicitado) <= 0){
                alert(`Erro ao salvar o Item ${id}.\nVlr. Solicitado deve ser maior que Zero!`);
                return false;
            }

            if(Number(qtdAutorizada) <= 0){
                alert(`Erro ao salvar o Item ${id}.\nQtd. Autorizada deve ser maior que Zero!`);
                return false;
            }

            if (Number(vlrSolicitado) > Number(vlrDisponivel)) {
                alert(`Erro ao salvar o Item ${id}.\nVlr. Solicitado maior que a Vlr. Disponível!`);
                return false;
            }

            if (Number(qtdAutorizada) > Number(qtdDisponivel)) {
                alert(`Erro ao salvar o Item ${id}.\nQtd. Autorizada maior que a Qtd. Disponível!`);
                return false;
            }
            oDados.id = $(this).find("td").eq(2).html();
            oDados.unidade = $(this).find("td").eq(4).find("select").val();
            oDados.vlrunit = $(this).find("td").eq(8).find("input").val();
            oDados.qtd = $(this).find("td").eq(9).find("input").val();
            oDados.total = $(this).find("td").eq(10).find("input").val();
            oDados.servicoquantidade = $(this).find("td").eq(11).find("input").val();

            aDados.push(oDados);
            oDados = {};
        }
    });

    oParam.dados = aDados;
    $.ajax({
        type: "POST",
        url: "emp1_empautitemcredenciamentotermo.RPC.php",
        data: oParam,
        success: function(data) {
            let response = JSON.parse(data);
            if (response.status == 0) {
                alert(response.message.urlDecode());
                return false;
            } else {
                alert(response.message.urlDecode());
                js_loadTable();
            }
        }
    });
}

function js_excluir() {
    if (!$("input[type='checkbox']").is(':checked')) {
        alert("É necessário marcar algum item");
        return false;
    }

    var oParam = {};
    oParam.action = "excluir";
    oParam.autori = <?= $e55_autori ?>;
    oParam.fornecedor = <?= $z01_numcgm ?>;
    oParam.licitacao = <?= $e54_codlicitacao ?>;
    oParam.codele = $('#pc07_codele').val();
    var oDados = {};
    var aDados = [];

    $("#mytable tr").each(function() {

        if ($(this).find("input[type='checkbox']").is(":checked")) {

            oDados.id = $(this).find("td").eq(2).html();
            aDados.push(oDados);
            oDados = {};
        }
    });

    oParam.dados = aDados;

    $.ajax({
        type: "POST",
        url: "emp1_empautitemcredenciamentotermo.RPC.php",
        data: oParam,
        success: function(data) {

            let response = JSON.parse(data);
            alert(response.message);
            js_loadTable();
            atualizarTotalGeral();
        }
    });
}

function js_somaTotal(linha) {
    let total = 0;

    // Percorre todos os campos de checkbox para calcular o novo total
    $('input[id^="checkbox_"]:checked').each(function() {
        let id = $(this).attr('id').replace('checkbox_', '');
        let valortotal = parseFloat($('#total_' + id).val()); // Obter o valor total do item
        if (!isNaN(valortotal)) {
            total += valortotal; // Adicionar ao total apenas se o item estiver marcado
        }
    });

    document.getElementById('total').value = mascara(total.toFixed(2).toString());
}

// Adicionar evento de mudança para os campos de quantidade e valor unitário
$(document).on('input', 'input[id^="qtddautorizar_"], input[id^="vlr_"]', function() {
    // Captura o ID do item a partir do ID do campo de entrada
    let id = $(this).attr('id').split('_')[1];

    // Obtém o valor unitário atual do item
    let valorUnitarioAtual = parseFloat($('#vlr_' + id).val());

    // Obtém a quantidade atual do item
    let quant = parseFloat($('#qtddautorizar_' + id).val());

    mascara($('#qtddautorizar_' + id).val());

    // Verifica se o valor unitário e a quantidade são números válidos
    if (!isNaN(valorUnitarioAtual) && !isNaN(quant)) {
        // Calcula o novo valor total
        let novoTotal = quant * valorUnitarioAtual;

        // Atualiza o campo de entrada do valor total para o item
        $('#total_' + id).val(mascara(roundTo(novoTotal, 2).toString()));

        // Atualiza o valor total geral
        atualizarTotalGeral();
    }
});

$(document).on('change', 'input[id^="checkbox_"]', function(){
    atualizarTotalGeral()
});

function atualizarTotalGeral() {
    let totalGeral = 0;
    let totalValorGeral = 0;

    $('input[id^="qtddautorizar_"]').each(function() {
        let valor = parseFloat($(this).val().replace(',', '.'));
        if (!isNaN(valor)) {
            totalGeral += valor;
        }
    });

    $('#myTable input[id^="checkbox_"]:checked').each(function() {
        let valor = $(this).closest('tr').find('input[id^="total_"]').val();

        if (valor) {
            valor = valor.replace(',', '.');
            valor = parseFloat(valor);
            
            if (!isNaN(valor)) {
                totalValorGeral += valor;
            }
        }
    });
    
    $('#total').val(totalGeral.toFixed(2).replace('.', ','));
    $('#total_valor').val(mascara(roundTo(totalValorGeral, 2).toString()));
}

function roundTo(value, decimals) {
    return Number(Math.round(value + "e" + decimals) + "e-" + decimals);
}

function changeCheckboxAll(master) {
    // Marca ou desmarca todos os checkboxes da tabela
    $("input[type='checkbox']").prop("checked", master.checked);
    atualizarTotalGeral();
}

</script>