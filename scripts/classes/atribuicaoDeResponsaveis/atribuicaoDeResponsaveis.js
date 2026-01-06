import { ContractServices } from './services/ContractServices.js';
import { FormatterUi } from './ui/FormatterUi.js';

const contractServices = new ContractServices();

function contractDatagridDoubleClick(row) {
    const sequencial = row.cells[0].data;
    contractServices.getContract(sequencial);
    closeModal('acordoModal');
}

function cgmDatagridDoubleClick(row) {
    const numcgm = row.cells[0].data;
    contractServices.getCgm(numcgm);
    closeModal('cgmModal');
}

function saveResponsavelAcordo() {
    let method = document.getElementById('cgm_method').value;
    if (method == 1) {
        contractServices.updateResponsavelAcordo();
    } else {
        contractServices.storeResponsavelAcordo();
    }
}

window.getContract = contractServices.getContract;
window.contractDatagridDoubleClick = contractDatagridDoubleClick;
window.limparPreenchimentoDoContrato = FormatterUi.limparPreenchimentoDoContrato;

window.getCgm = contractServices.getCgm;
window.cgmDatagridDoubleClick = cgmDatagridDoubleClick;
window.saveResponsavelAcordo = saveResponsavelAcordo;
window.clearResponsavelAcordo = FormatterUi.clearResponsavelAcordo;
window.disabledPreenchimentoDoCgm = FormatterUi.disabledPreenchimentoDoCgm;
window.activePreenchimentoDoCgm = FormatterUi.activePreenchimentoDoCgm;

window.carregarResponsaveis = contractServices.carregarResponsaveis;
window.editResponsavelAcordo = contractServices.editResponsavelAcordo;
window.deleteResponsavelAcordo = contractServices.deleteResponsavelAcordo;

window.onload = function () {
    disabledPreenchimentoDoCgm();
    document.getElementById('ac16_sequencial').addEventListener('input', FormatterUi.verificarCampos);
    document.getElementById('z01_numcgm').addEventListener('input', FormatterUi.verificarCampos);
    document.getElementById('z01_numcgm_hidden').addEventListener('input', FormatterUi.verificarCampos);
    document.getElementById('z01nome').addEventListener('change', FormatterUi.verificarCampos);
    document.getElementById('ar101tipo').addEventListener('change', FormatterUi.verificarCampos);
    document.getElementById('z01_email').addEventListener('input', FormatterUi.verificarCampos);
    document.getElementById('ar101_datainicial').addEventListener('input', FormatterUi.verificarCampos);
    document.getElementById('ar101_datafinal').addEventListener('input', FormatterUi.verificarCampos);
};