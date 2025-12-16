import { ReadjustProposalServices } from './services/ReadjustProposalServices.js';

document.addEventListener('DOMContentLoaded', () => {
    const readjustProposalServices = new ReadjustProposalServices();
    window.obterItensDaReadequecaoDeProposta = readjustProposalServices.obterItensDaReadequecaoDeProposta;
    window.verificarPropostaExistente = readjustProposalServices.verificarPropostaExistente;
    window.salvarProposta = readjustProposalServices.salvarProposta;
    window.deletarProposta = readjustProposalServices.deletarProposta;
    window.exportarItens = readjustProposalServices.exportarItens;
    window.importarItens = readjustProposalServices.importarItens;

    const hoverBox = document.getElementById('hover-complemento');

    document.querySelectorAll('.descricao-itens').forEach(td => {
        td.addEventListener('mouseenter', () => {

            const texto = td.getAttribute('data-complemento');

            if (texto && texto.trim() !== '') {
                hoverBox.innerText = texto;
                hoverBox.style.opacity = '1';
            }
            
        });

        td.addEventListener('mouseleave', () => {
            hoverBox.style.opacity = '0';
        });
    });
});

