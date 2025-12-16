<form id="{{ $formAjaxId }}" action="{{ $formAjaxAction }}" method="POST" data-ajax-form>
    @csrf
    @if(in_array(strtoupper($formAjaxMethod), ['PUT','DELETE']))
        @method($formAjaxMethod)
    @endif
    {{ $slot }}
    <button type="submit" class="btn btn-success mt-3">{{ $formAjaxSubmitLabel }}</button>
</form>
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function(e) {
            const form = e.target.closest("form[data-ajax-form]");
            if (!form) return;
            // -------------------------
            // Inicializa Flatpickr
            // -------------------------
            form.querySelectorAll('input[type="date"], .flatpickr').forEach(input => {
                flatpickr(input, { dateFormat: "d/m/Y" });
            });

            // -------------------------
            // Exibição de erros
            // -------------------------
            function showErrors(errors) {
                let html = '<ul class="text-start m-0 p-0">';
                for (const key in errors) {
                    if (errors.hasOwnProperty(key)) {
                        errors[key].forEach(msg => {
                            html += `<li>${msg}</li>`;
                        });
                    }
                }
                html += '</ul>';

                Swal.fire({
                    icon: 'error',
                    title: 'Erros de Validação',
                    html: html,
                    confirmButtonText: 'Ok'
                });
            }

            // -------------------------
            // Submissão via AJAX
            // -------------------------
            form.addEventListener('submit', function(event) {

                event.preventDefault();

                const submitButton = form.querySelector('button[type="submit"]');
                submitButton.disabled = true;
                submitButton.innerHTML = 'Enviando...';

                // Limpa estados anteriores
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

                const formData = new FormData(form);
                let url = form.action;

                // Método do form (GET/POST)
                let method = form.getAttribute('method').toUpperCase();

                // Se Laravel criou _method (PUT/DELETE), substitui
                const overrideMethod = form.querySelector('input[name="_method"]');
                if (overrideMethod) {
                    method = overrideMethod.value.toUpperCase();
                }

                // Configuração base
                let options = {
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                };

                if (method === 'GET') {
                    // Query string
                    const params = new URLSearchParams(formData).toString();
                    url = form.action + (form.action.includes('?') ? '&' : '?') + params;
                    options.method = 'GET';
                } else {
                    // Sempre envia como POST; Laravel interpreta _method
                    options.method = 'POST';
                    options.body = formData;
                }

                fetch(url, options)
                    .then(async res => {
                        submitButton.disabled = false;
                        submitButton.innerHTML = '{{ $formAjaxSubmitLabel }}';

                        const contentType = (res.headers.get("content-type") || "").toLowerCase();
                        // --- Caso JSON (ex: API, validação, mensagens customizadas) ---
                        if (contentType.indexOf("application/json") !== -1) {
                            const data = await res.json();

                            if (res.status === 422 && data.errors) {

                                // Erros de validação do Laravel
                                for (const field in data.errors) {
                                    const input = form.querySelector(`[name="${field}"]`);
                                    if (input) input.classList.add('is-invalid');
                                }
                                showErrors(data.errors);
                                return;
                            }

                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso',
                                    text: data.success,
                                    confirmButtonText: 'Ok'
                                });
                                form.reset();
                                return;
                            }

                            if (data.error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: data.error,
                                    confirmButtonText: 'Ok'
                                });
                                return;
                            }
                        }

                        // --- Caso HTML (view renderizada, redirect, etc) ---
                        const html = await res.text();
                        const container = document.getElementById("ajax-result") || document.body;
                        container.innerHTML = html;
                    })
                    .catch(err => {
                        submitButton.disabled = false;
                        submitButton.innerHTML = '{{ $formAjaxSubmitLabel }}';
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'Ocorreu um erro ao processar sua requisição.',
                            confirmButtonText: 'Ok'
                        });
                        console.error("Erro AJAX:", err);
                    });
            });
        });
    </script>
@endpush
