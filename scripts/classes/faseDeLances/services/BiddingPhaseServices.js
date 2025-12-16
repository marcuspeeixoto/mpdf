import { BiddingPhaseFetch } from '../communication/BiddingPhaseFetch.js';
import { FormatterUi } from '../ui/FormatterUi.js';
import { GetValuesUi } from '../ui/GetValuesUi.js';

export class BiddingPhaseServices {

    constructor() {
        this.biddingPhaseFetch = new BiddingPhaseFetch();
        this.carregarDetalhesLicitacao = this.carregarDetalhesLicitacao.bind(this);
        this.carregarDetalhesLicitacaoRedirect = this.carregarDetalhesLicitacaoRedirect.bind(this);
        this.finalizar = this.finalizar.bind(this);
        this.carregarFornecedoresLicitacao = this.carregarFornecedoresLicitacao.bind(this);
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
            const licitacaoData = await this.biddingPhaseFetch.getLicitacaoData(`only=l20_codigo,l20_tipojulg,l20_numero,l20_datacertame,l20_horacertame,l20_objeto,l20_codtipocom,l20_mododisputa&include=cflicita:l03_descr&truncate=false&filter=l20_codigo:${codigo}`);
            const responseData = await licitacaoData.json();
            const data = responseData.data[0];

            document.getElementById('codigo').value = data.l20_codigo;
            document.getElementById('modalidade').value = data.cflicita.l03_descr;
            document.getElementById('numero').value = data.l20_numero;
            document.getElementById('data').value = data.l20_datacertame !== null ? FormatterUi.formatDate(data.l20_datacertame) : '';
            document.getElementById('hora').value = data.l20_horacertame;
            document.getElementById('objeto').value = data.l20_objeto; 
            document.getElementById('tipojulg').value = data.l20_tipojulg;

            document.getElementById('proposta').removeAttribute('onclick');
            document.getElementById('proposta').setAttribute('onclick', 'CurrentWindow.corpo.document.location.href=`' + routeBase + '/w/1/lic_propostas.php?l20_codigo=' + data.l20_codigo + '`');

            // Controle dos
            if (data.l20_mododisputa == 2) {

                document.getElementById('classificar').classList.add('disabled');
                document.getElementById('classificar').style.display = "none";
                document.getElementById('classificar').disabled = true;

                document.getElementById('btnFinalizar').classList.add('disabled');
                document.getElementById('btnFinalizar').style.display = "block";
                document.getElementById('btnFinalizar').disabled = false;

            } else {
                
                document.getElementById('classificar').classList.add('disabled');
                document.getElementById('classificar').style.display = "block";
                document.getElementById('classificar').disabled = true;

                document.getElementById('btnFinalizar').classList.add('disabled');
                document.getElementById('btnFinalizar').style.display = "none";
                document.getElementById('btnFinalizar').disabled = true;
                
            }

            document.getElementById('situacao').classList.add('disabled');
            document.getElementById('situacao').disabled;
            
            document.getElementById('btnSituacaoFornecedor').classList.remove('disabled');
            document.getElementById('btnSituacaoFornecedor').style.display = "block";
            document.getElementById('btnSituacaoFornecedor').disabled = false;

            document.getElementById('anexarDocumentoBT').classList.remove('disabled');
            document.getElementById('anexarDocumentoBT').style.display = "block";
            document.getElementById('anexarDocumentoBT').disabled = false;

            document.getElementById('limparLance').classList.add('disabled');
            document.getElementById('limparLance').disabled;

            if (data.l20_tipojulg == 3) {
                this.carregarLotesLicitacao(data.l20_codigo);
            } else {
                this.carregarItensLicitacao(data.l20_codigo);
            }

            this.carregarFornecedoresLicitacao(data.l20_codigo);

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
            document.getElementById('modalidade').value = data.cflicita.l03_descr;
            document.getElementById('numero').value = data.l20_numero;
            document.getElementById('data').value = data.l20_datacertame !== null ? FormatterUi.formatDate(data.l20_datacertame) : '';
            document.getElementById('hora').value = data.l20_horacertame;
            document.getElementById('objeto').value = data.l20_objeto;
            document.getElementById('tipojulg').value = data.l20_tipojulg;

            // Controle dos
            if (data.l20_mododisputa == 2) {

                document.getElementById('classificar').classList.add('disabled');
                document.getElementById('classificar').style.display = "none";
                document.getElementById('classificar').disabled = true;

                document.getElementById('btnFinalizar').classList.add('disabled');
                document.getElementById('btnFinalizar').style.display = "block";
                document.getElementById('btnFinalizar').disabled = false;

            } else {
                
                document.getElementById('classificar').classList.add('disabled');
                document.getElementById('classificar').style.display = "block";
                document.getElementById('classificar').disabled = true;

                document.getElementById('btnFinalizar').classList.add('disabled');
                document.getElementById('btnFinalizar').style.display = "none";
                document.getElementById('btnFinalizar').disabled = true;
                
            }

            document.getElementById('situacao').classList.add('disabled');
            document.getElementById('situacao').disabled;

            // Ativando Botão de Situação do Fornecedor	
            document.getElementById('btnSituacaoFornecedor').classList.remove('disabled');
            document.getElementById('btnSituacaoFornecedor').style.display = "block";
            document.getElementById('btnSituacaoFornecedor').disabled = false;

            document.getElementById('limparLance').classList.add('disabled');
            document.getElementById('limparLance').disabled;

            if (data.l20_tipojulg == 3) {
                this.carregarLotesLicitacao(data.l20_codigo);
            } else {
                this.carregarItensLicitacao(data.l20_codigo);
            }

            this.carregarFornecedoresLicitacao(data.l20_codigo);

        } catch (error) {
            console.error('Erro ao carregar detalhes da licitação:', error);
        } finally {
            FormatterUi.setLoadingState(inputs, false);
        }
    }

    /**
     * Função `carregarItensLicitacao` que carrega os itens relacionados a uma licitação,
     * desabilita algumas funções da interface e inicializa a exibição dos itens em uma tabela.
     * 
     * @param {string} codigoLicitacao - O código da licitação cujos itens devem ser carregados.
     */
    async carregarItensLicitacao(codigoLicitacao) {
        try {
            const itensData = await this.biddingPhaseFetch.getLicitacaoItens(`filter=l21_codliclicita:${codigoLicitacao}&show=99999`);
            const responseData = await itensData.json();
            let url = routeDatagridGetLiclicitaItens + '?filter=l21_codliclicita:' + codigoLicitacao + '&show=99999';

            await initializeGridjslicitacoes0789676811132(url, responseData);
            
            const dados = responseData.data || [];

            if (dados.length === 0) {
                return; // Nada para processar
            }

            const ultimoItem = dados[dados.length - 1];

            const existeReservado = dados.some(item => item.pc11_reservado === true);

            const legenda = document.getElementById('legenda-B3674');
            if (legenda) {
                legenda.classList.toggle('d-none', !existeReservado);
            }

            const resultado = dados
                .filter(item => item.pc11_reservado === true && item.l31_label !== "Julgado")
                .map(item => item.l21_ordem);

            // itens-reservados-67HGS
            document.getElementById("itens-reservados-67HGS").textContent = resultado.join(", ");


        } catch (error) {
            console.error('Erro ao carregar itens da licita��o:', error);
        }
    }

    /**
     * Função `carregarItensLicitacao` que carrega os lotes relacionados a uma licitação,
     * desabilita algumas funções da interface e inicializa a exibição dos lotes em uma tabela.
     * 
     * @param {string} codigoLicitacao - O código da licitação cujos lotes devem ser carregados.
     */
    async carregarLotesLicitacao(codigoLicitacao) {
        try {
            const lotesData = await this.biddingPhaseFetch.getLicitacaoLotes(`filter=l21_codliclicita:${codigoLicitacao}`);
            const responseData = await lotesData.json();
            let url = routeDatagridGetLiclicitaLotes + '?filter=l21_codliclicita:' + codigoLicitacao;

            const frase = "Nenhum registro correspondente foi encontrado. � necess�rio vincular ao menos um fornecedor na rotina 'Fornecedores da Licita��o'.";

            const utf8Encoder = new TextEncoder();
            const utf8Bytes = utf8Encoder.encode(frase);
            const decodedStr = new TextDecoder('utf-8').decode(utf8Bytes);

            await initializeGridjslicitacoes0789676811132(url, responseData, decodedStr);

            const dados = responseData.data || [];

            if (dados.length === 0) {
                return; // Nada para processar
            }

            const ultimoItem = dados[dados.length - 1];

            const existeReservado = dados.some(item => item.pc11_reservado === true);

            const legenda = document.getElementById('legenda-B3674');
            if (legenda) {
                legenda.classList.toggle('d-none', !existeReservado);
            }

            const resultado = dados
                .filter(item => item.pc11_reservado === true && item.l31_label !== "Julgado")
                .map(item => item.l21_ordem);

            // itens-reservados-67HGS
            document.getElementById("itens-reservados-67HGS").textContent = resultado.join(", ");

        } catch (error) {
            console.error('Erro ao carregar lotes da licita��o:', error);
        }
    }


    async carregarFornecedoresLicitacao(codigoLicitacao) {
        try {
            const lotesData = await this.biddingPhaseFetch.getFornecedoresLicitacao(`filter=l20_codigo:${codigoLicitacao}`);
            const responseData = await lotesData.json();
            let url = routeDatagridGetFornecedores + `?filter=l20_codigo:${codigoLicitacao}`;

            initializeGridjsfornecedores0789676815502(url, responseData);
        } catch (error) {
            console.error('Erro ao carregar itens da licitação:', error);
        }
    }

    /**
     * Função `alterarSituacoesDosItens` que atualiza o status dos itens de uma licitação,
     * mostrando um indicador de carregamento enquanto a requisição está em andamento e
     * atualiza a lista de itens exibidos após a conclusão.
     * 
     * @param {int} tipoJulg
     * @param {Array} ids - Os IDs dos itens cujas situações precisam ser alteradas.
     * @param {Array} categorias - As categorias para as quais os itens devem ser alterados.
     * @param {string} motivo - O motivo para a alteração do status dos itens.
     */
    async alterarSituacoesDosItens(tipoJulg, ids, categorias, motivo) {
        try {
            disableTheButtonAndAddTheChargingSymbol('alterarSituacoesDosItens', 'Atualizando...');
            const response = await this.biddingPhaseFetch.alterarStatusItens({ tipoJulg, ids, categorias, motivo });
            const responseData = await response.json();
            const checkStatus = this.checkStatusResponse(response.status, responseData);

            if (checkStatus) {
                createToast(responseData.message, 'success', 4000);
            }

            if (document.getElementById('tipojulg').value == 3) {
                this.carregarLotesLicitacao(document.getElementById('codigo').value);
            } else {
                this.carregarItensLicitacao(document.getElementById('codigo').value);
            }

            reactivateTheButtonAndRemoveTheChargingSymbol('alterarSituacoesDosItens');

            document.getElementById('limparLance').classList.add('disabled');
            document.getElementById('limparLance').disabled;

            if (checkStatus) {
                closeModal('situacaoLicitacaoItens')
            }
        } catch (error) {
            createToast(error.message, 'danger', 4000);
        }
    }

    /**
     * Função `limparLancesSelecionados` que limpa os lances selecionados pelos usuários,
     * enviando uma requisição para o servidor e atualizando a lista de itens da licitação.
     * 
     * @param {NodeList} selectedRows - As linhas da tabela que foram selecionadas pelo usuário para limpar os lances.
     */
    async limparLancesSelecionados(selectedRows) {
        const tipojulg = document.getElementById('tipojulg').value;

        if (tipojulg == 3) {

            var numeroLoteCodigo = Array.from(selectedRows)
                .map(row => row.querySelector('td[data-column-id="n.lote"]').textContent.trim())
                .join(',');

            var data = { 
                tipoJulg: tipojulg, 
                numeroLoteCodigo: numeroLoteCodigo 
            };

        } else {

            var pcorcamitemCodigos = Array.from(selectedRows)
                .map(row => {
                    let uuid = row.querySelector('i[data-uuid]').getAttribute('data-uuid');
                    let codigoCell = row.querySelector('td[data-column-id="seq.item"]');
                    if (!codigoCell) return null;  // Se não encontrar a célula com o código, retorna null
                    const ordem = codigoCell.textContent.trim(); 
                    const spanComOrdem1 = document.querySelector(`div#auxiliarySpansServerSideLegacy${uuid} span[data-l21_ordem="${ordem}"]`);
                    return spanComOrdem1 ? spanComOrdem1.getAttribute('data-pc22_orcamitem').trim() : null;
                })
                .filter(codigo => codigo !== null)
                .join(',');

            var data = { 
                tipoJulg: tipojulg, 
                orcamentoItemCodigo: pcorcamitemCodigos 
            };

        }

        try {
            disableTheButtonAndAddTheChargingSymbol('limparLance', 'Limpando Lances...');
            const response = await this.biddingPhaseFetch.limparLances(data);
            const responseData = await response.json();
            const checkStatus = this.checkStatusResponse(response.status, responseData);

            if (checkStatus) {
                createToast(responseData.message, 'success', 4000);
            }

            if (tipojulg == 3) {
                this.carregarLotesLicitacao(document.getElementById('codigo').value);
            } else {
                this.carregarItensLicitacao(document.getElementById('codigo').value);
            }
            reactivateTheButtonAndRemoveTheChargingSymbol('limparLance');
        } catch (error) {
            createToast(error.message, 'danger', 4000);
        }
    }

    /**
     * Função `finalizar` que finaliza o julgamento da licitação.
     * 
     * A função coleta os dados necessários, desabilita o botão de "Finalizar" para indicar
     * que o processo está em andamento, faz uma requisição assíncrona para finalizar o julgamento
     * e, dependendo da resposta, exibe uma mensagem de sucesso e desabilita todas as funções relacionadas.
     * Por fim, reativa o botão de "Finalizar".
     */
    async finalizar() {
        const selectedRows = getSelectedCodigo();
        const typeJulg = GetValuesUi.getTypeJulg();
        const liclicitaCodigo = document.getElementById('codigo').value;

        let codigoStatusItem = selectedRows[0].querySelector('td[data-column-id="status"]').textContent.trim();

        if (codigoStatusItem !== 'Julgado') {

            if (typeJulg == 1) {

                const liclicitemCodigo = selectedRows[0].querySelector('td[data-column-id="seq.item"]').textContent.trim();

                var data = {
                    tipoJulg: typeJulg,
                    licitacaoCodigo: liclicitaCodigo,
                    licitacaoItemCodigo: liclicitemCodigo,
                };
    
            } else if (typeJulg == 3) {
    
                const codigoLicitacaoItem = selectedRows[0].querySelector('td[data-column-id="n.lote"]').textContent.trim();

                var data = {
                    tipoJulg: typeJulg,
                    licitacaoCodigo: liclicitaCodigo,
                    numeroLoteCodigo: codigoLicitacaoItem
                };
    
            }
        }

        disableTheButtonAndAddTheChargingSymbol('btnFinalizar', 'Finalizando...');

        const response = await this.biddingPhaseFetch.finish(routeFinalizar, data);
        const responseData = await response.json();
        const checkStatus = this.checkStatusResponse(response.status, responseData);

        if (checkStatus && responseData.finalizar) {
            createToast(responseData.message, 'success', 4000);
        }
        
        if (typeJulg == 3) {
            this.carregarLotesLicitacao(document.getElementById('codigo').value);
        } else {
            this.carregarItensLicitacao(document.getElementById('codigo').value);
        }

        reactivateTheButtonAndRemoveTheChargingSymbol('btnFinalizar');
        
        document.getElementById('btnFinalizar').classList.add('disabled');
        document.getElementById('btnFinalizar').style.display = "block";
        document.getElementById('btnFinalizar').disabled = true;
    }

    /**
     * Função `checkStatusResponse` que verifica o status da resposta da requisição HTTP
     * e exibe mensagens de erro ou sucesso dependendo do status retornado.
     * 
     * @param {number} status - O status da resposta HTTP (ex: 200, 400, 422, 500).
     * @param {object} responseData - O objeto de dados retornado na resposta (em formato JSON).
     * @returns {boolean} Retorna `true` se a resposta for bem-sucedida (status 200), caso contrário, `false`.
     */
    checkStatusResponse(status, responseData) {
        if (status === 422) {
            if (responseData) {
                createToast(`${responseData.message}`, 'danger', 9000);
            } 
            if (responseData.errors) {
                Object.keys(responseData.errors).forEach(key => {
                    responseData.errors[key].forEach(errorMessage => {
                        createToast(`${errorMessage}`, 'warning', 9000);
                    });
                });
            }
            return false;
        } else if (status === 400 || status === 500) {
            if (responseData.error) {
                createToast(`${responseData.error}`, 'danger', 9000);
            }
            if (responseData.warning) {
                createToast(`${responseData.warning}`, 'warning', 9000);
            }
            return false;
        } else if(status === 200) {
            return true;
        }
    }
}