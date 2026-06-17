const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
const baseUrl = document.querySelector('meta[name="app-base"]')?.content || '';

function apiPath(path) {
  return `${baseUrl}/api/${path}`.replace('//api', '/api');
}

function postForm(url, data = {}) {
  const body = new FormData();
  Object.entries(data).forEach(([key, value]) => body.append(key, value));
  body.append('csrf_token', csrfToken);

  return fetch(apiPath(url), {
    method: 'POST',
    body,
    credentials: 'same-origin',
    headers: { 'X-CSRF-Token': csrfToken },
  }).then((response) => response.json());
}

function setCartCount(value) {
  document.querySelectorAll('.js-cart-count').forEach((node) => {
    node.textContent = String(value);
  });
}

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;',
  }[char]));
}

document.addEventListener('click', (event) => {
  const addButton = event.target.closest('.js-add-cart');
  if (!addButton) return;

  const original = addButton.textContent;
  addButton.disabled = true;
  postForm('cart-add.php', { game_id: addButton.dataset.gameId })
    .then((payload) => {
      if (payload.ok) {
        setCartCount(payload.cart_count);
        addButton.textContent = 'В корзине';
        setTimeout(() => { addButton.textContent = original; }, 1200);
      } else {
        alert(payload.message || 'Не удалось добавить игру.');
      }
    })
    .finally(() => { addButton.disabled = false; });
});

function initMenu() {
  const drawer = document.querySelector('.js-menu-drawer');
  const open = document.querySelector('.js-menu-open');
  const closeItems = document.querySelectorAll('.js-menu-close, .js-scroll-to-catalog');

  open?.addEventListener('click', () => {
    const rect = open.getBoundingClientRect();
    drawer?.style.setProperty('--menu-x', `${Math.max(10, rect.left)}px`);
    drawer?.style.setProperty('--menu-y', `${Math.max(10, rect.top)}px`);
    drawer?.classList.add('is-open');
    drawer?.setAttribute('aria-hidden', 'false');
  });

  closeItems.forEach((item) => item.addEventListener('click', () => {
    drawer?.classList.remove('is-open');
    drawer?.setAttribute('aria-hidden', 'true');
  }));

  drawer?.addEventListener('click', (event) => {
    if (event.target === drawer) {
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
    }
  });
}

function initBillboard() {
  const root = document.querySelector('.js-billboard');
  if (!root) return;

  const images = [...root.querySelectorAll('.billboard__image')];
  const thumbs = [...root.querySelectorAll('.js-billboard-thumb')];
  const dots = [...root.querySelectorAll('.js-billboard-dot')];
  const dotGroups = [...root.querySelectorAll('.js-billboard-dot-group')];
  const panels = [...document.querySelectorAll('.js-billboard-panel')];
  const fullscreen = root.querySelector('.js-billboard-fullscreen');
  let activeGame = 0;
  let activeMedia = 0;

  const mediaCount = (gameIndex) => images.filter((image) => Number(image.dataset.gameIndex) === gameIndex).length || 1;

  const show = (gameIndex, mediaIndex = 0) => {
    const gameTotal = thumbs.length || 1;
    activeGame = (gameIndex + gameTotal) % gameTotal;
    const count = mediaCount(activeGame);
    activeMedia = (mediaIndex + count) % count;

    images.forEach((image) => {
      image.classList.toggle(
        'is-active',
        Number(image.dataset.gameIndex) === activeGame && Number(image.dataset.mediaIndex) === activeMedia
      );
    });
    thumbs.forEach((thumb) => {
      thumb.classList.toggle('is-active', Number(thumb.dataset.gameIndex) === activeGame);
    });
    dots.forEach((dot) => {
      dot.classList.toggle(
        'is-active',
        Number(dot.dataset.gameIndex) === activeGame && Number(dot.dataset.mediaIndex) === activeMedia
      );
    });
    dotGroups.forEach((group) => {
      group.classList.toggle('is-active', Number(group.dataset.gameIndex) === activeGame);
    });
    panels.forEach((panel) => {
      panel.classList.toggle('is-active', Number(panel.dataset.index) === activeGame);
    });
  };

  const activeImage = () => images.find((image) => image.classList.contains('is-active'));

  root.querySelector('.js-billboard-prev')?.addEventListener('click', () => show(activeGame, activeMedia - 1));
  root.querySelector('.js-billboard-next')?.addEventListener('click', () => show(activeGame, activeMedia + 1));
  thumbs.forEach((thumb) => thumb.addEventListener('click', () => show(Number(thumb.dataset.gameIndex), 0)));
  dots.forEach((dot) => {
    dot.addEventListener('click', () => show(Number(dot.dataset.gameIndex), Number(dot.dataset.mediaIndex)));
  });
  fullscreen?.addEventListener('click', () => openLightbox(activeImage()?.src || ''));
}

