class Accordion {
    constructor(selector, options = {}) {
        this.selector = selector;
        this.options = {
            singleOpen: true,
            onOpen: null,
            onClose: null,
            ...options
        };

        this.counter = 1;
        this.initializeExistingAccordions();
        this.observeDOM();
    }

    initializeExistingAccordions() {
        const accordions = document.querySelectorAll(this.selector);
        accordions.forEach(accordion => {
            if (!accordion.dataset.accordionInitialized) {
                accordion.dataset.accordionInitialized = 'true';
                this.initAccordion(accordion);
            }
        });
    }

    initAccordion(accordion) {
        const items = accordion.querySelectorAll('.accordion-item');
        items.forEach(item => {
            const header = item.querySelector('.accordion-header');
            if (!header) return;

            if (!header.dataset.accordionHeaderBound) {
                header.addEventListener('click', () => this.toggleAccordion(item, items));
                header.dataset.accordionHeaderBound = 'true';
            }
        });
    }

    // Retorna tempo de transição (ms). Se el for null, retorna 0.
    getTransitionTime(el) {
        if (!el) return 0;
        const style = window.getComputedStyle(el);
        // transitionDuration e transitionDelay podem conter vários valores (ex: "0.3s, 0.2s")
        const durations = style.transitionDuration.split(',').map(s => parseFloat(s) || 0);
        const delays = style.transitionDelay.split(',').map(s => parseFloat(s) || 0);
        const maxDuration = Math.max(...durations);
        const maxDelay = Math.max(...delays);
        return (maxDuration + maxDelay) * 1000;
    }

    // Fecha um item e resolve quando a animação termina (ou imediatamente se não houver transição).
    closeItem(item) {
        return new Promise(resolve => {
            const content = item.querySelector('.accordion-content');
            const header = item.querySelector('.accordion-header');

            // Se não tiver conteúdo, só remove classes e resolve
            if (!content) {
                item.classList.remove('open');
                if (header) header.classList.remove('active');
                if (typeof this.options.onClose === 'function') this.options.onClose(item);
                resolve();
                return;
            }

            // Garante que podemos medir a altura (se estava display:none, colocamos block temporariamente)
            const computed = window.getComputedStyle(content);
            if (computed.display === 'none') {
                content.style.display = 'block';
            }

            content.style.overflow = 'hidden';

            // define altura inicial igual ao scrollHeight atual
            const startHeight = content.scrollHeight;
            content.style.height = startHeight + 'px';

            // força reflow para garantir leitura correta
            // eslint-disable-next-line no-unused-expressions
            content.offsetHeight;

            const transitionTime = this.getTransitionTime(content);
            // se não há transição, fecha imediatamente
            if (transitionTime === 0) {
                content.style.display = 'none';
                content.style.height = '';
                content.style.overflow = '';
                content.style.opacity = '';
                content.style.padding = '';
                item.classList.remove('open');
                if (header) header.classList.remove('active');
                if (typeof this.options.onClose === 'function') this.options.onClose(item);
                resolve();
                return;
            }

            // anima para 0
            requestAnimationFrame(() => {
                content.style.height = '0px';
                content.style.opacity = '0';
                content.style.padding = '0px';
            });

            let done = false;
            const finish = () => {
                if (done) return;
                done = true;
                content.style.display = 'none';
                content.style.height = '';
                content.style.overflow = '';
                content.style.opacity = '';
                content.style.padding = '';
                item.classList.remove('open');
                if (header) header.classList.remove('active');
                if (typeof this.options.onClose === 'function') this.options.onClose(item);
                resolve();
            };

            const onTransitionEnd = (e) => {
                if (e.target !== content) return;
                content.removeEventListener('transitionend', onTransitionEnd);
                finish();
            };
            content.addEventListener('transitionend', onTransitionEnd);

            // fallback caso transitionend não dispare
            setTimeout(() => {
                finish();
            }, transitionTime + 60);
        });
    }

