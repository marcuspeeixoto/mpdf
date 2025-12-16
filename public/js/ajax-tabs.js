window.initAjaxTable = function (id, rota) {
  const tableContainer = document.getElementById("tableContainer-" + id);
  const form = document.getElementById("filterForm-" + id);
  const btnReset = document.getElementById("btnReset-" + id);
  if (!tableContainer) return;

  // ==========================
  // PAGINAÇÃO
  // ==========================
  function bindPagination() {
    const links = tableContainer.querySelectorAll(".pagination a");
    links.forEach(link => {
      link.addEventListener("click", function (e) {
        e.preventDefault();
        loadData(this.href);
      });
    });
  }

  // ==========================
  // FUNÇÃO PRINCIPAL DE CARGA
  // ==========================
  function loadData(url) {
    tableContainer.innerHTML = '<div class="text-center p-3">⌛ Carregando...</div>';

    // monta a querystring com os filtros, se existir
    let query = "";
    if (form) {
      const formData = new FormData(form);
      const params = new URLSearchParams(formData).toString();
      if (params) {
        query = (url.includes("?") ? "&" : "?") + params;
      }
    }

    fetch(url + query, {
      headers: {
        "X-Requested-With": "XMLHttpRequest",
        "Accept": "text/html"
      },
      credentials: "same-origin"
    })
      .then(resp => resp.text())
      .then(html => {
        tableContainer.innerHTML = html;
        bindPagination();
        initAjaxDelete(tableContainer);
      })
      .catch(err => {
        tableContainer.innerHTML = '<div class="text-danger p-3">Erro ao carregar dados</div>';
      });
  }

  // ==========================
  // FILTRO (submit do form)
  // ==========================
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      loadData(rota); // carrega a tabela aplicando filtros
    });
  }

  // ==========================
  // LIMPAR FILTROS
  // ==========================
  if (btnReset) {
    btnReset.addEventListener("click", function () {
      form.reset();
      loadData(rota);
    });
  }

  // ==========================
  // CARREGAMENTO INICIAL
  // ==========================
  loadData(rota);
};


// Delete com SweetAlert
function initAjaxDelete(container) {
  container.querySelectorAll('form[data-ajax-form-delete]').forEach(form => {
    if (form.dataset.deleteInitialized) return;
    form.dataset.deleteInitialized = "true";

    form.addEventListener("submit", function (e) {
      e.preventDefault();

      Swal.fire({
        title: "Confirmação",
        text: form.dataset.confirm || "Tem certeza que deseja excluir?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sim, excluir!",
        cancelButtonText: "Cancelar"
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(form.action, {
            method: form.method,
            headers: {
              "X-Requested-With": "XMLHttpRequest",
              "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            body: new FormData(form)
          })
            .then(res => res.json())
            .then(data => {

              if (data.success) {
                Swal.fire("Excluído!", data.success, "success");
                form.closest("tr")?.remove();
              } else {
                Swal.fire("Erro!", data.error || "Falha ao excluir.", "error");
              }
            })
            .catch(err => {
              Swal.fire("Erro!", "Não foi possível processar a exclusão.", "error");
            });
        }
      });
    });
  });
}
