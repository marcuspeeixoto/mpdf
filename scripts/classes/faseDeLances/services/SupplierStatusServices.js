import { BiddingPhaseFetch } from '../communication/BiddingPhaseFetch.js';
import { BiddingPhaseServices } from './BiddingPhaseServices.js';
import { GetValuesUi } from '../ui/GetValuesUi.js';
import { AuctionServices } from '../services/AuctionServices.js';
export class SupplierStatusServices {

    constructor() {
        this.supplierStatus = this.supplierStatus.bind(this);
        this.changeSupplierStatus = this.changeSupplierStatus.bind(this);
        this.changeSupplierStatusLic = this.changeSupplierStatusLic.bind(this);
        this.checkStatusResponse = this.checkStatusResponse.bind(this);
    }

    /**
     * Função `supplierStatus` que define os valores para campos relacionados ao fornecedor
     * com base em uma linha de tabela (`tr`).
     * 
     * A função recebe o ID da linha de tabela (`tr`), obtém informações relacionadas ao fornecedor
     * como `data-id`, `cnpj` e `name`. Esses dados são então usados para preencher campos
     * de entrada correspondentes no formulário/modal.
     * Após definir os valores, o modal de status do fornecedor é aberto usando a função `openModal`.
     * 
     * @param {string} tr - O ID da linha da tabela (`tr`) contendo as informações do fornecedor.
     */
    supplierStatus(tr) {
        let trElement = document.getElementById(tr);
        let dataId = trElement.querySelector('#cnpj').getAttribute('data-id');
        let dataNumcgm = trElement.querySelector('#cnpj').getAttribute('data-numcgm');
        let cnpj = trElement.querySelector('#cnpj').textContent.trim();
        let name = trElement.querySelector('#name').textContent.trim();

        document.getElementById('situacaoItemCodigo').value = document.getElementById('codigoItem').value;
        if (document.getElementById('tipojulg').value == 1) {
            document.getElementById('codmaterCodigo').value = document.getElementById('codmaterInputHidden').value;
        }
        document.getElementById('situacaoItemDesc').value = document.getElementById('descItem').value;

        if (document.getElementById('tipojulg').value == 1) {
            document.getElementById('numcgmCodigo').value = dataNumcgm;
        }
        
        document.getElementById('situacaoFornecedorCodigo').value = dataId;
        document.getElementById('situacaoFornecedorRazaoSocial').value = name + ' - ' + cnpj;
        document.getElementById('situacaoFornecedorCnpj').value = cnpj;

        openModal('situacaoFornecedor');
    }

    /**
     * Função `changeSupplierStatus` que envia uma requisição `POST` para alterar o status de um fornecedor.
     * 
     * A função coleta os dados necessários para alterar o status do fornecedor a partir dos campos do formulário.
     * Em seguida, ela envia esses dados via `fetch` para o servidor. Caso a resposta da requisição não seja bem-sucedida,
     * a função processa os erros retornados e exibe mensagens de erro apropriadas. Se a requisição for bem-sucedida,
     * a função exibe uma mensagem de sucesso e atualiza a lista de fornecedores.
     */
    async changeSupplierStatus() {
        let typeJulg = GetValuesUi.getTypeJulg();
        let itemCodigo = document.getElementById('situacaoItemCodigo');
        let fornecedorCodigo = document.getElementById('situacaoFornecedorCodigo');
        let fornecedorCategoria = document.getElementById('categoriasstatusfornecedor');
        let fornecedorMotivo = document.getElementById('motivoStatusFornecedor');

        const data = {
            tipoJulg: typeJulg,
            itemCodigo: itemCodigo.value,
            fornecedorCodigo: fornecedorCodigo.value,
            fornecedorCategoria: fornecedorCategoria.value,
            fornecedorMotivo: fornecedorMotivo.value
        };
  
        var biddingPhaseFetch = new BiddingPhaseFetch();
        
        try {
            disableTheButtonAndAddTheChargingSymbol('btnAlterarSituacaoDoFornecedor', 'Salvando...');
            const response = await biddingPhaseFetch.alterarStatusFornecedor(data);
            const responseData = await response.json();
            const checkStatus = this.checkStatusResponse(response.status, responseData);

            if (checkStatus) {
                let auctionServices = new AuctionServices();
                auctionServices.fetchSuppliers(true);
                await closeModal('situacaoFornecedor');
                await createToast(responseData.message, 'success', 4000);
                        
                itemCodigo.value = '';
                fornecedorCodigo.value = '';
                fornecedorCategoria.value = '';
                window.resetSelectToDefault_categoriasstatusfornecedor();
                fornecedorMotivo.value = '';
            }

            reactivateTheButtonAndRemoveTheChargingSymbol('btnAlterarSituacaoDoFornecedor');
        } catch (error) {
            createToast(error.message, 'danger', 4000);
        }
    }

    async changeSupplierStatusLic() {
        let codigoLic = document.getElementById('codigo');
        let fornecedorCodigoLic = document.getElementById('fornecedorCodigoLic');
        let fornecedorRazaoSocialLic = document.getElementById('fornecedorRazaoSocialLic');
        let fornecedorCnpjLic = document.getElementById('fornecedorCnpjLic');
        let fornecedorStatusLic = document.getElementById('fornecedorstatuslic');
        let fornecedorMotivoLic = document.getElementById('fornecedorMotivoLic');
        
        const data = {
            codigoLic: codigoLic.value,
            fornecedorCodigoLic: fornecedorCodigoLic.value,
            fornecedorRazaoSocialLic: fornecedorRazaoSocialLic.value,
            fornecedorCnpjLic: fornecedorCnpjLic.value,
            fornecedorStatusLic: fornecedorStatusLic.value,
            fornecedorMotivoLic: fornecedorMotivoLic.value
        };

        var biddingPhaseFetch = new BiddingPhaseFetch();
        
        try {
            disableTheButtonAndAddTheChargingSymbol('btnAlterarSituacaoDoFornecedorLic', 'Salvando...');
            const response = await biddingPhaseFetch.alterarStatusFornecedorLic(data);
            const responseData = await response.json();
            const checkStatus = this.checkStatusResponse(response.status, responseData);

            if (checkStatus) {
                const biddingPhaseServices = new BiddingPhaseServices();
                await biddingPhaseServices.carregarFornecedoresLicitacao(codigoLic.value);
                await createToast(responseData.message, 'success', 4000);

                if (responseData.tipojulg == 3) {
                    biddingPhaseServices.carregarLotesLicitacao(codigoLic.value);
                } else {
                    biddingPhaseServices.carregarItensLicitacao(codigoLic.value);
                }
        
                fornecedorCodigoLic.value = '';
                fornecedorRazaoSocialLic.value = '';
                fornecedorCnpjLic.value = '';
                fornecedorStatusLic.value = '';
                window.resetSelectToDefault_fornecedorstatuslic();
                fornecedorMotivoLic.value = '';

                document.getElementById('situacoesDoParticipante').classList.add('d-none');
            }

            reactivateTheButtonAndRemoveTheChargingSymbol('btnAlterarSituacaoDoFornecedorLic');
        } catch (error) {
            createToast(error.message, 'danger', 4000);
        }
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
            return false;
        } else if(status === 200) {
            return true;
        }
    }
}