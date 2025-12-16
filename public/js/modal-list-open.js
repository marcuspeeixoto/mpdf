window.openListModal = async function(button) {
  const url = button.dataset.action;
  const modalBody = document.getElementById('modalListBody');
  const modal = new bootstrap.Modal(document.getElementById('modalList'));

  modalBody.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border text-success" role="status"></div>
        </div>`;
  modal.show();

  try {
    const res = await fetch(url, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'text/html'
      }
    });

    if (!res.ok) throw new Error('Erro ao carregar dados.');

    const html = await res.text();
    modalBody.innerHTML = html;
  } catch (error) {
    modalBody.innerHTML = `
            <div class="alert alert-danger text-center">
                ${error.message}
            </div>`;
  }
}
