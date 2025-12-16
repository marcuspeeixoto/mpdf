import { FormatterUi } from '../ui/FormatterUi.js';
import { GetValuesUi } from '../ui/GetValuesUi.js';
import { ManipulationDom } from '../ui/ManipulationDom.js';
import { JudgmentFetch } from '../communication/JudgmentFetch.js';
import { SupplierStatusServices } from './SupplierStatusServices.js';

export class AuctionServices {

    constructor() {
        this.tableBody = GetValuesUi.getTableBody();
        this.inputFornecedor = GetValuesUi.getInputFornecedor();
        this.inputDifMinimaLance = GetValuesUi.getInputDifMinimaLance();
        this.subjectValue = GetValuesUi.getSubjectValue();
        this.subjectValueDiv = GetValuesUi.getSubjectValueDiv();
        this.buttons = GetValuesUi.getButtons();

        this.judgmentFetch = new JudgmentFetch();
        this.supplierStatus = new SupplierStatusServices();
    }

    /**
     * Busca dados de fornecedores e atualiza a tabela e os controles na interface.
     * 
     * Essa função realiza uma requisição HTTP para obter os fornecedores e manipula os dados recebidos.
     * Ela também lida com possíveis erros e alterna o estado de carregamento.
     *
     * @param {boolean} ignoreCache - Indica se o cache deve ser ignorado na requisição. 
     *                                O padrão é `false`, ou seja, utiliza o cache.
     */
    async fetchSuppliers(ignoreCache = false) {
        try {
            let tipojulg = GetValuesUi.getTypeJulg();
            let response = await this.judgmentFetch.fetchSuppliers(routeObterFornecedoresProposta, ignoreCache, tipojulg);
            const responseData = await response.json();
            this.populateTable(responseData.data);

            if ('firstBidWithoutReferenceValue' in responseData) {
                this.highlightRow(responseData.nextBid, diferencaMinimaDeLance, true);
            } else {
                this.highlightRow(responseData.nextBid, diferencaMinimaDeLance);
            }

            ManipulationDom.toggleLoadingState(false);

            return responseData;

        } catch (error) {
            console.error(`${error}`);
        }
    }

