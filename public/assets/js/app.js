const jsonHeaders = { 'Content-Type': 'application/json', Accept: 'application/json' };
const baseUrl = document.body?.dataset.baseUrl || '';

// --- UTILS ---
const escapeHtml = (value) => String(value ?? '')
  .replaceAll('&', '&amp;')
  .replaceAll('<', '&lt;')
  .replaceAll('>', '&gt;')
  .replaceAll('"', '&quot;')
  .replaceAll("'", '&#039;');

const assetPath = (path) => {
  if (!path) return '';
  return path.startsWith('http') ? path : `${baseUrl}${path}`;
};

const normalizeSearch = (value) => String(value ?? '').trim().toLowerCase();

const matchProduct = (product, query, category) => {
  const text = `${product.name} ${product.description} ${product.category}`.toLowerCase();
  const matchesQuery = query === '' || text.includes(query);
  const productCategory = String(product.category || '').trim();
  const matchesCategory = !category || productCategory === category;
  return matchesQuery && matchesCategory;
};

const statusLabels = {
  new: 'Нове',
  processing: 'В обробці',
  shipped: 'Відправлено',
  completed: 'Виконано',
  cancelled: 'Скасовано',
};

// --- STATE ---
let selectedChatUserId = null;
let currentChatViewerId = null;
const productsCache = [];
let cart = JSON.parse(localStorage.getItem('wearly_cart') || '[]');

const paginationState = {
  news: { offset: 0, limit: 10, total: 0 },
  products: { offset: 0, limit: 10, total: 0 },
};

// --- CART LOGIC ---
function updateCartCounter() {
  const counter = document.getElementById('cartCounter');
  if (counter) counter.textContent = cart.reduce((acc, item) => acc + (Number(item.quantity) || 1), 0);
}

function saveCart() {
  localStorage.setItem('wearly_cart', JSON.stringify(cart));
  updateCartCounter();
  renderCart();
}

function addToCart(product, size) {
  if (!size) {
    alert('Будь ласка, оберіть розмір.');
    return;
  }
  const existing = cart.find((item) => Number(item.id) === Number(product.id) && item.size === size);
  if (existing) {
    existing.quantity = (Number(existing.quantity) || 1) + 1;
  } else {
    cart.push({ ...product, size, quantity: 1 });
  }
  saveCart();
  alert('Товар додано у кошик!');
}

window.removeFromCart = (index) => {
  cart.splice(index, 1);
  saveCart();
};

function renderCart() {
  const list = document.getElementById('cartItemsList');
  const total = document.getElementById('cartTotalPrice');
  if (!list) return;

  if (cart.length === 0) {
    list.innerHTML = '<div class="empty-state">Кошик порожній. Перейдіть до каталогу, щоб обрати товари.</div>';
    if (total) total.textContent = '0.00 грн';
    return;
  }

  let totalSum = 0;
  list.innerHTML = cart.map((item, index) => {
    const price = Number(item.price) || 0;
    const qty = Number(item.quantity) || 1;
    totalSum += price * qty;
    return `
      <div class="row-item">
        ${item.image_path ? `<img class="row-thumb" src="${escapeHtml(assetPath(item.image_path))}">` : ''}
        <div>
          <strong>${escapeHtml(item.name)}</strong>
          <span>Розмір: ${escapeHtml(item.size)} · ${price.toFixed(2)} грн x ${qty}</span>
        </div>
        <button class="button danger" onclick="removeFromCart(${index})">Видалити</button>
      </div>
    `;
  }).join('');
  if (total) total.textContent = `${totalSum.toFixed(2)} грн`;
}

// --- API ---
function showLoader(show = true) {
  document.getElementById('globalLoader')?.classList.toggle('active', show);
}

async function api(path, options = {}) {
  const endpoint = path.startsWith('http') ? path : `${baseUrl}${path}`;
  const showGlobal = options.silent !== true;
  if (showGlobal) showLoader(true);

  try {
    const response = await fetch(endpoint, {
      credentials: 'same-origin',
      ...options,
    });
    const payload = await response.json();

    if (!response.ok || payload.ok === false) {
      throw new Error(payload.message || 'Помилка запиту');
    }

    return payload;
  } finally {
    if (showGlobal) showLoader(false);
  }
}