function openLightbox(src) {
  if (!src) return;

  let lightbox = document.querySelector('.js-lightbox');
  if (!lightbox) {
    lightbox = document.createElement('div');
    lightbox.className = 'lightbox js-lightbox';
    lightbox.innerHTML = `
      <button class="lightbox__close js-lightbox-close" type="button">×</button>
      <img class="lightbox__image" src="" alt="">
    `;
    document.body.appendChild(lightbox);
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox || event.target.closest('.js-lightbox-close')) {
        lightbox.classList.remove('is-open');
      }
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') lightbox.classList.remove('is-open');
    });
  }

  lightbox.querySelector('.lightbox__image').src = src;
  lightbox.classList.add('is-open');
}

function initGallery() {
  const gallery = document.querySelector('.js-gallery');
  if (!gallery) return;

  const images = [...gallery.querySelectorAll('.gallery__image')];
  const thumbs = [...gallery.querySelectorAll('.js-gallery-thumb')];

  thumbs.forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const index = Number(thumb.dataset.index);
      images.forEach((image) => image.classList.toggle('is-active', Number(image.dataset.index) === index));
      thumbs.forEach((item) => item.classList.toggle('is-active', Number(item.dataset.index) === index));
    });
  });
}

function initSearch() {
  const input = document.querySelector('.js-search-input');
  const results = document.querySelector('.js-search-results');
  if (!input || !results) return;

  let timer = null;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const query = input.value.trim();
    if (query.length < 2) {
      results.hidden = true;
      results.innerHTML = '';
      return;
    }

    timer = setTimeout(() => {
      fetch(apiPath(`search-games.php?q=${encodeURIComponent(query)}`))
        .then((response) => response.json())
        .then((payload) => {
          if (!payload.ok || payload.items.length === 0) {
            results.innerHTML = '<div class="search-result">Ничего не найдено</div>';
            results.hidden = false;
            return;
          }

          results.innerHTML = payload.items.map((item) => `
            <a class="search-result" href="${baseUrl}/index.php?page=game&slug=${encodeURIComponent(item.slug)}">
              <img src="${baseUrl}/assets/images/${item.image || 'batman.ico'}" alt="">
              <strong>${escapeHtml(item.title)}</strong>
            </a>
          `).join('');
          results.hidden = false;
        });
    }, 220);
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('.search')) {
      results.hidden = true;
    }
  });
}

function initFilters() {
  const shell = document.querySelector('.js-filter-shell');
  const grid = document.querySelector('.js-game-grid');
  if (!shell || !grid) return;

  const sort = document.querySelector('.js-sort-select');
  const showMore = document.querySelector('.js-show-more');
  const count = document.querySelector('.js-catalog-count');
  const selectedTags = document.querySelector('.js-selected-tags');
  const tagsSummary = document.querySelector('.js-tags-summary');
  let page = 1;

  const collectParams = () => {
    const params = new URLSearchParams();
    document.querySelectorAll('.js-filter-tag:checked').forEach((checkbox) => params.append('tags[]', checkbox.value));
    document.querySelectorAll('.js-filter-input').forEach((input) => {
      if (input.value !== '') params.set(input.name, input.value);
    });
    params.set('sort', sort?.value || 'popular');
    params.set('page', String(page));
    return params;
  };

  const updateTagLabels = () => {
    const checked = [...document.querySelectorAll('.js-filter-tag:checked')];
    tagsSummary.textContent = checked.length ? `${checked.length} выбрано ›` : 'Любые ›';
    selectedTags.innerHTML = checked.map((checkbox) => `<span>${escapeHtml(checkbox.nextElementSibling.textContent)}</span>`).join('');
  };

  const load = (append = false) => {
    updateTagLabels();
    fetch(apiPath(`filter-games.php?${collectParams().toString()}`))
      .then((response) => response.json())
      .then((payload) => {
        if (!payload.ok) return;
        if (append) {
          grid.insertAdjacentHTML('beforeend', payload.html);
        } else {
          grid.innerHTML = payload.html || '<div class="empty-state">Игры не найдены.</div>';
        }
        count.textContent = `(${payload.count})`;
        showMore.hidden = !payload.has_more;
      });
  };

  document.querySelector('.js-open-tag-panel')?.addEventListener('click', () => shell.classList.add('is-tags-open'));
  document.querySelector('.js-close-tag-panel')?.addEventListener('click', () => shell.classList.remove('is-tags-open'));
  document.querySelector('.js-reset-tags')?.addEventListener('click', () => {
    document.querySelectorAll('.js-filter-tag').forEach((checkbox) => { checkbox.checked = false; });
    page = 1;
    load();
  });

  document.querySelectorAll('.js-filter-tag, .js-filter-input').forEach((item) => {
    item.addEventListener('change', () => {
      page = 1;
      load();
    });
  });

  sort?.addEventListener('change', () => {
    page = 1;
    load();
  });

  showMore?.addEventListener('click', () => {
    page += 1;
    load(true);
  });

  updateTagLabels();
}

