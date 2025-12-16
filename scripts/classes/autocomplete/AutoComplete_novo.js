function initAutocomplete({
  inputSelector,
  codeSelector,
  listSelector,
  rpcUrl,
  minChars = 3,
  debounceMs = 300,
  remote = true,
  method,
  onSelect = null 
}) {

  const input = document.querySelector(inputSelector);
  const codeInput = document.querySelector(codeSelector);
  const list = document.querySelector(listSelector);

  if (!input || !codeInput || !list) throw new Error('Seletores inválidos ao inicializar autocomplete.');

  let activeIndex = -1;
  let items = []; 
  let abortController = null;
  let cache = new Map(); 

  function debounce(fn, ms) {
    let t;
    return (...args) => {
      clearTimeout(t);
      t = setTimeout(() => fn(...args), ms);
    };
  }

  function normalizeText(s = '') {
    return s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  }

  function buildList(domItems) {
    list.innerHTML = '';

    const frag = document.createDocumentFragment();

    domItems.forEach((it, idx) => {
      const li = document.createElement('li');
      li.role = 'option';
      li.tabIndex = -1;
      li.dataset.code = it.code;
      li.dataset.desc = it.desc;
      if (it.extra !== undefined) li.dataset.extra = it.extra;
      li.textContent = it.displayText; 
      li.setAttribute('aria-selected', 'false');

      li.addEventListener('click', (e) => {
        try {
          handleSelect(it, li, instanceRef);
        } catch (err) {
          defaultOnSelect(it, li);
        }
      });

      frag.appendChild(li);
    });
    list.appendChild(frag);
    list.hidden = domItems.length === 0;
  }

  function defaultOnSelect(item, li) {
    input.value = item.desc || item.displayText || '';
    codeInput.value = item.code || '';
    hideList();
  }

  const handleSelect = typeof onSelect === 'function' ? onSelect : defaultOnSelect;

  function hideList() {
    activeIndex = -1;
    list.hidden = true;
    list.innerHTML = '';
  }

  function showList() {
    list.hidden = false;
  }

  async function fetchRemote(query) {
    if (cache.has(query)) return cache.get(query);
    if (abortController) abortController.abort();
    abortController = new AbortController();

    const bodyObj = {
      exec: method,
      iDescricao: query,

      inputField: document.querySelector(inputSelector).id || null,
      inputCodigo: document.querySelector(codeSelector).id || null,
      ulField: document.querySelector(listSelector).id || null
    };

    try {
      const res = await fetch(rpcUrl, {
        method: 'POST',
        body: 'json=' + encodeURIComponent(JSON.stringify(bodyObj)),
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        signal: abortController.signal
      });
      if (!res.ok) return [];

      const data = await res.json(); 

      const normalized = (data.oDados || []).map(d => {
        const code = String(d.campo1 || '');
        const desc = String(d.campo2 || '');
        const extra = d.campo3 || '';
        const display = code + '  -  ' + desc + (extra ? '  -  ' + extra : '');
        return { code, desc, extra, displayText: display };
      });

      cache.set(query, normalized);
      return normalized;
    } catch (err) {
      if (err.name === 'AbortError') return [];
      return [];
    }
  }


  const handleInput = debounce(async function (e) {
    const q = e.target.value.trim();
    if (q.length < minChars) {
      hideList();
      codeInput.value = q.length === 0 ? '' : codeInput.value;
      return;
    }

    const normalizedQuery = normalizeText(q);

    if (remote) {
      const dataItems = await fetchRemote(q); 
      items = dataItems.filter(it => normalizeText(it.displayText).includes(normalizedQuery));
    } else {
      items = [];
    }

    if (items.length === 0) {
      hideList();
      return;
    }

    buildList(items);
    showList();
    activeIndex = -1;
  }, debounceMs);

  function onDocClick(e) {
    if (!list.contains(e.target) && e.target !== input) hideList();
  }

  input.removeEventListener('input', handleInput);
  input.addEventListener('input', handleInput);
  document.removeEventListener('click', onDocClick);
  document.addEventListener('click', onDocClick);

  const instanceRef = {
    destroy() {
      input.removeEventListener('input', handleInput);
      input.removeEventListener('keydown', onKeyDown);
      document.removeEventListener('click', onDocClick);
      list.innerHTML = '';
      if (abortController) abortController.abort();
    },

    selectItem(item) {
      handleSelect(item, null, instanceRef);
    }
  };

  return instanceRef;
}