async function apiJson(path, data) {
  return api(path, {
    method: 'POST',
    headers: jsonHeaders,
    body: JSON.stringify(data),
  });
}

// --- RENDERING ---
function renderNews(items, selector = '[data-news-list]', options = {}) {
  const target = document.querySelector(selector);
  if (!target) return;

  const { admin = false, append = false } = options;
  const html = items.map((item) => admin ? `
    <div class="row-item">
      ${item.image_path ? `<img class="row-thumb" src="${escapeHtml(assetPath(item.image_path))}" alt="${escapeHtml(item.title)}">` : ''}
      <div>
        <strong>${escapeHtml(item.title)}</strong>
        <span>${escapeHtml(item.body)}</span>
      </div>
      <div class="row-actions">
        <button class="button muted" data-edit-news='${escapeHtml(JSON.stringify(item))}'>Редагувати</button>
        <button class="button danger" data-delete-news="${item.id}">Видалити</button>
      </div>
    </div>
  ` : `
    <article class="card news-card">
      ${item.image_path ? `<img class="card-image" src="${escapeHtml(assetPath(item.image_path))}" alt="${escapeHtml(item.title)}">` : ''}
      <h3>${escapeHtml(item.title)}</h3>
      <p>${escapeHtml(item.body)}</p>
      <time>${escapeHtml(item.created_at)}</time>
    </article>
  `).join('');

  if (append) {
    target.insertAdjacentHTML('beforeend', html);
  } else {
    target.innerHTML = html;
  }
}

function renderProducts(items, selector = '[data-products-list]', options = {}) {
  const target = document.querySelector(selector);
  if (!target) return;

  const { admin = false, order = false, append = false, favoriteIds = [] } = options;
  if (items.length === 0 && !append) {
    const message = order
      ? 'Пошук поки не виконався. Введіть назву або оберіть категорію.'
      : 'Тут немає товарів.';
    target.innerHTML = `<div class="empty-state">${message}</div>`;
    return;
  }

  const html = items.map((item) => {
    if (admin) {
      return `
        <div class="row-item">
          ${item.image_path ? `<img class="row-thumb" src="${escapeHtml(assetPath(item.image_path))}" alt="${escapeHtml(item.name)}">` : ''}
          <div>
            <strong>${escapeHtml(item.name)}</strong>
            <span>${escapeHtml(item.description)} · ${Number(item.price).toFixed(2)} грн</span>
          </div>
          <div class="row-actions">
            <button class="button muted" data-edit-product='${escapeHtml(JSON.stringify(item))}'>Редагувати</button>
            <button class="button danger" data-delete-product="${item.id}">Видалити</button>
          </div>
        </div>
      `;
    }

    const onSale = item.old_price && Number(item.old_price) > Number(item.price);
    const isFavorite = favoriteIds.includes(Number(item.id));
    
    return `
      <article class="card product-card">
        ${onSale ? '<span class="badge sale">SALE</span>' : ''}
        <button class="favorite-btn ${isFavorite ? 'active' : ''}" data-toggle-favorite="${item.id}">❤</button>
        ${item.image_path ? `<img class="card-image" src="${escapeHtml(assetPath(item.image_path))}" alt="${escapeHtml(item.name)}">` : ''}
        <span class="product-category">${escapeHtml(item.category ?? 'Унісекс')}</span>
        <h3><a href="${baseUrl}/product?id=${item.id}" style="text-decoration:none;">${escapeHtml(item.name)}</a></h3>
        <p>${escapeHtml(item.description)}</p>
        <div class="price-box">
          <strong>${Number(item.price).toFixed(2)} грн</strong>
          ${onSale ? `<del class="old-price">${Number(item.old_price).toFixed(2)} грн</del>` : ''}
        </div>
        <a class="button primary" href="${baseUrl}/product?id=${item.id}">Переглянути</a>
      </article>
    `;
  }).join('');

  if (append) {
    target.insertAdjacentHTML('beforeend', html);
  } else {
    target.innerHTML = html;
  }
}

