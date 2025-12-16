import { ReportServices } from './services/ReportServices.js';

const reportServices = new ReportServices();

function cgmDoubleClick(row) {
    const cgm = row.cells[0].data;
    const nome = row.cells[1].data;

    document.getElementById('numcgm').value = cgm;
    setSelectValue_nomecgm(nome);
    document.getElementById('numcgm').dispatchEvent(new Event('input', { bubbles: true }));
    closeModal('cgmModal');
}

function changeCgm(value) {
    document.getElementById('numcgm').value = value;
    document.getElementById('numcgm').dispatchEvent(new Event('input', { bubbles: true }));
}

function limparDadosResponsabel() {
    document.getElementById('numcgm').value = '';
    resetSelectToDefault_nomecgm();
    document.getElementById('datainicial').value = '';
    document.getElementById('datafim').value = '';

    document.getElementById('numcgm').disabled = false;
    document.getElementById('containAnchorCgm').style.pointerEvents = 'auto';

    toggleSelectDisabled_nomecgm(false);

    let botao = document.getElementById('issueReportBtn');

    botao.classList.add('disabled');
    botao.disabled = true;
}

function exportarRelatorio() {
    let numcgm = document.getElementById('numcgm').value.trim();
    let datainicial = document.getElementById('datainicial').value.trim();
    let datafim = document.getElementById('datafim').value.trim();
    let ordem = document.getElementById('ordem').value.trim();
    let tiporelatorio = document.querySelector('input[name="relatorio"]:checked').value.trim();

    let query = `numcgm=${numcgm}`;
    query += `&datainicial=${datainicial}`;
    query += `&datafim=${datafim}`;
    query += `&ordem=${ordem}`;
    query += `&instit=${instit}`;

    switch (tiporelatorio) {
        case 'pdf':
            window.open(`${routeExportarRelatorio}/lic_termosavencer002.php?${query}`);
            break;
        case 'excel':
            window.open(`${routeExportarRelatorio}/lic_termosavencer003.php?${query}`);
            break;
        default:
            createToast('Tipo de formato de relatório inválido ou não informado.', 'danger', 3000);
            console.error('Tipo de formato de relatório inválido ou não informado.');
            return;
    }
}

function verificarCampos() {
    let numcgm = document.getElementById('numcgm').value.trim();
    let nomecgm = document.getElementById('nomecgm').value.trim();
    let datainicial = document.getElementById('datainicial').value.trim();
    let datafim = document.getElementById('datafim').value.trim();
    let ordem = document.getElementById('ordem').value.trim();

    let botao = document.getElementById('issueReportBtn');

    if ((numcgm !== '' || datainicial !== '' || datafim !== '') && ordem !== '') {
        botao.classList.remove('disabled');
        botao.disabled = false;
    } else {
        botao.classList.add('disabled');
        botao.disabled = true;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    limparDadosResponsabel();
    document.getElementById('numcgm').addEventListener('input', verificarCampos);
    document.getElementById('nomecgm').addEventListener('change', verificarCampos);
    document.getElementById('datainicial').addEventListener('input', verificarCampos);
    document.getElementById('datafim').addEventListener('input', verificarCampos);
    document.getElementById('ordem').addEventListener('change', verificarCampos);
});

window.cgmSearchByNumber = reportServices.cgmSearchByNumber;
window.verificarCampos = verificarCampos;
window.exportarRelatorio = exportarRelatorio;
window.limparDadosResponsabel = limparDadosResponsabel;
window.changeCgm = changeCgm;
window.cgmDoubleClick = cgmDoubleClick;