function initIngredientsAutocomplete() {
  const root = document.getElementById('ingredient-autocomplete');
  if (!root) return;

  const input = document.getElementById('ingredient-input');
  const suggestions = document.getElementById('ingredient-suggestions');
  const chips = document.getElementById('ingredient-chips');

  const selected = new Map();

  // initialize from existing hidden inputs and chips (server-rendered)
  document.querySelectorAll('input[name="ingredients[]"]').forEach(h => {
    const id = parseInt(h.value, 10);
    if (!selected.has(id)) selected.set(id, { id, name: `#${id}` });
  });
  chips.querySelectorAll('[data-ingredient-id]').forEach(chipEl => {
    const id = parseInt(chipEl.getAttribute('data-ingredient-id'), 10);
    const name = chipEl.querySelector('[data-ingredient-name]')?.textContent?.trim() || `#${id}`;
    selected.set(id, { id, name });
  });

  let controller = null;
  let debounceTimer = null;

  function debounce(fn, wait) {
    return function(...args) {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => fn.apply(this, args), wait);
    }
  }

  function hideSuggestions() {
    suggestions.classList.add('hidden');
    suggestions.innerHTML = '';
  }

  function renderChips() {
    chips.innerHTML = '';
    // remove old hidden inputs
    document.querySelectorAll('input[name="ingredients[]"]').forEach(el => el.remove());
    selected.forEach(item => {
      const chip = document.createElement('span');
      chip.className = 'inline-flex items-center gap-2 px-2 py-1 bg-[#f5f5f4] border border-[#e3e3e0] rounded-full text-sm';
      chip.setAttribute('data-ingredient-id', String(item.id));
      chip.innerHTML = `<span data-ingredient-name>${item.name}</span><button type="button" aria-label="Odebrat" class="ml-1 text-[#9b9a97] hover:text-[#1b1b18]">&times;</button>`;
      chip.querySelector('button').addEventListener('click', () => {
        selected.delete(item.id);
        renderChips();
      });
      chips.appendChild(chip);

      const hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = 'ingredients[]';
      hidden.value = item.id;
      chips.parentElement.appendChild(hidden);
    });
  }

  async function search(query) {
    if (controller) controller.abort();
    controller = new AbortController();
    const url = new URL(window.LaravelRoutes?.ingredientsSearch || '/ingredients-search', window.location.origin);
    if (query) url.searchParams.set('q', query);
    try {
      const res = await fetch(url.toString(), { signal: controller.signal, headers: { 'Accept': 'application/json' }});
      if (!res.ok) throw new Error('Network error');
      const items = await res.json();
      renderSuggestions(items);
    } catch (e) {
      if (e.name !== 'AbortError') {
        hideSuggestions();
      }
    }
  }

  function renderSuggestions(items) {
    suggestions.innerHTML = '';
    if (!items.length) {
      hideSuggestions();
      return;
    }
    items.forEach(item => {
      if (selected.has(item.id)) return;
      const option = document.createElement('div');
      option.className = 'px-3 py-2 hover:bg-[#f9fafb] cursor-pointer text-sm';
      option.innerHTML = `<div class="font-medium">${item.name}</div>` + (item.note ? `<div class="text-xs text-[#706f6c]">${item.note}</div>` : '');
      option.addEventListener('click', () => {
        selected.set(item.id, item);
        renderChips();
        hideSuggestions();
        input.value = '';
        input.focus();
      });
      suggestions.appendChild(option);
    });
    if (suggestions.children.length) {
      suggestions.classList.remove('hidden');
    } else {
      hideSuggestions();
    }
  }

  input?.addEventListener('input', debounce((e) => {
    const q = e.target.value.trim();
    if (!q) { hideSuggestions(); return; }
    search(q);
  }, 200));

  input?.addEventListener('focus', () => {
    const q = input.value.trim();
    if (q) search(q);
  });

  document.addEventListener('click', (e) => {
    if (!suggestions.contains(e.target) && e.target !== input) {
      hideSuggestions();
    }
  });

  // initial render from server state
  renderChips();
}

document.addEventListener('DOMContentLoaded', initIngredientsAutocomplete);