function renderGallery(items, selector = '[data-gallery-list]', admin = false) {
  const target = document.querySelector(selector);
  if (!target) return;

  target.innerHTML = items.map((item) => `
    <figure class="photo">
      <img src="${escapeHtml(assetPath(item.path))}" alt="${escapeHtml(item.title)}">
      <figcaption>${escapeHtml(item.title)}</figcaption>
      ${admin ? `<button class="button danger" data-delete-gallery="${item.id}">Видалити</button>` : ''}
    </figure>
  `).join('');
}

function renderOrders(items) {
  const target = document.querySelector('[data-admin-orders]');
  if (!target) return;

  target.innerHTML = items.map((item) => `
    <div class="row-item order-item">
      <div>
        <strong>#${item.id} · ${escapeHtml(item.customer_name)}</strong>
        <span>Товарів: ${item.items?.length || 0} · Разом: ${Number(item.total_price).toFixed(2)} грн</span>
        <span>${escapeHtml(item.phone)}${item.email ? ` · ${escapeHtml(item.email)}` : ''}</span>
        <div class="stack" style="margin-top:8px; gap:4px; font-size:13px; color:var(--muted);">
            ${item.items?.map(oi => `<div>• ${escapeHtml(oi.product_name)} (${escapeHtml(oi.size)}) x ${oi.quantity}</div>`).join('') || ''}
        </div>
        <time>${escapeHtml(item.created_at)}</time>
      </div>
      <div class="row-actions">
        <select data-order-status="${item.id}">
          ${Object.entries(statusLabels).map(([value, label]) => `
            <option value="${value}" ${item.status === value ? 'selected' : ''}>${label}</option>
          `).join('')}
        </select>
        <button class="button danger" data-delete-order="${item.id}">Видалити</button>
      </div>
    </div>
  `).join('');
}

function renderChatUsers(items) {
  const target = document.querySelector('[data-chat-users]');
  if (!target) return;

  target.innerHTML = items.map((item) => `
    <button class="chat-user ${String(selectedChatUserId) === String(item.id) ? 'active' : ''}" type="button" data-select-chat-user="${item.id}">
      <strong>${escapeHtml(item.name)}</strong>
      <span>${escapeHtml(item.email)}</span>
    </button>
  `).join('');

  if (!selectedChatUserId && items.length > 0) {
    selectedChatUserId = items[0].id;
    const input = document.querySelector('#privateAdminChatForm [name="user_id"]');
    if (input) input.value = selectedChatUserId;
    refreshPrivateChat();
  }
}

function renderPrivateMessages(items, viewerId, admin = false) {
  const target = document.querySelector('[data-private-chat-list]');
  if (!target) return;

  currentChatViewerId = viewerId;
  target.innerHTML = items.map((item) => {
    const mine = String(item.sender_id) === String(viewerId);
    return `
      <article class="message ${mine ? 'mine' : ''}">
        <strong>${escapeHtml(item.sender_name)}</strong>
        <p>${escapeHtml(item.message)}</p>
        <time>${escapeHtml(item.created_at)}</time>
        ${admin ? `<button class="button danger" data-delete-private-message="${item.id}">Видалити</button>` : ''}
      </article>
    `;
  }).join('');
  target.scrollTop = target.scrollHeight;
}

// --- PAGE UPDATES ---
function getProductFilters() {
  const minPrice = document.querySelector('[data-min-price]')?.value;
  const maxPrice = document.querySelector('[data-max-price]')?.value;
  const sale = document.querySelector('[data-sale-filter]')?.checked;
  const category = document.querySelector('[data-category-filter]')?.value || '';
  
  let params = '';
  if (minPrice) params += `&min_price=${encodeURIComponent(minPrice)}`;
  if (maxPrice) params += `&max_price=${encodeURIComponent(maxPrice)}`;
  if (sale) params += `&sale=1`;
  if (category) params += `&category=${encodeURIComponent(category)}`;
  
  return params;
}

