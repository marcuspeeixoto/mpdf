export class FormatterUi {

    static formatCurrency(value) {
        const formatted = new Intl.NumberFormat('pt-BR', {
            minimumFractionDigits: 4,
            maximumFractionDigits: 4
        }).format(value);

        return `R$ ${formatted}`;
    }

    static formatCPF(cpf) {
        const justNumbers = String(cpf).replace(/\D/g, ''); // Mantém apenas números
        return justNumbers.replace(
            /^(\d{3})(\d{3})(\d{3})(\d{2})$/,
            '$1.$2.$3-$4'
        );
    }

    static formatDate(dataISO) {
        if (!dataISO) return 'Sem Data';

        const [ano, mes, dia] = dataISO.split('-').map(Number);
        return `${String(dia).padStart(2, '0')}/${String(mes).padStart(2, '0')}/${ano}`;
    }

    static cleanMaskCleave(valor) {
        if (!valor) return 0;
        return parseFloat(String(valor).replace(/R\$\s?|\./g, '').replace(',', '.')) || 0;
    }

    static checkIfHasMask(valor) {
        const valorString = String(valor);
        const temMascara = /R\$\s/.test(valorString) || /,/.test(valorString);
        return temMascara;
    }

    static limparPreenchimentoDoContrato() {
        document.getElementById('ac16_sequencial').value = '';
        resetSelectToDefault_ac16numero();
        document.getElementById('z01_nome').value = '';
        document.getElementById('ac16_valor').value = '';
        document.getElementById('ac16_dataassinatura').value = '';
        document.getElementById('ac16_objeto').value = '';
    }

    static clearResponsavelAcordo() {
        document.getElementById('z01_numcgm').value = '';
        document.getElementById('ar101_codigo_hidden').value = '';
        document.getElementById('z01_numcgm_hidden').value = '';
        document.getElementById('cgm_method').value = 0;
        resetSelectToDefault_z01nome();
        resetSelectToDefault_ar101tipo();
        document.getElementById('z01_email').value = '';
        document.getElementById('ar101_datainicial').value = '';
        document.getElementById('ar101_datafinal').value = '';

        document.getElementById('z01_numcgm_hidden').dispatchEvent(new Event("input"));
    }

    static disabledPreenchimentoDoCgm() {
        document.getElementById('z01_numcgm').disabled = true;
        toggleSelectDisabled_z01nome(true);
        toggleSelectDisabled_ar101tipo(true);
        document.getElementById('z01_email').disabled = true;
        document.getElementById('ar101_datainicial').disabled = true;
        document.getElementById('ar101_datafinal').disabled = true;
    }

    static activePreenchimentoDoCgm() {
        document.getElementById('z01_numcgm').disabled = false;
        toggleSelectDisabled_z01nome(false);
        toggleSelectDisabled_ar101tipo(false);
        document.getElementById('z01_email').disabled = false;
        document.getElementById('ar101_datainicial').disabled = false;
        document.getElementById('ar101_datafinal').disabled = false;
    }

    static disabledButtonSaveCgm() {
        document.getElementById('saveResponsavelAcordoBtn').classList.add('disabled');
        document.getElementById('saveResponsavelAcordoBtn').disabled = true;
    }

    static verificarCampos() {
        let ac16_sequencial_hidden = document.getElementById('ac16_sequencial_hidden').value.trim();
        let z01_numcgm_hidden = document.getElementById('z01_numcgm_hidden').value.trim();
        let ar101tipo = document.getElementById('ar101tipo').value.trim();
        let z01_email = document.getElementById('z01_email').value.trim();
        let ar101_datainicial = document.getElementById('ar101_datainicial').value.trim();
        let ar101_datafinal = document.getElementById('ar101_datafinal').value.trim();

        let saveResponsavelAcordoBtn = document.getElementById('saveResponsavelAcordoBtn');


        // if (ac16_sequencial_hidden !== '' && z01_numcgm_hidden !== '' && ar101tipo !== '' && z01_email !== '' && ar101_datainicial !== '' && ar101_datafinal !== '') {
        if (ac16_sequencial_hidden !== '') {
            saveResponsavelAcordoBtn.classList.remove('disabled');
            saveResponsavelAcordoBtn.disabled = false;
        } else {
            saveResponsavelAcordoBtn.classList.add('disabled');
            saveResponsavelAcordoBtn.disabled = true;
        }
    }
}