import { ContractFetch } from '../communication/ContractFetch.js';
import { FormatterUi } from '../ui/FormatterUi.js';

export class ContractServices {

    constructor() {
        this.contractFetch = new ContractFetch();
        this.getContract = this.getContract.bind(this);
        this.getCgm = this.getCgm.bind(this);
        this.carregarResponsaveis = this.carregarResponsaveis.bind(this);
        this.storeResponsavelAcordo = this.storeResponsavelAcordo.bind(this);
        this.editResponsavelAcordo = this.editResponsavelAcordo.bind(this);
        this.updateResponsavelAcordo = this.updateResponsavelAcordo.bind(this);
        this.deleteResponsavelAcordo = this.deleteResponsavelAcordo.bind(this);
    }

    async getContract(acordo) {
        if (!acordo) {
            document.getElementById('codigoContrato').value = '';
            return false;
        }

        const acordoSearchByNumber = await this.contractFetch.getContract(`acordo=${acordo}`);

        const response = await acordoSearchByNumber.json();
        const responseData = response.data;
        const checkStatus = this.checkStatusResponse(acordoSearchByNumber.status, response);

        if (checkStatus) {
            if (responseData.ac16_sequencial) {
                document.getElementById('ac16_sequencial').value = responseData.ac16_sequencial;
                document.getElementById('ac16_sequencial_hidden').value = responseData.z01_numcgm;
                document.getElementById('ac16_sequencial_hidden').dispatchEvent(new Event("input"));
            }
                
            if (responseData && responseData.ac16_numero) {
                setSelectValue_ac16numero(acordo, responseData.ac16_numero + '/' + responseData.ac16_anousu);
            } else {
                resetSelectToDefault_ac16numero();
            }

            document.getElementById('z01_nome').value = responseData.z01_numcgm + ' - ' + responseData.z01_nome + ' - ' + FormatterUi.formatCPF(responseData.z01_cgccpf);
            document.getElementById('ac16_valor').value = FormatterUi.formatCurrency(responseData.ac16_valor) ?? '';
            document.getElementById('ac16_dataassinatura').value = FormatterUi.formatDate(responseData.ac16_dataassinatura) ?? '';
            document.getElementById('ac16_objeto').value = responseData.ac16_objeto ?? '';

            FormatterUi.activePreenchimentoDoCgm();
            this.carregarResponsaveis(acordo);
            document.getElementById('cgm_method').value = 0;
        } else {
            resetSelectToDefault_ac16numero();
        }
    }

    async getCgm(cgm) {
        clearResponsavelAcordo();
        
        const cgmSearchByNumber = await this.contractFetch.getCgm(`cgm=${cgm}`);

        const response = await cgmSearchByNumber.json();
        const responseData = response.data;
        const checkStatus = this.checkStatusResponse(cgmSearchByNumber.status, response);
        
        if (checkStatus) {
            if (responseData.z01_numcgm) {
                document.getElementById('z01_numcgm').value = responseData.z01_numcgm;
                document.getElementById('z01_numcgm_hidden').value = responseData.z01_numcgm;
                document.getElementById('z01_numcgm_hidden').dispatchEvent(new Event("input"));
            }

            if (responseData && responseData.z01_nome) {
                setSelectValue_z01nome(cgm, FormatterUi.formatCPF(responseData.z01_cgccpf) + ' - ' + responseData.z01_nome);
            } else {
                resetSelectToDefault_z01nome();
            }

            if (responseData.z01_email) {
                document.getElementById('z01_email').value = responseData.z01_email;
                document.getElementById('z01_email').dispatchEvent(new Event("input"));
            }
        } else {
            resetSelectToDefault_z01nome();
        }
    }

    async carregarResponsaveis(acordo) {
        try {
            const itensData = await this.contractFetch.getDatagridResponsaveis(`filter=ar101_acordo:${acordo}`);
            const responseData = await itensData.json();
            let url = routeGetDatagridResponsaveis + '?filter=ar101_acordo:' + acordo;

            await initializeGridjslicitacoes0789676811132(url, responseData);
            
            const dados = responseData.data || [];

            if (dados.length === 0) {
                return;
            }
        } catch (error) {
            console.error('Erro ao carregar itens da licitação:', error);
        }
    }