async function updateCatalogProducts(initial = false) {
  const query = normalizeSearch(document.querySelector('[data-product-search]')?.value);
  const category = document.querySelector('[data-category-filter]')?.value || '';
  
  paginationState.products.offset = 0;
  let path = `/api/products?limit=${paginationState.products.limit}${getProductFilters()}`;

  const data = await api(path, { silent: !initial });
  productsCache.splice(0, productsCache.length, ...data.items);
  
  // Local filter for search query
  const filtered = productsCache.filter((item) => matchProduct(item, query, category));
  renderProducts(filtered, '[data-products-list]', { favoriteIds: data.favoriteIds });
  updateLoadMoreVisibility('products', data.total);
}

async function loadMore(type) {
  const state = paginationState[type];
  state.offset += state.limit;

  const admin = !!document.querySelector('[data-admin="true"]');
  let path = type === 'news' ? '/api/news' : '/api/products';
  path += `?offset=${state.offset}&limit=${state.limit}`;
  
  if (type === 'products') path += getProductFilters();

  const data = await api(path);

  if (type === 'news') {
    renderNews(data.items, admin ? '[data-admin-news]' : '[data-news-list]', { admin, append: true });
  } else {
    productsCache.push(...data.items);
    renderProducts(data.items, admin ? '[data-admin-products]' : '[data-products-list]', { 
        admin, append: true, favoriteIds: data.favoriteIds 
    });
  }
  updateLoadMoreVisibility(type, data.total);
}

function updateLoadMoreVisibility(type, total) {
  const state = paginationState[type];
  state.total = total;
  const btn = document.querySelector(`[data-load-more="${type}"]`);
  if (btn) btn.style.display = (state.offset + state.limit < total) ? 'block' : 'none';
}

