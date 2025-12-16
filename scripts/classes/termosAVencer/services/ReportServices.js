import { ReportFetch } from '../communication/ReportFetch.js';

export class ReportServices {

    constructor() {
        this.reportFetch = new ReportFetch();
        this.cgmSearchByNumber = this.cgmSearchByNumber.bind(this);
    }

    async cgmSearchByNumber(cgm) {
        if (!cgm) {
            document.getElementById('numcgm').value = '';
            resetSelectToDefault_nomecgm();
            return false;
        }

        const cgmSearchByNumber = await this.reportFetch.getCgmSearchByNumber(`cgm=${cgm}`);
        
        // Verificar se a resposta está ok
        if (cgmSearchByNumber.ok) {

            const responseData = await cgmSearchByNumber.json();
            const data = responseData.data;

            if (data && data.z01_nome) {
                setSelectValue_nomecgm(cgm, data.z01_nome);
            } else {
                resetSelectToDefault_nomecgm();
                createToast(data.message || 'CGM não encontrado.', 'danger', 3000);
            }

        } else {
            
            resetSelectToDefault_nomecgm();
            createToast('Erro ao buscar CGM.', 'danger', 3000);
            console.error('Erro na busca do CGM:', error);

        }
    }
}