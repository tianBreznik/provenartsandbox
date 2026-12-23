const INVENTAR_RESULTS_ID = 'inventar-results';
const form = document.querySelector('form.inventar-filters[data-inventar-live-form]');
let inventarAbort;
let searchTimer;

async function inventarSwap(url) {
  const target = document.getElementById(INVENTAR_RESULTS_ID);

  if (! target || ! (form instanceof HTMLFormElement)) {
    form?.submit();

    return;
  }

  inventarAbort?.abort();
  inventarAbort = new AbortController();
  target.setAttribute('aria-busy', 'true');

  try {
    const response = await fetch(url, { signal: inventarAbort.signal, credentials: 'same-origin' });

    if (! response.ok) {
      throw new Error('inventar fetch failed');
    }

    const next = new DOMParser()
      .parseFromString(await response.text(), 'text/html')
      .getElementById(INVENTAR_RESULTS_ID);

    if (! next) {
      throw new Error('inventar fragment missing');
    }

    target.innerHTML = next.innerHTML;
    history.replaceState(history.state, '', url);
  } catch (error) {
    if (error?.name !== 'AbortError') {
      form.submit();
    }
  } finally {
    target.removeAttribute('aria-busy');
  }
}

function inventarUrlFromForm() {
  const url = new URL(form.action, window.location.origin);

  url.search = '';

  for (const [key, value] of new FormData(form).entries()) {
    const trimmed = String(value).trim();

    if (trimmed !== '') {
      url.searchParams.append(key, trimmed);
    }
  }

  return url;
}

if (form instanceof HTMLFormElement) {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    clearTimeout(searchTimer);
    inventarSwap(inventarUrlFromForm());
  });

  form.addEventListener('change', (event) => {
    if (event.target instanceof HTMLInputElement && event.target.type === 'checkbox') {
      inventarSwap(inventarUrlFromForm());
    }
  });

  form.querySelector('.inventar-filter-search-input')?.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => inventarSwap(inventarUrlFromForm()), 400);
  });

  document.addEventListener('click', (event) => {
    const link = event.target instanceof Element
      ? event.target.closest(`#${INVENTAR_RESULTS_ID} .archive-pagination a`)
      : null;

    if (link instanceof HTMLAnchorElement) {
      event.preventDefault();
      inventarSwap(new URL(link.href));
    }
  });
}

document.addEventListener('click', (event) => {
  document.querySelectorAll('.inventar-filter[open]').forEach((details) => {
    if (! details.contains(event.target)) {
      details.removeAttribute('open');
    }
  });
});