function initTabs() {
  const nav = document.querySelector('.admin-tabs-nav');
  if (!nav) return;

  nav.addEventListener('click', (event) => {
    const btn = event.target.closest('.tab-link');
    if (!btn) return;
    const tabId = btn.dataset.tab;
    document.querySelectorAll('.tab-link').forEach((b) => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach((c) => c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(`tab-${tabId}`)?.classList.add('active');
    
    // Refresh tab content
    if (['news', 'products', 'gallery', 'orders', 'chats'].includes(tabId)) {
        refreshAdmin(tabId === 'chats' ? 'chats' : tabId);
        if (tabId === 'chats' && selectedChatUserId) {
            refreshPrivateChat();
        }
    }
  });
}

// Periodic refresh for admin chat
setInterval(() => {
    const chatsTab = document.getElementById('tab-chats');
    if (chatsTab?.classList.contains('active')) {
        refreshAdmin('chats');
        if (selectedChatUserId) {
            refreshPrivateChat();
        }
    }
}, 5000);

async function refreshPublic() {
  const requests = [
    api('/api/news?limit=10').then((data) => {
      renderNews(data.items);
      updateLoadMoreVisibility('news', data.total);
    }),
    api('/api/products?limit=20').then((data) => {
      productsCache.splice(0, productsCache.length, ...data.items);
      updateCatalogProducts();
      updateLoadMoreVisibility('products', data.total);
    }),
    api('/api/gallery').then((data) => renderGallery(data.items)),
  ];
  await Promise.allSettled(requests);
}

async function refreshAdmin(onlyType = null) {
  if (!document.querySelector('[data-admin="true"]')) return;

  const isSilent = onlyType !== null;
  const requests = [];

  const tasks = {
    news: () => api('/api/news?limit=10', { silent: isSilent }).then((data) => {
      renderNews(data.items, '[data-admin-news]', { admin: true });
      updateLoadMoreVisibility('news', data.total);
    }),
    products: () => api('/api/products?limit=10', { silent: isSilent }).then((data) => {
      renderProducts(data.items, '[data-admin-products]', { admin: true });
      updateLoadMoreVisibility('products', data.total);
    }),
    gallery: () => api('/api/gallery', { silent: isSilent }).then((data) => renderGallery(data.items, '[data-admin-gallery]', true)),
    orders: () => api('/api/orders', { silent: isSilent }).then((data) => renderOrders(data.items)),
    chats: () => api('/api/private-chat/users', { silent: isSilent }).then((data) => renderChatUsers(data.items)),
  };

  if (onlyType && tasks[onlyType]) {
    await tasks[onlyType]();
  } else {
    await Promise.allSettled(Object.values(tasks).map(t => t()));
  }
}

async function refreshPrivateChat() {
  const isAdminChat = document.getElementById('privateAdminChatForm') !== null;
  if (isAdminChat && !selectedChatUserId) return;
  
  const suffix = isAdminChat ? `?user_id=${encodeURIComponent(selectedChatUserId || '')}` : '';
  const data = await api(`/api/private-chat${suffix}`, { silent: isAdminChat });
  renderPrivateMessages(data.items, data.current_user_id, isAdminChat);
}

// --- EVENTS ---
document.addEventListener('input', (event) => {
  const target = event.target;
  if (!(target instanceof HTMLInputElement)) return;
  if (target.dataset.productSearch !== undefined || target.dataset.minPrice !== undefined || target.dataset.maxPrice !== undefined) {
    updateCatalogProducts();
  }
});

document.addEventListener('change', (event) => {
  const target = event.target;
  if (!(target instanceof HTMLInputElement || target instanceof HTMLSelectElement)) return;
  if (target.dataset.categoryFilter !== undefined || target.dataset.saleFilter !== undefined) {
    updateCatalogProducts();
  }
  if (target.dataset.orderStatus) {
    apiJson('/api/orders/update', { id: target.dataset.orderStatus, status: target.value }).then(() => refreshAdmin('orders'));
  }
});

document.addEventListener('click', async (event) => {
  const target = event.target;
  if (!(target instanceof HTMLElement)) return;

  const editNewsBtn = target.closest('[data-edit-news]');
  if (editNewsBtn) {
    const item = JSON.parse(editNewsBtn.dataset.editNews);
    const form = document.getElementById('newsForm');
    if (form) {
      form.elements.id.value = item.id;
      form.elements.title.value = item.title;
      form.elements.body.value = item.body;
      form.elements.image_path.value = item.image_path || '';
      form.scrollIntoView({ behavior: 'smooth', block: 'center' });
      form.querySelector('.button.primary').textContent = 'Оновити новину';
    }
  }

  const editProductBtn = target.closest('[data-edit-product]');
  if (editProductBtn) {
    const item = JSON.parse(editProductBtn.dataset.editProduct);
    const form = document.getElementById('productForm');
    if (form) {
      form.elements.id.value = item.id;
      form.elements.name.value = item.name;
      form.elements.description.value = item.description;
      form.elements.price.value = item.price;
      form.elements.old_price.value = item.old_price || '';
      form.elements.category.value = item.category || 'Унісекс';
      form.elements.image_path.value = item.image_path || '';
      form.scrollIntoView({ behavior: 'smooth', block: 'center' });
      form.querySelector('.button.primary').textContent = 'Оновити товар';
    }
  }

  if (target.dataset.addToCart) {
    const product = JSON.parse(target.dataset.addToCart);
    const size = document.getElementById('productSize')?.value;
    addToCart(product, size);
  }

  if (target.dataset.toggleFavorite) {
    apiJson('/api/products/favorite', { product_id: target.dataset.toggleFavorite })
      .then(data => target.classList.toggle('active', data.added))
      .catch(err => { if (err.message.includes('авторизація')) window.location.href = `${baseUrl}/login`; });
  }

  if (target.dataset.selectChatUser) {
    selectedChatUserId = target.dataset.selectChatUser;
    const input = document.querySelector('#privateAdminChatForm [name="user_id"]');
    if (input) input.value = selectedChatUserId;
    
    // Highlight selected user in list immediately
    document.querySelectorAll('[data-select-chat-user]').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.selectChatUser === selectedChatUserId);
    });

    refreshAdmin('chats'); // Only refresh chats list, not everything
    refreshPrivateChat();
  }

  if (target.dataset.loadMore) await loadMore(target.dataset.loadMore);

  const deleteNewsBtn = target.closest('[data-delete-news]');
  if (deleteNewsBtn) apiJson('/api/news/delete', { id: deleteNewsBtn.dataset.deleteNews }).then(() => refreshAdmin('news'));

  const deleteProductBtn = target.closest('[data-delete-product]');
  if (deleteProductBtn) apiJson('/api/products/delete', { id: deleteProductBtn.dataset.deleteProduct }).then(() => refreshAdmin('products'));

  const deleteGalleryBtn = target.closest('[data-delete-gallery]');
  if (deleteGalleryBtn) apiJson('/api/gallery/delete', { id: deleteGalleryBtn.dataset.deleteGallery }).then(() => refreshAdmin('gallery'));

  const deleteOrderBtn = target.closest('[data-delete-order]');
  if (deleteOrderBtn) apiJson('/api/orders/delete', { id: deleteOrderBtn.dataset.deleteOrder }).then(() => refreshAdmin('orders'));

  const deletePrivateMessageBtn = target.closest('[data-delete-private-message]');
  if (deletePrivateMessageBtn) apiJson('/api/private-chat/delete', { id: deletePrivateMessageBtn.dataset.deletePrivateMessage }).then(() => refreshPrivateChat());

  const logoutBtn = target.closest('[data-logout]');
  if (logoutBtn) {
    if (!confirm('Ви дійсно бажаєте вийти з аккаунта?')) {
      event.preventDefault();
    }
  }
});

