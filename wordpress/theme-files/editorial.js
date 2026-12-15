(() => {
  const filters = [...document.querySelectorAll('[data-filter]')];
  filters.forEach((button, index) => {
    button.setAttribute('aria-pressed', index === 0);
    button.onclick = () => {
      filters.forEach(item => item.setAttribute('aria-pressed', item === button));
      document.querySelectorAll('[data-group]').forEach(card => {
        card.hidden = index !== 0 && Number(card.dataset.group) !== index;
        if (!card.hidden && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
          card.getAnimations().filter(anim => anim.id === 'filter-in').forEach(anim => anim.cancel());
          card.animate([{opacity: .65, translate: '0 5px'}, {opacity: 1, translate: '0 0'}],
            {id: 'filter-in', duration: 200, easing: 'ease-out'});
        }
      });
    };
  });

  const readSaved = () => new Set((document.cookie.match(/(?:^|; )rgh_saved=([\d,]+)/)?.[1] || '').split(',').filter(Boolean));
  let saved = readSaved();
  const save = document.querySelector('[data-save]');
  function refresh() {
    document.querySelector('#te-wishlist-count').textContent = saved.size;
    if (save) {
      const active = saved.has(save.dataset.save);
      save.textContent = active ? 'Remove from wishlist' : 'Save to wishlist';
      save.setAttribute('aria-pressed', active);
    }
  }
  if (save) save.onclick = () => {
    if (!saved.delete(save.dataset.save)) saved.add(save.dataset.save);
    document.cookie = 'rgh_saved=' + [...saved].join(',') + '; Max-Age=31536000; Path=/; SameSite=Lax';
    saved = readSaved();
    refresh();
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.querySelector('#te-wishlist-count').animate(
        {scale: [1, 1.22, 1]}, {duration: 260, easing: 'ease-out'});
    }
  };
  window.addEventListener('pageshow', () => {
    saved = readSaved();
    refresh();
  });
  refresh();

  const compare = document.querySelector('#te-compare-btn');
  const selectors = [...document.querySelectorAll('select[name="products[]"]')];
  function validateChoices() {
    const ids = selectors.map(el => el.value).filter(Boolean);
    const message = new Set(ids).size < 2 ? 'Choose at least two different products.' :
      new Set(ids).size !== ids.length ? 'Choose each product only once.' : '';
    selectors[0].setCustomValidity(message);
  }
  if (selectors.length) {
    selectors.forEach(el => el.addEventListener('change', validateChoices));
    validateChoices();
  }
  const picks = selectors.map(el => el.value).filter(Boolean);
  try {
    if (picks.length) localStorage.setItem('rghCompare', picks.join(','));
    const products = localStorage.getItem('rghCompare');
    if (products && /^\d+(,\d+){0,2}$/.test(products)) {
      const url = new URL(compare.href);
      url.searchParams.set('products', products);
      compare.href = url.href;
      const navLink = document.querySelector('nav[aria-label="Primary navigation"] a[href*="rgh=compare"]');
      if (navLink) navLink.href = url.href;
      document.querySelector('#te-compare-count').textContent = products.split(',').length;
    }
  } catch { /* Comparison URLs still work when browser storage is disabled. */ }
})();
