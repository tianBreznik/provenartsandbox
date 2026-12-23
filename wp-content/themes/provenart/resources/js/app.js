const inventarFilters = document.querySelector('.inventar-filters');

inventarFilters?.addEventListener('change', (event) => {
  if (event.target.type !== 'checkbox') {
    return;
  }

  inventarFilters.requestSubmit();
});

document.addEventListener('click', (event) => {
  document.querySelectorAll('.inventar-filter[open]').forEach((details) => {
    if (! details.contains(event.target)) {
      details.removeAttribute('open');
    }
  });
});
