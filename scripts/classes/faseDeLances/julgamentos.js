import { AuctionServices } from './services/AuctionServices.js';
import { BidServices } from './services/BidServices.js';
import { SupplierStatusServices } from './services/SupplierStatusServices.js';
import { MicroEnterpriseServices } from './services/MicroEnterpriseServices.js';
import { ManipulationDom } from './ui/ManipulationDom.js';

const auctionServices = new AuctionServices();
const bidServices = new BidServices();
const supplierStatusServices = new SupplierStatusServices();
const microEnterpriseServices = new MicroEnterpriseServices();

document.addEventListener('DOMContentLoaded', () => {
    auctionServices.fetchSuppliers();

    if (julgitemstatus === 2) {
        ManipulationDom.disableAllFunctions();
    }

    if (document.getElementById('tipojulg').value == 1) {
        handleMouseEvents(
            'descItem',
            'complemento-descricao-67HGS',
            'complementoItem'
        );
    }

    let attempts = 0;
    const maxAttempts = 30;

    const interval = setInterval(() => {
        const input = document.getElementById('bid-input-5151BB7');
        attempts++;

        if (input) {
            input.focus();

            if (document.activeElement === input) {
                clearInterval(interval);
                // console.log('Input focado com sucesso!');
                return;
            }
        }

        console.log('focus');

        if (attempts >= maxAttempts) {
            clearInterval(interval);
            console.warn('Não foi possível focar o input após várias tentativas.');
        }
    }, 100);
});

function debounce(func, delay) {
    let debounceTimeout;
    return function (...args) {
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => func.apply(this, args), delay);
    };
}

function handleMouseEvents(inputId, descricaoDivId, textoSpanId) {
    const descricaoDiv = document.getElementById(descricaoDivId);
    const inputElement = document.getElementById(inputId);
    const textoSpan = document.getElementById(textoSpanId);
    let descricaoVisivel = false;

    // Mostra a descrição se houver texto válido
    function mostrarDescricao(texto) {
        if (texto && texto.trim() !== "") {
            descricaoDiv.innerText = texto;
            if (descricaoVisivel) return;
            descricaoVisivel = true;
            descricaoDiv.classList.remove("esconder");
            descricaoDiv.classList.add("mostrar");
        } else {
            esconderDescricao();
        }
    }

    // Esconde a descrição
    function esconderDescricao() {
        if (!descricaoVisivel) return;
        descricaoVisivel = false;
        descricaoDiv.classList.remove("mostrar");
        descricaoDiv.classList.add("esconder");
        descricaoDiv.innerText = '';
    }

    const debouncedMostrar = debounce(mostrarDescricao, 400);
    const debouncedEsconder = debounce(esconderDescricao, 400);

    // Eventos de mouse
    inputElement.addEventListener('mouseenter', () => {
        const texto = textoSpan?.value?.trim() || '';
        debouncedMostrar(texto);
    });

    inputElement.addEventListener('mouseleave', debouncedEsconder);
}

window.leiMicroEmpresa = microEnterpriseServices.openLawMicroEnterprise;
window.liberarMicroEmpresas = microEnterpriseServices.releaseMicroEnterprises;
window.semLanceMicroEmpresa = microEnterpriseServices.finalizeNoBid;

window.finalizar = bidServices.finalizar;
window.adicionarLance = bidServices.adicionarLance;
window.adicionarLanceSemValor = bidServices.adicionarLanceSemValor;
window.reverterLance = bidServices.reverterLance;
window.limparLances = bidServices.limparLances;

window.fornecedorSituacoes = supplierStatusServices.supplierStatus;
window.alterarSituacaoDoFornecedor  = supplierStatusServices.changeSupplierStatus;

window.obterListaDeFornecedoresEPropostaDeLicitacao = auctionServices.fetchSuppliers;
window.highlightRowDescending = auctionServices.highlightRow;
window.desativarFuncoesDoJulgamentos = auctionServices.disableAllFunctions;
window.populateTable = auctionServices.populateTable;
window.subjectValueComply = auctionServices.subjectValueComply;