    async storeResponsavelAcordo() {
        const data = {
            ar101_acordo: document.getElementById('ac16_sequencial').value.trim(),
            ar101_responsavel: document.getElementById('z01_numcgm').value.trim(),
            ar101_tipo: document.getElementById('ar101tipo').value.trim(),
            ar101_datainicial: document.getElementById('ar101_datainicial').value.trim(),
            ar101_datafinal: document.getElementById('ar101_datafinal').value.trim(),
            z01_numcgm: document.getElementById('z01_numcgm').value.trim(),
            z01_email: document.getElementById('z01_email').value.trim(),
        };

        disableTheButtonAndAddTheChargingSymbol('saveResponsavelAcordoBtn', 'Salvando...');

        const responsavelAcordo = await this.contractFetch.storeResponsavelAcordo(data);
        
        const response = await responsavelAcordo.json();
        const checkStatus = this.checkStatusResponse(responsavelAcordo.status, response);

        if (checkStatus) {
            FormatterUi.clearResponsavelAcordo();
            document.getElementById('z01_numcgm_hidden').dispatchEvent(new Event("input"));
            // FormatterUi.disabledButtonSaveCgm();
            this.carregarResponsaveis(document.getElementById('ac16_sequencial').value.trim());
            await createToast(response.message, 'success', 4000);
        }

        reactivateTheButtonAndRemoveTheChargingSymbol('saveResponsavelAcordoBtn');
    }

    async editResponsavelAcordo(row) {
        const responsavelAcordoSearchByNumber = await this.contractFetch.editResponsavelAcordo(row.cells[0].data);

        const response = await responsavelAcordoSearchByNumber.json();
        const responseData = response.data;
        const checkStatus = this.checkStatusResponse(responsavelAcordoSearchByNumber.status, response);
        
        if (checkStatus) {
            document.getElementById('ar101_codigo_hidden').value = responseData.ar101_codigo;
            document.getElementById('z01_numcgm').value = responseData.z01_numcgm;
            document.getElementById('z01_numcgm_hidden').value = responseData.z01_numcgm;
            setSelectValue_z01nome(responseData.z01_numcgm, responseData.z01_nome);
            setSelectValue_ar101tipo(responseData.ar101_tipo, 'Fiscal do Contrato');
            document.getElementById('z01_email').value = responseData.z01_email;
            document.getElementById('ar101_datainicial').value = responseData.ar101_datainicial;
            document.getElementById('ar101_datafinal').value = responseData.ar101_datafinal;
            document.getElementById('cgm_method').value = 1;
            document.getElementById('z01_numcgm_hidden').dispatchEvent(new Event("input"));
        }
    }

    async updateResponsavelAcordo() {
        const data = {
            ar101_codigo: document.getElementById('ar101_codigo_hidden').value.trim(),
            ar101_acordo: document.getElementById('ac16_sequencial').value.trim(),
            ar101_responsavel: document.getElementById('z01_numcgm_hidden').value.trim(),
            ar101_tipo: document.getElementById('ar101tipo').value.trim(),
            ar101_datainicial: document.getElementById('ar101_datainicial').value.trim(),
            ar101_datafinal: document.getElementById('ar101_datafinal').value.trim(),
            z01_numcgm: document.getElementById('z01_numcgm_hidden').value.trim(),
            z01_email: document.getElementById('z01_email').value.trim(),
        };

        disableTheButtonAndAddTheChargingSymbol('saveResponsavelAcordoBtn', 'Salvando...');

        const responsavelAcordo = await this.contractFetch.updateResponsavelAcordo(data);
        
        const response = await responsavelAcordo.json();
        const responseData = response.data;
        const checkStatus = this.checkStatusResponse(responsavelAcordo.status, response);

        if (checkStatus) {
            FormatterUi.clearResponsavelAcordo();
            document.getElementById('z01_numcgm_hidden').dispatchEvent(new Event("input"));
            this.carregarResponsaveis(document.getElementById('ac16_sequencial').value.trim());
            await createToast(response.message, 'success', 4000);
        }

        reactivateTheButtonAndRemoveTheChargingSymbol('saveResponsavelAcordoBtn');
    }

    async deleteResponsavelAcordo(row) {
        const responsavelAcordo = await this.contractFetch.deleteResponsavelAcordo(row.cells[0].data);
        
        const response = await responsavelAcordo.json();
        const checkStatus = this.checkStatusResponse(responsavelAcordo.status, response);

        if (checkStatus) {
            FormatterUi.clearResponsavelAcordo();
            document.getElementById('z01_numcgm_hidden').dispatchEvent(new Event("input"));
            this.carregarResponsaveis(document.getElementById('ac16_sequencial').value.trim());
            await createToast(response.message, 'success', 4000);
        }
    }

    checkStatusResponse(status, responseData) {
        if (status === 422) {
            // if (responseData) {
            //     createToast(`${responseData.message}`, 'danger', 9000);
            // } 
            if (responseData.errors) {
                Object.keys(responseData.errors).forEach(key => {
                    responseData.errors[key].forEach(errorMessage => {
                        createToast(`${errorMessage}`, 'warning', 9000);
                    });
                });
            }
            return false;
        } else if (status === 400 || status === 500 || status === 404) {
            if (responseData.error) {
                createToast(`${responseData.error}`, 'danger', 9000);
            }
            return false;
        } else if(status === 200 || status === 201) {
            return true;
        }
    }
}