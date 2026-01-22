export class ContractFetch {
    // Função assíncrona para realizar requisições HTTP para uma API
    // Recebe o endpoint (caminho da API), o método HTTP (padrão é 'GET') e um corpo opcional para a requisição.
    async fetchData(endpoint, method = 'GET', body = null) {

        try {

            // Configuração inicial das opções para a requisição HTTP
            const options = {
                method, // Define o método HTTP da requisição (GET, POST, PUT, DELETE, etc.)
                headers: {
                    'Content-Type': 'application/json', // Define o cabeÃ§alho Content-Type como JSON
                    'Accept': 'application/json'
                },
            };

            // Caso um corpo (body) tenha sido passado, ele é convertido para uma string JSON
            if (body) options.body = JSON.stringify(body);

            // Faz a requisição HTTP utilizando a API `fetch`
            // Concatena a base URL (armazenada em `this.apiBaseUrl`) com o endpoint passado
            const response = await fetch(`${endpoint}`, options);

            // Retorna os dados da resposta no formato JSON
            return response;

        } catch (error) {

            // Caso ocorra algum erro durante a execução, ele é capturado aqui
            // Exibe o erro no console com informações adicionais sobre o endpoint
            console.error(`Erro em ${endpoint}:`, error);
            // Relança o erro para que possa ser tratado por quem chamou a função
            throw error;

        }
    }

    async getContract(filter) {
        return this.fetchData(routeGetContract + `?${filter}`, 'GET');
    }

    async getCgm(filter) {
        return this.fetchData(routeGetCgm + `?${filter}`, 'GET');
    }

    async getDatagridResponsaveis(filter) {
        return this.fetchData(routeGetDatagridResponsaveis + `?${filter}`, 'GET');
    }

    async storeResponsavelAcordo(data) {
        return this.fetchData(routeStoreResponsavel, 'POST', data);
    }

    async editResponsavelAcordo(data) {
        let routeEditResponsavelParam;
        routeEditResponsavelParam = routeEditResponsavel.replace(':codigoResponsavel', data);
        return this.fetchData(routeEditResponsavelParam, 'GET');
    }
    
    async updateResponsavelAcordo(data) {
        let routeUpdateResponsavelParam;
        routeUpdateResponsavelParam = routeUpdateResponsavel.replace(':codigoResponsavel', data.ar101_codigo);
        return this.fetchData(routeUpdateResponsavelParam, 'POST', data);
    }
    
    async deleteResponsavelAcordo(row) {
        let routeDeleteResponsavelParam;
        routeDeleteResponsavelParam = routeDeleteResponsavel.replace(':codigoResponsavel', row);
        return this.fetchData(routeDeleteResponsavelParam, 'POST');
    }
}