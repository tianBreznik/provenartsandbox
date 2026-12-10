const inventarFilters = document.querySelector('.inventar-filters');

if (inventarFilters) {
  inventarFilters.addEventListener('change', (event) => {
    if (event.target.type !== 'checkbox') {
      return;
    }

    const params = new URLSearchParams();

    inventarFilters.querySelectorAll('input[type="checkbox"]:checked').forEach((input) => {
      params.append(input.name, input.value);
    });

    const base = inventarFilters.dataset.inventarUrl || window.location.pathname;
    const query = params.toString();

    window.location.assign(query ? `${base}?${query}` : base);
  });
}

document.addEventListener('click', (event) => {
  document.querySelectorAll('.inventar-filter[open]').forEach((details) => {
    if (! details.contains(event.target)) {
      details.removeAttribute('open');
    }
  });
});