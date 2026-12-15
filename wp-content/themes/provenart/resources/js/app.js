const inventarFilters = document.querySelector('.inventar-filters');

function inventarFiltersNavigate(form) {
  const params = new URLSearchParams();

  const search = form.querySelector('input[name="artwork_search"]');
  if (search?.value.trim()) {
    params.set('artwork_search', search.value.trim());
  }

  form.querySelectorAll('input[type="checkbox"]:checked').forEach((input) => {
    params.append(input.name, input.value);
  });

  const base = form.getAttribute('action') || window.location.pathname;
  const query = params.toString();

  window.location.assign(query ? `${base}?${query}` : base);
}

if (inventarFilters) {
  inventarFilters.addEventListener('change', (event) => {
    if (event.target.type !== 'checkbox') {
      return;
    }

    inventarFiltersNavigate(inventarFilters);
  });
}

document.addEventListener('click', (event) => {
  document.querySelectorAll('.inventar-filter[open]').forEach((details) => {
    if (! details.contains(event.target)) {
      details.removeAttribute('open');
    }
  });
});