document.getElementById('privateChatForm')?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  await apiJson('/api/private-chat', Object.fromEntries(new FormData(form).entries()));
  form.reset();
  await refreshPrivateChat();
});

document.getElementById('privateAdminChatForm')?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  await apiJson('/api/private-chat', Object.fromEntries(new FormData(form).entries()));
  form.elements.message.value = '';
  await refreshPrivateChat();
  await refreshAdmin('chats');
});

document.getElementById('orderForm')?.addEventListener('submit', async (event) => {
  event.preventDefault();
  if (cart.length === 0) { alert('Кошик порожній.'); return; }
  const form = event.currentTarget;
  const status = document.querySelector('[data-order-status]');
  const orderData = { ...Object.fromEntries(new FormData(form).entries()), items: cart.map(i => ({ product_id: i.id, price: i.price, quantity: i.quantity, size: i.size })) };
  try {
    await apiJson('/api/orders', orderData);
    cart = []; saveCart(); form.reset();
    status.textContent = 'Замовлення успішно оформлено!'; status.className = 'form-status success';
  } catch (error) { status.textContent = error.message; status.className = 'form-status error'; }
});

window.resetForm = (formId) => {
  const form = document.getElementById(formId);
  if (!form) return;
  form.reset();
  form.elements.id.value = '';
  const submitBtn = form.querySelector('.button.primary');
  if (submitBtn) {
    if (formId === 'newsForm') submitBtn.textContent = 'Зберегти новину';
    if (formId === 'productForm') submitBtn.textContent = 'Зберегти товар';
  }
};

document.getElementById('newsForm')?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const data = new FormData(form);
  await api(data.get('id') ? '/api/news/update' : '/api/news', { method: 'POST', body: data });
  resetForm('newsForm');
  refreshAdmin('news');
});

document.getElementById('productForm')?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const data = new FormData(form);
  await api(data.get('id') ? '/api/products/update' : '/api/products', { method: 'POST', body: data });
  resetForm('productForm');
  refreshAdmin('products');
});

document.getElementById('galleryForm')?.addEventListener('submit', async (event) => {
  event.preventDefault();
  await api('/api/gallery', { method: 'POST', body: new FormData(event.currentTarget) });
  event.currentTarget.reset();
  refreshAdmin('gallery');
});

// --- INIT ---
document.addEventListener('DOMContentLoaded', () => {
  initTabs();
  updateCartCounter();
  renderCart();
  refreshPublic();
  refreshAdmin().catch(console.error);
  if (document.querySelector('[data-private-chat="user"]')) refreshPrivateChat().catch(console.error);
});
