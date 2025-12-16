window.initAutocompleteBlade = function (wrapper) {
  const id = wrapper.getAttribute('data-autocomplete');
  const endpoint = wrapper.getAttribute('data-endpoint');
  const nameInput = document.getElementById(id + '-name');
  const idInput = document.getElementById(id + '-id');
  const results = document.getElementById(id + '-results');

  async function fetchData(query) {
    try {
      const response = await fetch(endpoint + '?query=' + encodeURIComponent(query));
      if (!response.ok) {
        const err = await response.text();
        console.error('Erro HTTP', response, err);
        throw new Error(err);
      }
      return await response.json();
    } catch (err) {
      return [];
    }
  }

  function renderResults(data) {
    results.innerHTML = '';
    results.classList.remove('hidden');

    if (!data || data.length === 0) {
      results.innerHTML = '<p class="w-100 p-2 text-sm text-gray-500">Nenhum resultado encontrado.</p>';
      return;
    }

    if (/^\d+$/.test(nameInput.value.trim())) {
      const item = data[0];
      if (item) {
        nameInput.value = item.descr;
        idInput.value = item.id;
      }
      window.dispatchEvent(new CustomEvent('autocomplete-selected-'+id, {
        detail: item
      }));
      results.innerHTML = '';
      results.classList.add('hidden');
      return;
    }

    data.forEach(item => {
      const div = document.createElement('div');
      div.textContent =  item.id + ' - '+item.descr  ;
      div.className = 'w-100 p-2 cursor-pointer hover:bg-gray-100 transition-colors duration-200';
      div.addEventListener('click', function () {
        idInput.value = item.id;
        nameInput.value = item.descr;
        results.innerHTML = '';
        results.classList.add('hidden');
      });
      results.appendChild(div);

      window.dispatchEvent(new CustomEvent('autocomplete-selected-'+id, {
        detail: item
      }));
    });
  }

  nameInput.addEventListener('input', async function () {
    const query = nameInput.value.trim();
    results.innerHTML = '';
    results.classList.add('hidden');

    if (query.length === 0) {
      idInput.value = '';
      return;
    }

    const data = await fetchData(query);
    renderResults(data);
  });

  nameInput.addEventListener('blur', function () {
    setTimeout(() => results.classList.add('hidden'), 200);
  });

  idInput.addEventListener('blur', async function () {

    const query = idInput.value.trim();

    if (query.length === 0) {
      nameInput.value = '';
      return;
    }

    const data = await fetchData(query);

    if (Object.keys(data).length !== 0) {
      nameInput.value = data.descr;
      idInput.value = data.id;
    }
  });
};



