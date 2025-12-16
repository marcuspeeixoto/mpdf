document.addEventListener('DOMContentLoaded', () => {

  // ==========================
  // AUTOCOMPLETE (já existente)
  // ==========================
  document.querySelectorAll('[data-autocomplete]').forEach(initAutocompleteBlade);

  // ==================================
  // RECARREGAR página ao fechar modal
  // ==================================
  document.querySelectorAll('.modal[data-reload="true"]').forEach(modal => {
    modal.addEventListener("hidden.bs.modal", () => location.reload());
  });

  // =====================================================
  // DELETE via AJAX
  // =====================================================
  document.addEventListener('submit', async function (e) {
    const form = e.target;
    if (!form.matches('[data-ajax-form-delete]')) return;

    e.preventDefault();
    const confirmar = form.dataset.confirm || 'Tem certeza que deseja excluir?';
    const confirmed = await Swal.fire({
      title: confirmar,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sim',
      cancelButtonText: 'Cancelar',
      reverseButtons: true,
    });

    if (!confirmed.isConfirmed) return;

    await sendAjaxForm(form, () => form.closest('tr')?.remove());
  }, true);


  // =====================================================
  // CREATE e UPDATE via AJAX
  // =====================================================
  document.addEventListener('submit', async function (e) {
    const form = e.target;
    if (!form.matches('[data-ajax-form]')) return;

    e.preventDefault();
    await sendAjaxForm(form, () => {
      const modal = form.closest('.modal');
      if (modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        bsModal?.hide();
      }
      location.reload();
    });
  }, true);


  // =====================================================
  // Função utilitária genérica para enviar formulários AJAX
  // =====================================================
  async function sendAjaxForm(form, onSuccess) {
    const fd = new FormData(form);
    const token = document.querySelector('meta[name="csrf-token"]').content;

    try {
      const res = await fetch(form.action, {
        method: form.method,
        body: fd,
        headers: {
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      });

      let data;
      const contentType = res.headers.get('content-type');

      // 🔍 Verifica se a resposta é JSON antes de tentar parsear
      if (contentType && contentType.includes('application/json')) {
        data = await res.json();
      } else {
        const text = await res.text();
        console.error('⚠️ Resposta não JSON recebida:', text);
        throw new Error('A resposta não é JSON. O servidor pode ter retornado HTML ou erro 500.');
      }

      // ✅ Sucesso
      if (res.ok && (data.success || data.ok)) {
        await Swal.fire('Sucesso', data.success || 'Operação realizada com sucesso!', 'success');
        // Se o back-end enviou uma URL de redirecionamento
        if (data.redirect) {
          window.location.href = data.redirect;
          return;
        }
        if (typeof onSuccess === 'function') onSuccess(data);
        return;
      }

      // ⚠️ Erros de validação
      if (data.errors) {
        const errorsHtml = Object.values(data.errors).map(e => `<li>${e.join('<br>')}</li>`).join('');
        Swal.fire({
          title: 'Erros de validação',
          html: `<ul class="text-start">${errorsHtml}</ul>`,
          icon: 'error'
        });
        return;
      }

      // ⚠️ Outros erros conhecidos
      Swal.fire('Erro', data.message || 'Falha ao processar a requisição.', 'error');

    } catch (err) {
      console.log('Debug:', err);
      Swal.fire('Erro', 'Erro de rede/servidor: ' + err.message, 'error');
    }
  }


});