function initAuth() {
  const modal = document.querySelector('.js-auth-modal');
  const profileButton = document.querySelector('.js-profile-button');
  const profileMenu = document.querySelector('.js-profile-menu');

  if (modal) {
    modal.hidden = true;
  }

  profileButton?.addEventListener('click', () => {
    if (profileButton.dataset.logged === '1') {
      profileMenu.hidden = !profileMenu.hidden;
      return;
    }
    modal.hidden = false;
  });

  document.querySelector('.js-auth-close')?.addEventListener('click', () => { modal.hidden = true; });
  modal?.addEventListener('click', (event) => {
    if (event.target === modal) modal.hidden = true;
  });

  document.querySelectorAll('.js-auth-switch').forEach((button) => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.js-auth-form').forEach((form) => {
        form.classList.toggle('auth-form--hidden', form.dataset.mode !== button.dataset.target);
      });
    });
  });

  document.querySelectorAll('.js-auth-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const message = form.querySelector('.js-auth-message');
      const formData = new FormData(form);
      formData.append('csrf_token', csrfToken);
      message.textContent = '';
      fetch(apiPath(form.dataset.mode === 'login' ? 'auth-login.php' : 'auth-register.php'), {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: { 'X-CSRF-Token': csrfToken },
      })
        .then((response) => response.json())
        .then((payload) => {
          if (payload.ok) {
            message.className = 'auth-form__message js-auth-message is-ok';
            message.textContent = 'Готово';
            window.location.reload();
            return;
          }
          message.className = 'auth-form__message js-auth-message is-error';
          message.textContent = payload.message || 'Ошибка авторизации.';
        });
    });
  });

  document.querySelector('.js-logout')?.addEventListener('click', () => {
    postForm('auth-logout.php').then(() => window.location.reload());
  });
}

function initCartPage() {
  const list = document.querySelector('.js-cart-list');
  const checkout = document.querySelector('.js-checkout');
  if (!list && !checkout) return;

  list?.addEventListener('click', (event) => {
    const item = event.target.closest('.cart-item');
    if (!item) return;

    const qtyNode = item.querySelector('.qty span');
    let qty = Number(qtyNode?.textContent || '1');

    if (event.target.closest('.js-cart-qty')) {
      qty += Number(event.target.closest('.js-cart-qty').dataset.delta);
    } else if (event.target.closest('.js-cart-remove')) {
      qty = 0;
    } else {
      return;
    }

    postForm('cart-update.php', { game_id: item.dataset.gameId, qty })
      .then((payload) => {
        if (!payload.ok) return;
        if (qty <= 0) {
          item.remove();
        } else {
          qtyNode.textContent = String(qty);
        }
        setCartCount(payload.cart_count);
        document.querySelector('.js-cart-summary-count').textContent = payload.summary_count;
        document.querySelector('.js-cart-summary-total').textContent = payload.summary_total;
        if (payload.cart_count === 0) window.location.reload();
      });
  });

  checkout?.addEventListener('click', () => {
    checkout.disabled = true;
    postForm('cart-clear.php').then((payload) => {
      if (!payload.ok) return;
      setCartCount(0);
      document.querySelector('.js-cart-list').innerHTML = '<div class="empty-state"><h2>Корзина пустая</h2></div>';
      document.querySelector('.js-cart-summary-count').textContent = '0';
      document.querySelector('.js-cart-summary-total').textContent = '0 ₽';
      document.querySelector('.js-checkout-success').hidden = false;
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initMenu();
  initBillboard();
  initGallery();
  initSearch();
  initFilters();
  initAuth();
  initCartPage();
});