    /**
     * Preenche a tabela com os dados fornecidos e atualiza o estado dos botões.
     * 
     * Essa função cria linhas na tabela com base nos dados recebidos e aplica estilos, eventos e classes 
     * apropriados de acordo com os valores de cada linha. Em seguida, atualiza o estado dos botões com base
     * em condições calculadas a partir dos dados.
     *
     * @param {Array} data - Um array de objetos representando os dados para preencher a tabela. Cada objeto contém:
     *   - {number} pc21_orcamforne: Identificador único da linha.
     *   - {number} l34_julgfornestatus: Status usado para definir classes e comportamentos.
     *   - {number|null} l32_lance: Valor do lance (pode ser nulo).
     *   - {number} l224_vlrun: Valor alternativo ao lance.
     *   - {string} z01_cgccpf: CNPJ ou CPF do fornecedor.
     *   - {string} z01_nome: Nome do fornecedor.
     */
    populateTable(data) {
        this.tableBody.innerHTML = "";

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.id = `row-${row.pc21_orcamforne}`;

            if (row.l34_julgfornestatus !== 2) {
                tr.ondblclick = () => fornecedorSituacoes(`row-${row.pc21_orcamforne}`);
                tr.classList.add('pointer');
            }

            const statusClass = GetValuesUi.getStatusClass(row.l34_julgfornestatus) || 'default-class'; // fallback to a default class if empty or undefined
            tr.classList.add(statusClass);

            const valueTable = row.l32_lance !== null ? row.l32_lance : row.l224_vlrun;

            tr.innerHTML = `
                <td id="cnpj" data-id="${row.pc21_orcamforne}" data-numcgm="${row.z01_numcgm}">${FormatterUi.formatCNPJ(row.z01_cgccpf)}</td>
                <td id="name">${row.z01_nome}</td>
                <td id="value">${FormatterUi.formatCurrency(valueTable)}</td>
            `;

            this.tableBody.appendChild(tr);
        });

        let allStatus3 = data.every(item => item.l34_julgfornestatus === 3 || item.l34_julgfornestatus === 4 || item.l34_julgfornestatus === 5);
        let allStatus2 = data.every(item => item.l34_julgfornestatus === 2);
        let anyStatus2 = data.some(item => item.l34_julgfornestatus === 3);
        let anyLanceNotNull = data.some(item => item.l32_lance !== null);

        ManipulationDom.updateButtonStates({ allStatus2, allStatus3, anyStatus2, anyLanceNotNull });
    }

    /**
     * Destaque uma linha na tabela e atualize os controles relacionados ao próximo lance.
     * 
     * Essa função adiciona destaque visual a uma linha da tabela baseada no identificador `nextBid` 
     * e ajusta os controles de entrada e valores relacionados ao próximo lance. 
     * Ela também valida condições para habilitar ou desabilitar funções interativas.
     *
     * @param {number|string} nextBid - O identificador da próxima linha a ser destacada.
     * @param {number} diferencaMinimaDeLance - A diferença mínima necessária para o próximo lance.
     */
    highlightRow(nextBid, diferencaMinimaDeLance,  firstBidWithoutReferenceValue = false) {
        Array.from(this.tableBody.rows).forEach(row => {
            row.classList.remove('highlight-AEF1E83');
        });

        let targetRow = document.querySelector(`#row-${nextBid}`);

        if (targetRow) {

            targetRow.classList.add('highlight-AEF1E83');

            let razaoSocialCell = targetRow.cells[1];
            let proximoLanceMaximo = this.obterLanceMaximo(diferencaMinimaDeLance);
            let controleDeLances = proximoLanceMaximo - parseFloat(diferencaMinimaDeLance);

            if (controleDeLances <= 0) {

                if (!firstBidWithoutReferenceValue) {
                    ManipulationDom.controlBidsLessThanZero();
                } else {
                    ManipulationDom.enableBids();
                }

                this.subjectValue.innerHTML = "R$ 0,0000";
                this.subjectValueDiv.style.visibility = 'hidden';

            } else {

                ManipulationDom.enableBids();
                this.subjectValue.innerHTML = `R$ ${controleDeLances.toLocaleString('pt-BR', { minimumFractionDigits: 4 })}`;
                this.subjectValueDiv.style.visibility = 'visible';

            }

            this.inputFornecedor.value = razaoSocialCell.textContent.trim();
            
        } else {

            if (nextBid === null) {

                ManipulationDom.controlBidsLessThanZero();
                this.subjectValue.innerHTML = "R$ 0,00";
                this.subjectValueDiv.style.visibility = 'hidden';

            } else {

                console.error(`Row with id row-${nextBid} not found.`);

            }

        }
    }

    /**
     * Calcula o pr�ximo lance m�ximo com base no menor valor atual da tabela,
     * desconsiderando fornecedores desclassificados.
     *
     * @return float O pr�ximo valor de lance.
     */
    obterLanceMaximo() {
        // Seleciona todas as linhas v�lidas (que n�o t�m classe disqualified-*)
        const validRows = Array.from(document.querySelectorAll('#dynamic-table-supplier tr'))
            .filter(row => ![...row.classList].some(cls => cls.startsWith('disqualified-')));

        // Dentro dessas linhas, seleciona as c�lulas de valor
        const valueCells = validRows.map(row => row.querySelector('td#value')).filter(Boolean);

        // Converte os valores para n�meros, tratando o formato de moeda brasileiro
        const values = valueCells.map(cell => {
            const textValue = cell.textContent.trim();
            return this.converterValorParaNumero(textValue);
        }).filter(value => !isNaN(value) && value > 0);

        // Verifica se h� valores v�lidos
        if (values.length === 0) {
            console.warn('Nenhum valor v�lido encontrado para calcular o lance m�ximo');
            return 0;
        }

        // Encontra o menor valor
        const minValue = Math.min(...values);

        // Converte a diferen�a m�nima para n�mero
        const difminlance = this.converterValorParaNumero(diferencaMinimaDeLance);

        // Calcula o pr�ximo lance
        const proxLance = minValue - difminlance;

        return proxLance > 0 ? proxLance : 0; // Garante que n�o retorne valor negativo
    }
    
    converterValorParaNumero(valorStr) {
        if (!valorStr || typeof valorStr !== 'string') return 0;
        
        // Remove o símbolo da moeda, pontos de milhar e substitui vírgula por ponto
        const numeroLimpo = valorStr
            .replace(/[R$\s]/g, '')       // Remove R$ e espaços
            .replace(/\./g, '')           // Remove pontos separadores de milhar
            .replace(',', '.');           // Substitui vírgula decimal por ponto
        
        return parseFloat(numeroLimpo) || 0; // Retorna 0 se o resultado for NaN
    }

    subjectValueComply() {
        let bidInput = GetValuesUi.getBidInput();
        let subjectValue = GetValuesUi.getSubjectValue().innerHTML;
        bidInput.value = subjectValue.replace("R$ ", "");
        bidInput.focus();
        adjustBidInputWidth();
    }
}