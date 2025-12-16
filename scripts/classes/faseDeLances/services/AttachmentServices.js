export class AttachmentServices {
    constructor() {
        this.fileInput = document.getElementById('pdfFile');
        this.filenameInput = document.getElementById('filename');
        this.errorMessage = document.getElementById('errorMessage');
        this.successMessage = document.getElementById('successMessage');
        this.fileInfo = document.getElementById('fileInfo');
        this.clearButton = document.getElementById('clearFile');
        this.pdfFileBtn = document.getElementById('pdfFileBtn');
        this.saveFileBtn = document.getElementById('saveFileBtn');

        this.maxFileSize = 10 * 1024 * 1024; // 10 MB em bytes
        this.allowedTypes = ['application/pdf'];
        this.allowedExtensions = ['.pdf'];

        this.licitacoesItensAnexo = this.licitacoesItensAnexo.bind(this);
        this.saveFile = this.saveFile.bind(this);
        this.downloadFile = this.downloadFile.bind(this);
        this.removeFile = this.removeFile.bind(this);

        this.initializeEventListeners();
    }

    initializeEventListeners() {
        this.fileInput.addEventListener('change', (e) => this.handleFileSelect(e));
        this.clearButton.addEventListener('click', () => this.clearFile());
    }

    handleFileSelect(event) {
        const file = event.target.files[0];

        this.hideMessages();

        if (!file) {
            this.clearFile();
            return;
        }

        const validation = this.validateFile(file);

        if (!validation.isValid) {
            this.showError(validation.message);
            this.clearFile();
            return;
        }

        this.displayFileInfo(file);
        this.showSuccess(mensagens.pdfValidado);
    }

    validateFile(file) {
        if (this.fileInput.files.length > 1) {
            return {
                isValid: false,
                message: 'Por favor, selecione apenas um arquivo por vez.'
            };
        }

        const fileName = file.name.toLowerCase();
        const hasValidExtension = this.allowedExtensions.some(ext => fileName.endsWith(ext));

        if (!hasValidExtension) {
            return {
                isValid: false,
                message: 'Por favor, selecione apenas arquivos PDF (.pdf).'
            };
        }

        if (!this.allowedTypes.includes(file.type)) {
            return {
                isValid: false,
                message: mensagens.arquivoTipo
            };
        }

        if (file.size > this.maxFileSize) {
            const maxSizeMB = this.maxFileSize / (1024 * 1024);
            return {
                isValid: false,
                message: mensagens.arquivoGrande
            };
        }

        if (file.size === 0) {
            return {
                isValid: false,
                message: mensagens.arquivoVazio
            };
        }

        return { isValid: true };
    }

    displayFileInfo(file) {
        this.filenameInput.value = file.name;
        this.filenameInput.classList.add('has-file-67HGAA');

        document.getElementById('infoName').textContent = file.name;
        document.getElementById('infoSize').textContent = this.formatFileSize(file.size);
        document.getElementById('infoType').textContent = 'pdf';

        this.fileInfo.classList.add('show-67HGAA');
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';

        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));

        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    clearFile() {
        this.fileInput.value = '';
        this.filenameInput.value = '';
        this.filenameInput.placeholder = 'Nenhum arquivo selecionado';
        this.filenameInput.classList.remove('has-file-67HGAA');

        this.fileInfo.classList.remove('show-67HGAA');

        this.clearButton.style.display = 'none';
        this.fileInput.disabled = false;
        this.pdfFileBtn.disabled = false;
        this.saveFileBtn.classList.add('disabled');
        this.saveFileBtn.disabled = true;

        this.hideMessages();
    }

    showError(message) {
        this.errorMessage.textContent = message;
        this.errorMessage.style.display = 'block';
        this.successMessage.style.display = 'none';
    }

    showSuccess(message) {
        this.successMessage.textContent = message;
        this.successMessage.style.display = 'block';
        this.errorMessage.style.display = 'none';

        this.clearButton.style.display = '';
        this.fileInput.disabled = true;
        this.pdfFileBtn.disabled = true;
        this.saveFileBtn.classList.remove('disabled');
        this.saveFileBtn.disabled = false;
    }

    hideMessages() {
        this.errorMessage.style.display = 'none';
        this.successMessage.style.display = 'none';
    }

    getSelectedFile() {
        return this.fileInput.files[0] || null;
    }

    hasValidFile() {
        const file = this.getSelectedFile();
        if (!file) return false;

        const validation = this.validateFile(file);
        return validation.isValid;
    }

    async licitacoesItensAnexo(row = null) {
        const codigoLicitacao = document.getElementById('codigo').value;
        const tbody = document.getElementById("tabela-body-7GH8DF");
        const tabelaContainer = document.getElementById("tabela-container-7GH8DF");
        const hero = document.getElementById("hero-vazio-7GH8DF");
    
        try {
            openModal('anexarDocumento');
    
            hero.style.display = "flex";
            tabelaContainer.style.display = "none";
            
            hero.innerHTML = `
                <div class="spinner-7GH8DF"></div>
                <span>Carregando...</span>
            `;
    
            const formData = new FormData();
            formData.append('liclicita', codigoLicitacao);

            const response = await fetch(routeVerificarAnexo, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
    
            const result = await response.json();
    
            if (result.anexos.length > 0) {
                tbody.innerHTML = '';
                tabelaContainer.style.display = "block";
                hero.style.display = "none";
    
                const tr = document.createElement("tr");
        
                const tdCodigo = document.createElement("td");
                tdCodigo.textContent = result.anexos[0].pc98_sequencial;
                tr.appendChild(tdCodigo);
        
                const tdDescricao = document.createElement("td");
                tdDescricao.textContent = result.anexos[0].pc98_nomearquivo;
                tr.appendChild(tdDescricao);
        
                const tdAcao = document.createElement("td");
        
                const btnDownload = document.createElement("button");
                btnDownload.textContent = "Download";
                btnDownload.className = "btn-7GH8DF btn-download-7GH8DF";
                btnDownload.id = "downloadFileBtn";
                btnDownload.setAttribute("onclick", `downloadFile(${result.anexos[0].pc98_sequencial}, ${result.anexos[0].pc98_codorc})`);

                const btnRemover = document.createElement("button");
                btnRemover.textContent = "Remover";
                btnRemover.className = "btn-7GH8DF btn-remover-7GH8DF";
                btnRemover.id = "removeFileBtn";
                btnRemover.setAttribute("onclick", `removeFile(${result.anexos[0].pc98_sequencial})`);

                tdAcao.appendChild(btnDownload);
                tdAcao.appendChild(btnRemover);
                tdAcao.className = "td-acao-7GH8DF";
                tr.appendChild(tdAcao);
        
                tbody.appendChild(tr);
            } else {
                hero.innerHTML = mensagens.semDocumento;
                hero.style.display = "flex";
                tabelaContainer.style.display = "none";
            }
    
        } catch (error) {
            console.error('Erro no upload:', error);
            hero.innerHTML = "Erro ao carregar anexos.";
        }
    } 

    async saveFile() {
        const codigoLicitacao = document.getElementById('codigo').value;

        const file = this.getSelectedFile();
        if (!file) {
            this.showError('Nenhum arquivo selecionado.');
            return;
        }

        if (!this.hasValidFile()) {
            this.showError(mensagens.arquivoInvalido);
            return;
        }

        this.toggleSaveButton(true);

        try {
            const formData = new FormData();
            formData.append('pdf_file', file);
            formData.append('liclicita', codigoLicitacao);

            const response = await fetch(routeAnexarDocumentoLicitacao, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const result = await response.json();

            if (!this.checkStatusResponse(response.status, result)) {
                this.showError(result.error || 'Erro ao salvar arquivo.');
                return;
            }

            const processSuccess = await this.processUploadedFile(result);
            
            if (processSuccess) {
                this.licitacoesItensAnexo();
                this.clearFile();
                createToast('Arquivo salvo com sucesso!', 'success', 4000);
            } else {
                this.showError('Erro ao processar o arquivo.');
            }

        } catch (error) {
            console.error('Erro no upload:', error);
            this.showError(mensagens.erroConexao);

        } finally {
            this.toggleSaveButton(false);
            setTimeout(() => {
                this.clearFile();
            }, 4000);
        }
    }

    async processUploadedFile(result) {
        const oParam = {
            sExecuta: 'processar',
            codorc: result.codorc,
            sNomeArquivo: result.file,
            arquivo: result.filePath,
            sCaminhoArquivo: result.filePath
        };

        try {
            const response = await fetch(routeBase + '/w/1/lic1_pcrocamanexos.RPC.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'json=' + encodeURIComponent(JSON.stringify(oParam))
            });

            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            const oRetorno = await response.json();
            return oRetorno.status === 1;
        } catch (e) {
            console.error('Erro no processamento:', e);
            return false;
        }
    }

    async downloadFile(sequencial, codorc) {
        if (!confirm('Deseja realizar o download do documento?')) {
            return false;
        }

        const oParametros = {
            sExecuta: 'download',
            sequencial: sequencial,
            codorc: codorc
        };

        try {
            const response = await fetch(routeBase + '/w/1/lic1_pcrocamanexos.RPC.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'json=' + encodeURIComponent(JSON.stringify(oParametros))
            });

            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            const oRetorno = await response.json();
            window.open(routeBase + "/w/1/db_download.php?arquivo=" + oRetorno.nomearquivo);
            return oRetorno.status === 1;
        } catch (error) {
            console.error("Erro no download:", error);
            alert("Erro ao tentar realizar o download do documento. (#8787GHJ)");
        } finally {
            this.toggleDownloadButton(false);
        }
    }

    async removeFile(sequencial) {
        if (!confirm(mensagens.confirmaExclusao)) {
            return false;
        }

        const oParametros = {
            sExecuta: 'excluirDocumentos',
            sequencial: sequencial
        };

        this.toggleRemoveButton(true);
        
        try {
            const response = await fetch(routeBase + '/w/1/lic1_pcrocamanexos.RPC.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'json=' + encodeURIComponent(JSON.stringify(oParametros))
            });

            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            const oRetorno = await response.json();
            return oRetorno.status === 1;
        } catch (e) {
            console.error('Erro no processamento:', e);
            alert(mensagens.erroExclusao);
        } finally {
            this.licitacoesItensAnexo();
            this.toggleRemoveButton(false);
        }
    }

    toggleSaveButton(isSaving) {
        this.saveFileBtn.disabled = isSaving;
        this.saveFileBtn.innerHTML = isSaving ? '<span class="spinner-btn-7GH8DF"></span> Salvando...' : 'Salvar';
        if (isSaving) this.hideMessages();
    }

    toggleDownloadButton(isDownloading) {
        document.getElementById('downloadFileBtn').disabled = isDownloading;
        document.getElementById('downloadFileBtn').innerHTML = isDownloading ? '<span class="spinner-btn-7GH8DF"></span> Baixando...' : 'Download';
        if (isDownloading) this.hideMessages();
    }

    toggleRemoveButton(isRemoving) {
        document.getElementById('removeFileBtn').disabled = isRemoving;
        document.getElementById('removeFileBtn').innerHTML = isRemoving ? '<span class="spinner-btn-7GH8DF"></span> Removendo...' : 'Remover';
        if (isRemoving) this.hideMessages();
    }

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