import { ReportServices } from './services/ReportServices.js';

const reportServices = new ReportServices();

function debounce(func, delay) {
    let debounceTimeout;
    return function (...args) {
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => func.apply(this, args), delay);
    };
}

function handleMouseEvents(cellsSelector, descricaoDivId, uuid, dataColumn, spanGetAttribute, spanAttribute) {
    const cells = document.querySelectorAll(`#gridjsContent${uuid} ${cellsSelector}`);
    const descricaoDiv = document.getElementById(descricaoDivId);

    let descricaoVisivel = false;

    function mostrarDescricao(texto) {
        if (texto && texto.trim() !== "") {
            descricaoDiv.innerText = texto;
    
            if (descricaoVisivel) return;
            descricaoVisivel = true;

            descricaoDiv.classList.remove("esconder");
            descricaoDiv.classList.add("mostrar");
        } else {
            if (descricaoVisivel) esconderDescricao();
        }
    }
    
    function esconderDescricao() {

        if (!descricaoVisivel) return;
        descricaoVisivel = false;
    
        descricaoDiv.classList.remove("mostrar");
        descricaoDiv.classList.add("esconder");
        descricaoDiv.innerText = '';
    }

    const debouncedMostrarDescricao = debounce(mostrarDescricao, 400);
    const debouncedEsconderDescricao = debounce(esconderDescricao, 400);

    cells.forEach(cell => {
        cell.addEventListener('mouseenter', function () {
            const currentRow = this.closest('tr');
            if (!currentRow) return;

            const ordemElement = currentRow.querySelector(`[data-column-id="${dataColumn}"]`);
            if (!ordemElement) return;

            const ordem = ordemElement.innerText.trim();
            const auxiliarySpan = document.querySelector(`#auxiliarySpansServerSideLegacy${uuid} span[${spanGetAttribute}="${ordem}"]`);
            if (!auxiliarySpan) return;

            const texto = auxiliarySpan.getAttribute(spanAttribute);
            debouncedMostrarDescricao(texto);
        });

        cell.addEventListener('mouseleave', debouncedEsconderDescricao);
    });
}

function objetoDescFunction(uuid) {
    handleMouseEvents(
        '[data-column-id="objeto"]',
        'complemento-descricao-67HGS',
        uuid,
        'codigo',
        'data-l20_codigo',
        'data-l20_objeto_full'
    );
}

function exportarRelatorio() {
    let licitacaoCodigo = document.getElementById('codigo').value;
    let tipoRelatorio = document.getElementById('tiporelatorio').value;
    let query = `licitacao=${licitacaoCodigo}`;

    switch (tipoRelatorio) {
        case '1':
            window.open(`${routeExportarRelatorio}/lic_fasedelance008.php?${query}`);
            break;
        case '2':
            window.open(`${routeExportarRelatorio}/lic_fasedelance009.php?${query}`);
            break;
        default:
            console.error('Tipo de relatório inválido');
            return;
    }
}

function verificarCampos() {
    const tipoRelatorio = document.getElementById('tiporelatorio').value.trim();
    const codigo = document.getElementById('codigo').value.trim();
    const botao = document.getElementById('issueReportBtn');

    if (tipoRelatorio !== '' && codigo !== '') {
        botao.classList.remove('disabled');
        botao.disabled = false;
    } else {
        botao.classList.add('disabled');
        botao.disabled = true;
    }
}

document.getElementById('codigo').addEventListener('input', verificarCampos);
document.getElementById('tiporelatorio').addEventListener('change', verificarCampos);

window.objetoDescFunction = objetoDescFunction;
window.exportarRelatorio = exportarRelatorio;
window.licitacoesDoubleClick = reportServices.carregarDetalhesLicitacao;