    // Abre um item e resolve quando a animação termina (ou imediatamente se não houver transição).
    openItem(item) {
        return new Promise(resolve => {
            const content = item.querySelector('.accordion-content');
            const header = item.querySelector('.accordion-header');

            if (!content) {
                item.classList.add('open');
                if (header) header.classList.add('active');
                if (typeof this.options.onOpen === 'function') this.options.onOpen(item);
                const accordionOpenedEvent = new CustomEvent('accordionOpened', {
                    detail: { item: item, header: header ? header.innerText : '' }
                });
                item.dispatchEvent(accordionOpenedEvent);
                resolve();
                return;
            }

            // prepara para animar
            content.style.display = 'block';
            content.style.overflow = 'hidden';
            content.style.height = '0px';
            content.style.opacity = '0';
            content.style.padding = '0px';

            // força reflow
            // eslint-disable-next-line no-unused-expressions
            content.offsetHeight;

            const targetHeight = content.scrollHeight;
            const transitionTime = this.getTransitionTime(content);

            // caso conteúdo seja vazio ou sem transição, abre sem animação
            if (targetHeight === 0 || transitionTime === 0) {
                content.style.height = 'auto';
                content.style.opacity = '1';
                content.style.padding = '15px';
                item.classList.add('open');
                if (header) header.classList.add('active');
                if (typeof this.options.onOpen === 'function') this.options.onOpen(item);
                const accordionOpenedEvent = new CustomEvent('accordionOpened', {
                    detail: { item: item, header: header ? header.innerText : '' }
                });
                item.dispatchEvent(accordionOpenedEvent);
                resolve();
                return;
            }

            requestAnimationFrame(() => {
                content.style.height = targetHeight + 'px';
                content.style.opacity = '1';
                content.style.padding = '15px';
            });

            let done = false;
            const finish = () => {
                if (done) return;
                done = true;
                content.style.height = 'auto';
                content.removeEventListener('transitionend', onTransitionEnd);
                item.classList.add('open');
                if (header) header.classList.add('active');
                if (typeof this.options.onOpen === 'function') this.options.onOpen(item);
                const accordionOpenedEvent = new CustomEvent('accordionOpened', {
                    detail: { item: item, header: header ? header.innerText : '' }
                });
                item.dispatchEvent(accordionOpenedEvent);
                resolve();
            };

            const onTransitionEnd = (e) => {
                if (e.target !== content) return;
                finish();
            };
            content.addEventListener('transitionend', onTransitionEnd);

            // fallback
            setTimeout(() => {
                finish();
            }, transitionTime + 60);
        });
    }

    // toggle agora é async ? fecha todos (se singleOpen) aguardando finalização, depois abre
    async toggleAccordion(item, items) {
        const isOpen = item.classList.contains('open');

        if (this.options.singleOpen && !isOpen) {
            // Fecha todos os outros ao mesmo tempo
            items.forEach(otherItem => {
                if (otherItem !== item && otherItem.classList.contains('open')) {
                    this.closeItem(otherItem);
                }
            });

            // Abre o novo imediatamente (sobreposição de animações)
            await this.openItem(item);
        } else {
            if (isOpen) {
                await this.closeItem(item);
            } else {
                await this.openItem(item);
            }
        }
    }

    observeDOM() {
        this.observer = new MutationObserver(() => {
            this.initializeExistingAccordions();
        });

        this.observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    refresh() {
        this.initializeExistingAccordions();
    }

    addItem(html) {
        const accordionEl = document.querySelector(this.selector);
        if (!accordionEl) {
            console.warn('Elemento accordion não encontrado para adicionar item.');
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const item = wrapper.firstElementChild;

        if (!item || !item.classList.contains('accordion-item')) {
            console.warn('O HTML fornecido não contém uma .accordion-item válida.');
            return;
        }

        accordionEl.appendChild(item);
        // inicializa apenas o novo item (para não re-binder tudo)
        const header = item.querySelector('.accordion-header');
        if (header && !header.dataset.accordionHeaderBound) {
            header.addEventListener('click', () => this.toggleAccordion(item, accordionEl.querySelectorAll('.accordion-item')));
            header.dataset.accordionHeaderBound = 'true';
        }
    }

    clearAll() {
        const accordionEl = document.querySelector(this.selector);
        if (!accordionEl) return;

        const items = accordionEl.querySelectorAll('.accordion-item');
        items.forEach(item => item.remove());
        this.counter = 1;
    }

    setOpenCallback(callback) {
        if (typeof callback === 'function') {
            this.options.onOpen = callback;
        } else {
            console.warn('Callback deve ser uma função.');
        }
    }

    setCloseCallback(callback) {
        if (typeof callback === 'function') {
            this.options.onClose = callback;
        } else {
            console.warn('Callback deve ser uma função.');
        }
    }
}


// Exemplo de uso
//new Accordion('.accordion', { singleOpen: true });
