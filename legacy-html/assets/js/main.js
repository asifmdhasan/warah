document.addEventListener('DOMContentLoaded', () => {
  const products = {
    weekender: { name: 'Organic Chia Seed · 500g', price: 1490, category: 'Superfoods & Seeds', image: 'photo-one', brand: 'Ultimate Organic Life', description: 'Organic chia seeds for adding to oats, smoothies, or yogurt. Check the package for ingredient and storage information.', details: ['Net weight: 500 g', 'Organic chia seed', 'Store in a cool, dry place'] },
    lamp: { name: 'Organic Coconut Cooking Oil · 1L', price: 1790, category: 'Cooking Oils', image: 'photo-two', brand: 'Ultimate Organic Life', description: 'UOL organic coconut cooking oil for everyday recipes. Check the package for ingredients and usage information.', details: ['Volume: 1 L', 'Coconut cooking oil', 'Store in a cool, dry place'] },
    bottle: { name: 'Organic Black Rice · 1kg', price: 1090, category: 'Rice & Grains', image: 'photo-three', brand: 'Ultimate Organic Life', description: 'Organic black rice for rice dishes and home cooking. Follow the cooking directions printed on the package.', details: ['Net weight: 1 kg', 'Organic black rice', 'Rinse before cooking'] },
    notebook: { name: 'Organic Steel Cut Oats · 1kg', price: 1490, category: 'Rice & Grains', image: 'photo-four', brand: 'Ultimate Organic Life', description: 'Organic steel cut oats for breakfast and everyday recipes.', details: ['Net weight: 1 kg', 'Organic steel cut oats', 'Cook according to package directions'] },
    organizer: { name: 'Himalayan Pink Salt · 1kg', price: 1320, category: 'Salt & Pantry', image: 'photo-six', brand: 'Ultimate Organic Life', description: 'Food grade Himalayan pink salt for cooking and table use.', details: ['Net weight: 1 kg', 'Food grade pink salt', 'Keep dry between uses'] },
    throw: { name: 'Deshi Ghee · 500g', price: 1050, category: 'Oils & Ghee', image: 'photo-seven', brand: 'Ultimate Organic Life', description: 'Deshi ghee for cooking and serving. Review the package for ingredients and storage details.', details: ['Net weight: 500 g', 'Deshi ghee', 'Close the lid after use'] },
    earbuds: { name: 'Organic Raw Honey · 400g', price: 2390, category: 'Honey & Sweeteners', image: 'photo-eight', brand: 'Ultimate Organic Life', description: 'Unfiltered organic raw honey for serving with tea, yogurt, or breakfast.', details: ['Net weight: 400 g', 'Unfiltered organic honey', 'Store in a cool, dry place'] },
    planter: { name: 'Organic Coconut Sugar · 230g', price: 700, category: 'Honey & Sweeteners', image: 'photo-nine', brand: 'Ultimate Organic Life', description: 'Organic coconut sugar for drinks, baking, and home recipes.', details: ['Net weight: 230 g', 'Organic coconut sugar', 'Keep away from moisture'] },
    pouch: { name: 'Organic Extra Virgin Olive Oil · 500ml', price: 2490, category: 'Cooking Oils', image: 'photo-ten', brand: 'Ultimate Organic Life', description: 'UOL extra virgin olive oil for salads, dressings, and your favourite recipes.', details: ['Volume: 500 ml', 'Extra virgin olive oil', 'Keep away from heat and light'] }
  };
  const money = amount => `৳${Math.round(amount).toLocaleString('en-BD')}`;
  const getCart = () => {
    try { return JSON.parse(localStorage.getItem('organic-food-cart') || '{}'); }
    catch { return {}; }
  };
  const saveCart = cart => {
    try { localStorage.setItem('organic-food-cart', JSON.stringify(cart)); } catch { /* Storage may be disabled. */ }
    renderCart();
  };

  const updateClock = () => {
    const now = new Date();
    document.querySelectorAll('[data-current-time]').forEach(el => {
      el.textContent = now.toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
    });
    document.querySelectorAll('[data-year]').forEach(el => { el.textContent = now.getFullYear(); });
  };
  updateClock();
  window.setInterval(updateClock, 60000);

  let couponActive = false;
  const renderCart = () => {
    const cart = getCart();
    const count = Object.values(cart).reduce((sum, qty) => sum + Number(qty || 0), 0);
    document.querySelectorAll('[data-cart-count]').forEach(el => { el.textContent = count; });
    const itemCount = document.querySelector('[data-cart-item-count]');
    const container = document.querySelector('[data-cart-items]');
    const empty = document.querySelector('[data-cart-empty]');
    if (itemCount) itemCount.textContent = `(${count})`;
    if (container) {
      container.innerHTML = Object.entries(cart).filter(([id, qty]) => products[id] && qty > 0).map(([id, qty]) => {
        const p = products[id];
        return `<article class="cart-row"><a href="product-detail.html?id=${id}" class="cart-row-photo ${p.image}" aria-label="View ${p.name}"></a><div><h3><a href="product-detail.html?id=${id}">${p.name}</a></h3><p>${p.category}</p></div><div class="quantity-control"><button type="button" data-cart-quantity="${id}" data-step="-1" aria-label="Decrease ${p.name} quantity">−</button><input value="${qty}" aria-label="${p.name} quantity" readonly><button type="button" data-cart-quantity="${id}" data-step="1" aria-label="Increase ${p.name} quantity">+</button></div><span class="cart-row-price">${money(p.price * qty)}</span><button class="cart-remove" type="button" data-remove-item="${id}" aria-label="Remove ${p.name}"><i class="bi bi-x-lg"></i></button></article>`;
      }).join('');
      if (empty) empty.classList.toggle('d-none', count > 0);
      const subtotal = Object.entries(cart).reduce((sum, [id, qty]) => sum + (products[id] ? products[id].price * qty : 0), 0);
      const discount = couponActive ? subtotal * 0.1 : 0;
      const shipping = subtotal === 0 || subtotal >= 3000 ? 0 : 80;
      const subEl = document.querySelector('[data-cart-subtotal]');
      const shipEl = document.querySelector('[data-cart-shipping]');
      const totalEl = document.querySelector('[data-cart-total]');
      const discountEl = document.querySelector('[data-cart-discount]');
      const discountRow = document.querySelector('[data-discount-row]');
      if (subEl) subEl.textContent = money(subtotal);
      if (shipEl) shipEl.textContent = subtotal === 0 ? 'Calculated at checkout' : (shipping === 0 ? 'Free' : money(shipping));
      if (totalEl) totalEl.textContent = money(subtotal + shipping - discount);
      if (discountEl) discountEl.textContent = `−${money(discount)}`;
      if (discountRow) discountRow.classList.toggle('d-none', !couponActive || subtotal === 0);
    }
  };
  renderCart();

  const addItem = (id, quantity = 1) => {
    if (!products[id]) return;
    const cart = getCart();
    cart[id] = Math.min(99, (Number(cart[id]) || 0) + quantity);
    saveCart(cart);
    const toastEl = document.getElementById('cartToast');
    if (toastEl && window.bootstrap) {
      const toastBody = toastEl.querySelector('.toast-body');
      if (toastBody) toastBody.textContent = `${products[id].name} added to your cart.`;
      bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2400 }).show();
    }
  };
  document.addEventListener('click', event => {
    const addButton = event.target.closest('[data-add-to-cart]');
    if (addButton) {
      const qtyField = document.querySelector('[data-product-quantity]');
      addItem(addButton.dataset.addToCart, Math.max(1, Number(qtyField?.value) || 1));
    }
    const buyNow = event.target.closest('[data-buy-now]');
    if (buyNow) {
      addItem(buyNow.dataset.buyNow, Math.max(1, Number(document.querySelector('[data-product-quantity]')?.value) || 1));
      window.location.href = 'cart.html';
    }
    const quantityButton = event.target.closest('[data-cart-quantity]');
    if (quantityButton) {
      const cart = getCart();
      const id = quantityButton.dataset.cartQuantity;
      cart[id] = (Number(cart[id]) || 0) + Number(quantityButton.dataset.step);
      if (cart[id] <= 0) delete cart[id];
      saveCart(cart);
    }
    const removeButton = event.target.closest('[data-remove-item]');
    if (removeButton) {
      const cart = getCart();
      delete cart[removeButton.dataset.removeItem];
      saveCart(cart);
    }
  });

  document.querySelectorAll('[data-quantity-minus], [data-quantity-plus]').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.querySelector('[data-product-quantity]');
      if (!input) return;
      const next = Number(input.value) + (button.hasAttribute('data-quantity-plus') ? 1 : -1);
      input.value = Math.max(1, Math.min(20, next));
    });
  });

  document.querySelectorAll('[data-color]').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('[data-color]').forEach(item => item.classList.remove('selected'));
      button.classList.add('selected');
      const label = document.querySelector('[data-color-name]');
      if (label) label.textContent = button.dataset.color;
    });
  });

  const productId = new URLSearchParams(window.location.search).get('id');
  if (productId && products[productId] && document.querySelector('.detail-info')) {
    const p = products[productId];
      const title = document.querySelector('.detail-info h1');
    const price = document.querySelector('.detail-price');
    const category = document.querySelector('.detail-info .eyebrow');
    const photo = document.querySelector('.detail-photo');
    const add = document.querySelector('[data-add-to-cart]');
    const buy = document.querySelector('[data-buy-now]');
    if (title) title.textContent = p.name;
    if (price) price.textContent = money(p.price);
    if (category) category.textContent = `${p.brand.toUpperCase()} · ${p.category.toUpperCase()}`;
    if (photo) photo.className = `detail-photo ${p.image}`;
    const detailLead = document.querySelector('.detail-lead');
    const detailList = document.querySelector('#description .accordion-body ul');
      if (detailLead) detailLead.textContent = p.description;
    if (detailList) detailList.innerHTML = p.details.map(line => `<li>${line}</li>`).join('');
    const detailDescription = document.querySelector('#description .accordion-body > p');
    if (detailDescription) detailDescription.textContent = p.description;
    if (photo) photo.setAttribute('aria-label', p.name);
    document.querySelectorAll('.thumb').forEach(thumb => { thumb.className = `thumb ${p.image}`; });
    if (document.querySelector('.thumb')) document.querySelector('.thumb').classList.add('active');
    if (add) add.dataset.addToCart = productId;
    if (buy) buy.dataset.buyNow = productId;
    document.title = `${p.name} | Organic Food`;
  }

  const filterInputs = [...document.querySelectorAll('.filters input[type="checkbox"]')];
  const productCards = [...document.querySelectorAll('[data-product-card]')];
  const pageSize = 6;
  let currentPage = 1;
  const applyProductFilters = () => {
    const selectedCategories = filterInputs.filter(input => input.checked && input.name === 'category').map(input => input.value);
    const selectedBrands = filterInputs.filter(input => input.checked && input.name === 'brand').map(input => input.value);
    const selectedPrices = filterInputs.filter(input => input.checked && input.name === 'price').map(input => input.value);
    const sort = document.querySelector('#sortProducts')?.value || 'featured';
    let matches = productCards.filter(card => {
      const price = Number(card.dataset.price);
      return (!selectedCategories.length || selectedCategories.includes(card.dataset.category)) &&
        (!selectedBrands.length || selectedBrands.includes(card.dataset.brand)) &&
        (!selectedPrices.length || selectedPrices.some(range => range === 'under1000' ? price < 1000 : price >= 1000));
    });
    if (sort === 'low') matches.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
    if (sort === 'high') matches.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
    const pageCount = Math.max(1, Math.ceil(matches.length / pageSize));
    currentPage = Math.min(currentPage, pageCount);
    productCards.forEach(card => { card.hidden = true; });
    matches.slice((currentPage - 1) * pageSize, currentPage * pageSize).forEach(card => { card.hidden = false; });
    const countEl = document.querySelector('[data-results-count]');
    if (countEl) countEl.textContent = matches.length;
    document.querySelector('[data-empty-results]')?.classList.toggle('d-none', matches.length > 0);
    const pagination = document.querySelector('.pagination');
    if (pagination) {
      pagination.innerHTML = `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}"><button class="page-link" type="button" data-page="${currentPage - 1}" aria-label="Previous">‹</button></li>${Array.from({ length: pageCount }, (_, index) => `<li class="page-item ${index + 1 === currentPage ? 'active' : ''}"><button class="page-link" type="button" data-page="${index + 1}" ${index + 1 === currentPage ? 'aria-current="page"' : ''}>${index + 1}</button></li>`).join('')}<li class="page-item ${currentPage === pageCount ? 'disabled' : ''}"><button class="page-link" type="button" data-page="${currentPage + 1}" aria-label="Next">›</button></li>`;
    }
  };
  if (productCards.length) {
    const category = new URLSearchParams(window.location.search).get('category');
    if (category) filterInputs.find(input => input.name === 'category' && input.value.toLowerCase() === category.toLowerCase())?.click();
    filterInputs.forEach(input => input.addEventListener('change', () => { currentPage = 1; applyProductFilters(); }));
    document.querySelector('#sortProducts')?.addEventListener('change', () => { currentPage = 1; applyProductFilters(); });
    document.querySelector('[data-clear-filters]')?.addEventListener('click', () => {
      filterInputs.forEach(input => { input.checked = false; });
      currentPage = 1;
      applyProductFilters();
    });
    document.querySelector('.pagination')?.addEventListener('click', event => {
      const pageButton = event.target.closest('[data-page]');
      if (!pageButton || pageButton.closest('.disabled')) return;
      currentPage = Number(pageButton.dataset.page);
      applyProductFilters();
      document.querySelector('.shop-results')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    applyProductFilters();
  }

  document.querySelector('[data-apply-coupon]')?.addEventListener('click', () => {
    const field = document.querySelector('#couponCode');
    const message = document.querySelector('[data-coupon-message]');
    couponActive = field?.value.trim().toUpperCase() === 'BDORGANIC';
    if (message) {
      message.textContent = couponActive ? 'BDORGANIC applied — 10% off your subtotal.' : 'That code did not match. Try BDORGANIC.';
      message.classList.toggle('text-success', couponActive);
      message.classList.toggle('text-danger', !couponActive);
    }
    renderCart();
  });
  document.querySelector('[data-checkout]')?.addEventListener('click', () => {
    const hasItems = Object.keys(getCart()).length > 0;
    if (!hasItems) window.alert('Your cart is empty. Add a product to continue.');
    // else window.alert('The next checkout step is ready. This demo does not process payments.');
  });

  document.querySelectorAll('[data-confirm-form]').forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const kind = form.dataset.confirmForm;
      const message = document.querySelector('[data-form-success-message]');
      if (message) message.textContent = kind === 'signup' ? 'Your details are saved for this demo. Welcome to Organic Food.' : 'You are signed in for this visit. Welcome back.';
      const modal = document.querySelector('#formSuccessModal');
      if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show();
    });
  });
  document.querySelectorAll('[data-toggle-password]').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      button.innerHTML = `<i class="bi bi-eye${show ? '-slash' : ''}"></i>`;
    });
  });
  document.querySelectorAll('[data-newsletter-form]').forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const message = form.parentElement.querySelector('[data-newsletter-message]') || document.querySelector('[data-newsletter-message]');
      if (message) message.textContent = 'Thanks for signing up. Watch your inbox for Organic Food updates.';
      form.reset();
    });
  });
});
