<?php
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");
include("dbforms/db_classesgenericas.php");
include("classes/db_pcparam_classe.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <title>DBSeller Informática Ltda - Página Inicial</title>
    
    <?php
        db_app::load("scripts.js");
        db_app::load("prototype.js");
        db_app::load("datagrid.widget.js");
        db_app::load("strings.js");
        db_app::load("grid.style.css");
        db_app::load("classes/dbViewAvaliacoes.classe.js");
        db_app::load("widgets/windowAux.widget.js");
        db_app::load("widgets/dbmessageBoard.widget.js");
        db_app::load("dbcomboBox.widget.js");
        db_app::load("estilos.bootstrap.css");
        db_app::load("sweetalert.js");
        db_app::load("just-validate.js");
        db_app::load("estilos.css", date('YmdHis'));
    ?>

    <style>
         body {
                background-color: #CCCCCC;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: flex-start;
            }

            .container {
                margin-top: 20px;
                background-color: #FFFFFF;
                padding: 20px;
                max-width: 100%;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            form {
                margin-top: 10px;
            }

            select{
                width: 100%;
            }

            .DBJanelaIframeTitulo{
                text-align: left;
            }

            .form-group .form-controlselect {
                height: calc(1.5em + .75rem + 2px);
                display: block;
                padding: 0.375rem 0.75rem;
                font-size: 15px;
                font-weight: 400;
                line-height: 1.5;
                color: #495057;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid #ced4da;
                border-radius: 0.25rem;
                transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
                width: 100%;
                width: -moz-available;
                width: -webkit-fill-available;
                width: fill-available;
                min-height: 33px;
            }
        </style>
</head>
<body class="container">

<form id="frmFiltro" method="post">
    <fieldset class="p-4">
        <legend><b>Pesquisa</b></legend>

        <div class="row">
            <div class="col-12 col-sm-2 form-group">
                <label>Código</label>
                <?= db_input('c04_codigo', 50, '', true, 'text', 1, '', '', '', '', null, 'form-control'); ?>
            </div>
            <div class="col-12 col-sm-2 form-group">
                <label>Esfera</label>
                <?= db_select('c04_esfera', [
                    'todos' => 'Todos',
                    'federal' => 'Federal',
                    'estadual' => 'Estadual',
                    'municipal' => 'Municipal'
                ], true, 2, 'class="form-controlselect"'); ?>
            </div>

            <div class="col-12 col-sm-2 form-group">
                <label>Tipo Emenda</label>
                <?= db_select('c04_tipoemenda', [
                    'todos' => 'Todos',
                    'individual' => 'Individual',
                    'bancada' => 'Bancada',
                    'comissao' => 'Comissão',
                    'relatoria' => 'Relatoria'
                ], true, 2, 'class="form-controlselect"'); ?>
            </div>

            <div class="col-12 col-sm-3 form-group">
                <label>Parlamentar</label>
                <?= db_input('c04_parlamentarproponente', 50, '', true, 'text', 1, '', '', '', '', null, 'form-control'); ?>
            </div>

            <div class="col-12 col-sm-3 form-group">
                <label>Identificação</label>
                <?= db_input('c04_identificacaoemenda', 50, '', true, 'text', 1, '', '', '', '', null, 'form-control'); ?>
            </div>
        </div>

        <div class="mt-3">
            <button type="button" class="btn btn-success" id="btnNovo">Novo</button>
            <button type="button" class="btn btn-primary" id="btnFiltrar">Pesquisar</button>
            <button type="button" class="btn btn-danger" id="btnLimpar">Limpar</button>
        </div>
    </fieldset>
</form>
 <div class="inner-container">
    <div class="mt-4">
        <div id="containTabelaEmendasParlamentares"></div>
    </div>
 </div>
</body>
</html>
<script>
const url = 'con1_emendasparlamentares.RPC.php';
const limit = 10;

const btnFiltrar = document.getElementById('btnFiltrar');
const btnLimpar  = document.getElementById('btnLimpar');
const btnNovo    = document.getElementById('btnNovo');
const c04_codigo = document.getElementById('c04_codigo');
const c04_esfera = document.getElementById('c04_esfera');
const c04_tipoemenda = document.getElementById('c04_tipoemenda');
const c04_parlamentarproponente = document.getElementById('c04_parlamentarproponente');
const c04_identificacaoemenda = document.getElementById('c04_identificacaoemenda');
const oGridEmendas = new DBGrid('containTabelaEmendasParlamentares');

function initGrid() 
{
    oGridEmendas.nameInstance = 'oGridEmendas';
    oGridEmendas.setCellAlign(['center','center','center','center','center','center','center','center']);
    oGridEmendas.setCellWidth(['100px','100px','200px','160px','80px','80px','120px','100px']);
    oGridEmendas.setHeaderOrderable([
        {orderable:true, slug:'c04_codigo', default:true, order:'desc'},
        {orderable:true, slug:'c04_anoemenda' },
        {orderable:true, slug:'c04_parlamentarproponente'},
        {orderable:true, slug:'c04_identificacaoemenda'},
        {orderable:true, slug:'c04_esfera'},
        {orderable:true, slug:'c04_tipoemenda'},
        {orderable:true, slug:'c04_funcao'},
        {orderable:false, slug:''}
    ]);

    oGridEmendas.setHeader([
        'Código',
        'Ano Emenda',
        'Parlamentar Proponente',
        'Identificação da Emenda',
        'Esfera',
        'Tipo Emenda',
        'Função',
        'Ações'
    ]);

    oGridEmendas.allowSelectColumns(true);
    oGridEmendas.setHeight(300);
    oGridEmendas.showV2(document.getElementById('containTabelaEmendasParlamentares'));
    oGridEmendas.clearAll(true);
    oGridEmendas.inicializaTooltip();
    oGridEmendas.paginatorInitialize((pageNumber) => {
        EmendasParlamentares(pageNumber);
    });
    oGridEmendas.orderableInitialize((activeSortColumns) => {
        EmendasParlamentares(1, activeSortColumns);
    });
    oGridEmendas.initializeInpuSearch((search) => {
        EmendasParlamentares(1);
    });     
}

function EmendasParlamentares(offset = 1, activeSortColumns = [], search = '') 
{
    const oParam = {
        exec: 'listarEmendasParlamentares',
        c04_codigo: c04_codigo.value,
        c04_esfera: c04_esfera.value,
        c04_tipoemenda: c04_tipoemenda.value,
        c04_parlamentarproponente: c04_parlamentarproponente.value,
        c04_identificacaoemenda: c04_identificacaoemenda.value,
        offset,
        limit,
        orderable: activeSortColumns.length > 0 ? activeSortColumns : oGridEmendas.getActiveSortColumns(),
        search: oGridEmendas.getInputSearch()
    };

    oGridEmendas.showLoading();

    new Ajax.Request(url, {
        method: 'post',
        parameters: 'json=' + Object.toJSON(oParam),
        onComplete: function (oAjax) {
            
            const oRetorno = JSON.parse(oAjax.responseText);
            oGridEmendas.clearAll(true);
  
            if (oRetorno.status !== 200 || !oRetorno.data || !oRetorno.data) {
                Swal.fire('Erro', 'Erro ao carregar Emendas Parlamentares.', 'error');
                oGridEmendas.hideLoading();
                return;
            }

            const lista = oRetorno.data;

            if (lista.length === 0) {
                Swal.fire('Atenção', 'Nenhuma emenda encontrada.', 'warning');
                oGridEmendas.hideLoading();
                return;
            }

            lista.forEach(oValue => {

                oGridEmendas.addRow([
                    oValue.c04_codigo|| '',
                    oValue.c04_anoemenda|| '',
                    oValue.c04_parlamentarproponente || '',
                    oValue.c04_identificacaoemenda || '',
                    oValue.esfera || '',
                    oValue.tipoemenda || '',
                    oValue.funcao || '',
                    `
                    <a
                        href="#"
                        style="margin: 0 5px; color: #007bff; font-weight: bold;"
                        onclick="editarEmenda(event, ${oValue.c04_codigo})"
                    >
                        <i class="fa fa-pen"></i>
                    </a>
                    <a
                        href="#"
                        style="margin: 0 5px; color: #dc3545; font-weight: bold;"
                        onclick="excluirEmenda(event, ${oValue.c04_codigo})"
                    >
                        <i class="fa fa-trash"></i>
                    </a>
                    `
                ]);

                oGridEmendas.addRow(oValue);

            });

             let totalPages = (oRetorno.total) ? (oRetorno.total / limit) : 0;
                    oGridEmendas.setTotalItens(oRetorno.total || 0);
                    oGridEmendas.renderRows();
                    oGridEmendas.renderPagination(totalPages, offset);
                    oGridEmendas.hideLoading();
                    oGridEmendas.fixedColumns(0, 1);
        }
    });
}

function editarEmenda(event, codigo) 
{
    event.preventDefault();
     let currentUrl = new URL('con1_emendasparlamentares002.php', window.location.href);
        currentUrl.searchParams.set('c04_codigo', codigo);

        if(typeof db_iframe_emendas_edit != 'undefined'){
            window.scroll({
                top:0,
                left:0,
                behavior: 'smooth'
            });
            db_iframe_emendas_edit.setCorFundoTitulo('#316648');
            db_iframe_emendas_edit.jan.location.href = currentUrl.toString();
            db_iframe_emendas_edit.setAltura("100%");
            db_iframe_emendas_edit.setLargura("100%");
            db_iframe_emendas_edit.setPosX("0");
            db_iframe_emendas_edit.setPosY("0");
            db_iframe_emendas_edit.show();
            document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
            return false;
        }

        let frame = js_OpenJanelaIframe(
            'top.corpo',
            'db_iframe_emendas_edit',
            currentUrl.toString(),
            'Emendas Parlamentares',
            true
        );

        if(frame){
            frame.setAltura("100%");
            frame.setLargura("100%");
            frame.setPosX("0");
            frame.setPosY("0");
            frame.hide();
            db_iframe_emendas_edit.setCorFundoTitulo('#316648');
            db_iframe_emendas_edit.show();
            document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
        }
}

function excluirEmenda(event, codigo) 
{
    event.preventDefault();
    Swal.fire({
        title: 'Deseja excluir a Emenda?',
        text: 'Essa ação não pode ser desfeita!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then(result => {

        if (!result.isConfirmed) return;

        Swal.fire({
            title: 'Aguarde...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        new Ajax.Request(url, {
            method: 'post',
            parameters: 'json=' + Object.toJSON({
                exec: 'excluirEmendaParlamentar',
                c04_codigo: codigo
            }),
            onComplete: function (oAjax) {

                const retorno = JSON.parse(oAjax.responseText);

                if (retorno.status === 200) {
                    Swal.fire('Sucesso', 'Emenda excluída com sucesso!', 'success');
                    EmendasParlamentares();
                    return;
                }

                Swal.fire('Erro', retorno.message || 'Erro ao excluir', 'error');
            }
        });
    });
}

btnFiltrar.onclick = () => EmendasParlamentares(1);
btnLimpar.onclick  = () => document.getElementById('frmFiltro').reset();
btnNovo.onclick    = () => editarEmenda(event, '');

initGrid();
EmendasParlamentares();
</script>
</body>
</html>
