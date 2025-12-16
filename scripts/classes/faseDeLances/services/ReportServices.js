import { ReportFetch } from '../communication/ReportFetch.js';
import { FormatterUi } from '../ui/FormatterUi.js';

export class ReportServices {

    constructor() {
        this.reportFetch = new ReportFetch();
        this.carregarDetalhesLicitacao = this.carregarDetalhesLicitacao.bind(this);
        this.carregarDetalhesLicitacaoRedirect = this.carregarDetalhesLicitacaoRedirect.bind(this);
    }

    /**
     * Função `carregarDetalhesLicitacao` que carrega os detalhes de uma licitação,
     * preenche os campos do modal com as informações e carrega os itens relacionados.
     * 
     * @param {HTMLElement} rowElement - O elemento da linha que contém as informações da licitação a ser carregada.
     */
    async carregarDetalhesLicitacao(rowElement) {
        closeModal('customModal');

        const inputs = document.querySelectorAll('#codigo, #modalidade, #numero, #data, #hora, #objeto');
        FormatterUi.setLoadingState(inputs, true);

        try {

            const codigo = rowElement.querySelector('[data-column-id="codigo"]').textContent.trim();
            const licitacaoData = await this.reportFetch.getLicitacaoData(`only=l20_codigo,l20_tipojulg,l20_numero,l20_datacertame,l20_horacertame,l20_objeto,l20_codtipocom,l20_mododisputa&include=cflicita:l03_descr&truncate=false&filter=l20_codigo:${codigo}`);
            const responseData = await licitacaoData.json();
            const data = responseData.data[0];

            document.getElementById('codigo').value = data.l20_codigo;
            document.getElementById('codigo').dispatchEvent(new Event('input'));

            document.getElementById('modalidade').value = data.cflicita.l03_descr;
            document.getElementById('numero').value = data.l20_numero;
            document.getElementById('data').value = data.l20_datacertame !== null ? FormatterUi.formatDate(data.l20_datacertame) : '';
            document.getElementById('hora').value = data.l20_horacertame;
            document.getElementById('objeto').value = data.l20_objeto;
            document.getElementById('tipojulg').value = data.l20_tipojulg;
         
        } catch (error) {
            console.error('Erro ao carregar detalhes da licitação:', error);
        } finally {
            FormatterUi.setLoadingState(inputs, false);
        }
    }

    /**
     * Função `carregarDetalhesLicitacaoRedirect` que carrega os detalhes de uma licitação,
     * preenche os campos do modal com as informações e carrega os itens relacionados.
     * 
     * @param {string} codigoLicitacao - O elemento da linha que contém as informações da licitação a ser carregada.
     */
    async carregarDetalhesLicitacaoRedirect(codigoLicitacao) {
        closeModal('customModal');

        const inputs = document.querySelectorAll('#codigo, #modalidade, #numero, #data, #hora, #objeto');
        FormatterUi.setLoadingState(inputs, true);

        try {

            const codigo = codigoLicitacao;
            const licitacaoData = await this.biddingPhaseFetch.getLicitacaoData(`only=l20_codigo,l20_tipojulg,l20_numero,l20_datacertame,l20_horacertame,l20_objeto,l20_codtipocom,l20_mododisputa&include=cflicita:l03_descr&truncate=false&filter=l20_codigo:${codigo}`);
            const responseData = await licitacaoData.json();
            const data = responseData.data[0];

            document.getElementById('codigo').value = data.l20_codigo;
            document.getElementById('codigo').dispatchEvent(new Event('input'));

            document.getElementById('modalidade').value = data.cflicita.l03_descr;
            document.getElementById('numero').value = data.l20_numero;
            document.getElementById('data').value = data.l20_datacertame !== null ? FormatterUi.formatDate(data.l20_datacertame) : '';
            document.getElementById('hora').value = data.l20_horacertame;
            document.getElementById('objeto').value = data.l20_objeto;
            document.getElementById('tipojulg').value = data.l20_tipojulg;

        } catch (error) {
            console.error('Erro ao carregar detalhes da licitação:', error);
        } finally {
            FormatterUi.setLoadingState(inputs, false);
        }
    }
}