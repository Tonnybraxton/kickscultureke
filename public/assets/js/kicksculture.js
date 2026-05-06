/* ===================================================
   KicksCultureKE — Global JavaScript
   Cart · Currency Toggle · Filters · Sole Score Chatbot
=================================================== */

(function () {
  'use strict';

  // ── CART MANAGEMENT ──
  const Cart = {
    KEY: 'kck_cart',
    get items() {
      try { return JSON.parse(localStorage.getItem(this.KEY)) || []; }
      catch { return []; }
    },
    save(items) {
      localStorage.setItem(this.KEY, JSON.stringify(items));
      this.updateBadge();
    },
    add(productId, name, price, size, image) {
      const items = this.items;
      const existing = items.find(i => i.id === productId && i.size === size);
      if (existing) {
        existing.qty += 1;
      } else {
        items.push({ id: productId, name, price: parseFloat(price), size, image, qty: 1 });
      }
      this.save(items);
      this.showNotification(name + ' added to cart');
    },
    remove(productId, size) {
      const items = this.items.filter(i => !(i.id === productId && i.size === size));
      this.save(items);
    },
    clear() {
      localStorage.removeItem(this.KEY);
      this.updateBadge();
    },
    get total() {
      return this.items.reduce((sum, i) => sum + (i.price * i.qty), 0);
    },
    get count() {
      return this.items.reduce((sum, i) => sum + i.qty, 0);
    },
    updateBadge() {
      const count = this.count;
      document.querySelectorAll('#cartCount, #cartCountDesktop').forEach(el => {
        el.textContent = count;
      });
    },
    showNotification(msg) {
      const notif = document.createElement('div');
      notif.className = 'cart-notification';
      notif.innerHTML = '<i class="fa fa-check-circle"></i> ' + msg;
      notif.style.cssText = 'position:fixed;top:80px;right:20px;background:#00ff87;color:#000;padding:12px 20px;border-radius:4px;font-family:var(--font-body);font-size:13px;font-weight:600;z-index:10000;animation:slideIn 0.3s ease;box-shadow:0 4px 20px rgba(0,255,135,0.3);';
      document.body.appendChild(notif);
      setTimeout(() => {
        notif.style.opacity = '0';
        notif.style.transition = 'opacity 0.3s';
        setTimeout(() => notif.remove(), 300);
      }, 2500);
    }
  };

  window.Cart = Cart;

  // Quick Add to Cart from product card
  window.quickAddToCart = function (productId) {
    const card = document.querySelector('.product-card[data-id="' + productId + '"]');
    if (!card) return;
    const name = card.querySelector('.product-name')?.textContent || 'Sneaker';
    const price = card.dataset.price || 0;
    const selectedSize = card.querySelector('.quick-size.active');
    const size = selectedSize ? selectedSize.dataset.size : '10';
    const image = card.querySelector('.product-img')?.src || '';
    Cart.add(productId, name, price, size, image);
  };

  // Quick size selection on card back
  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('quick-size')) {
      const parent = e.target.closest('.card-back');
      if (parent) {
        parent.querySelectorAll('.quick-size').forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
      }
    }
  });

  // ── WISHLIST ──
  const Wishlist = {
    KEY: 'kck_wishlist',
    get items() {
      try { return JSON.parse(localStorage.getItem(this.KEY)) || []; }
      catch { return []; }
    },
    toggle(productId) {
      let items = this.items;
      const idx = items.indexOf(productId);
      if (idx > -1) {
        items.splice(idx, 1);
        Cart.showNotification('Removed from wishlist');
      } else {
        items.push(productId);
        Cart.showNotification('Saved to wishlist');
      }
      localStorage.setItem(this.KEY, JSON.stringify(items));
    }
  };

  window.toggleWishlist = function (productId) {
    Wishlist.toggle(productId);
  };

  // ── CURRENCY TOGGLE ──
  const EXCHANGE_RATE = 0.0077; // 1 KES ≈ $0.0077 (approx)

  document.querySelectorAll('.currency-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.currency-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const currency = this.dataset.currency;
      toggleCurrency(currency);
    });
  });

  function toggleCurrency(currency) {
    document.querySelectorAll('.product-price').forEach(el => {
      const card = el.closest('.product-card') || el.closest('[data-price]');
      if (!card) return;
      const kesPrice = parseFloat(card.dataset.price);
      if (isNaN(kesPrice)) return;

      if (currency === 'USD') {
        const usdPrice = Math.round(kesPrice * EXCHANGE_RATE);
        el.innerHTML = '$' + usdPrice.toLocaleString() +
          ' <span class="usd-price">&asymp; KSh ' + kesPrice.toLocaleString() + '</span>';
      } else {
        el.innerHTML = 'KSh ' + kesPrice.toLocaleString() +
          ' <span class="usd-price">&asymp; $' + Math.round(kesPrice * EXCHANGE_RATE).toLocaleString() + '</span>';
      }
    });
  }

  // ── SORT OPTIONS ──
  document.querySelectorAll('.sort-option').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.sort-option').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const sort = this.dataset.sort;
      sortProducts(sort);
    });
  });

  function sortProducts(criteria) {
    const grid = document.getElementById('productGrid');
    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('.product-card'));

    cards.sort(function (a, b) {
      const priceA = parseFloat(a.dataset.price) || 0;
      const priceB = parseFloat(b.dataset.price) || 0;
      switch (criteria) {
        case 'price_asc': return priceA - priceB;
        case 'price_desc': return priceB - priceA;
        case 'new_arrivals': return parseInt(b.dataset.id) - parseInt(a.dataset.id);
        default: return 0;
      }
    });

    cards.forEach(card => grid.appendChild(card));
  }

  // ── FILTER MANAGEMENT ──
  let activeFilters = { brand: [], size: [], gender: [], county: [], condition: [] };

  window.toggleSize = function (btn) {
    btn.classList.toggle('active');
    updateFilterCount();
  };

  window.clearFilter = function (group) {
    document.querySelectorAll('.filter-input[data-group="' + group + '"]').forEach(input => {
      input.checked = false;
    });
    if (group === 'size') {
      document.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('active'));
    }
    updateFilterCount();
  };

  window.resetFilters = function () {
    document.querySelectorAll('.filter-input').forEach(input => { input.checked = false; });
    document.querySelectorAll('.size-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById('priceMin') && (document.getElementById('priceMin').value = '');
    document.getElementById('priceMax') && (document.getElementById('priceMax').value = '');
    document.getElementById('priceSlider') && (document.getElementById('priceSlider').value = 150000);
    updateFilterCount();
  };

  window.applyFilters = function () {
    // Collect active filters
    activeFilters.brand = [];
    activeFilters.gender = [];
    activeFilters.county = [];
    activeFilters.condition = [];
    activeFilters.size = [];

    document.querySelectorAll('.filter-input:checked').forEach(input => {
      const group = input.dataset.group;
      if (activeFilters[group]) activeFilters[group].push(input.value);
    });

    document.querySelectorAll('.size-btn.active').forEach(btn => {
      activeFilters.size.push(btn.dataset.size);
    });

    // Close mobile sidebar
    const sidebar = document.getElementById('kckSidebar');
    if (sidebar) sidebar.classList.remove('open');

    updateFilterCount();
  };

  function updateFilterCount() {
    let count = 0;
    count += document.querySelectorAll('.filter-input:checked').length;
    count += document.querySelectorAll('.size-btn.active').length;
    document.querySelectorAll('#filterCount, #filterCountMobile').forEach(el => {
      el.textContent = count;
    });
  }

  // ── SIDEBAR TOGGLE (MOBILE) ──
  window.toggleSidebar = function () {
    const sidebar = document.getElementById('kckSidebar');
    const arrow = document.getElementById('filterToggleArrow');
    if (sidebar) {
      sidebar.classList.toggle('open');
      if (arrow) arrow.innerHTML = sidebar.classList.contains('open') ? '&#9650;' : '&#9660;';
    }
  };

  // ── PRICE SLIDER SYNC ──
  const priceSlider = document.getElementById('priceSlider');
  const priceMax = document.getElementById('priceMax');
  if (priceSlider && priceMax) {
    priceSlider.addEventListener('input', function () {
      priceMax.value = this.value;
    });
  }

  // ── SOLE SCORE CHATBOT ──
  const fab = document.getElementById('solescoreFab');
  const modal = document.getElementById('solescoreModal');
  const closeBtn = document.getElementById('solescoreClose');
  const form = document.getElementById('solescoreForm');
  const input = document.getElementById('solescoreInput');
  const messages = document.getElementById('solescoreMessages');

  if (fab && modal) {
    fab.addEventListener('click', function () {
      modal.classList.toggle('open');
    });
  }

  if (closeBtn && modal) {
    closeBtn.addEventListener('click', function () {
      modal.classList.remove('open');
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const msg = input.value.trim();
      if (!msg) return;

      // User message
      const userDiv = document.createElement('div');
      userDiv.className = 'user-msg';
      userDiv.textContent = msg;
      messages.appendChild(userDiv);
      input.value = '';
      messages.scrollTop = messages.scrollHeight;

      // Bot response (local fallback)
      setTimeout(function () {
        const response = getSolescoreResponse(msg);
        const botDiv = document.createElement('div');
        botDiv.className = 'bot-msg';
        botDiv.textContent = response;
        messages.appendChild(botDiv);
        messages.scrollTop = messages.scrollHeight;
      }, 800);
    });
  }

  function getSolescoreResponse(msg) {
    const lower = msg.toLowerCase();

    // Kiswahili detection
    if (lower.includes('bei') || lower.includes('ngapi') || lower.includes('shilling')) {
      return 'Bei inategemea model na condition. Jordan 4 ni kati ya KSh 15,000 - KSh 45,000. Nike Air Max kuanzia KSh 8,000. Tuma jina kamili ya sneaker unayotaka kujua bei halisi.';
    }
    if (lower.includes('mpesa') || lower.includes('m-pesa') || lower.includes('kulipa')) {
      return 'Unaweza kulipa na M-Pesa! Checkout, weka namba yako ya M-Pesa (254XXXXXXXXX), utapata STK push notification. Confirm payment kwenye simu yako.';
    }
    if (lower.includes('fake') || lower.includes('original') || lower.includes('legit') || lower.includes('authenticate') || lower.includes('bandia')) {
      return 'Kila sneaker ya "Verified" imepitia authentication ya hatua 5: box label check, stitching quality, sole pattern, material test, na UV light check. Pata verification kwa KSh 500 tu!';
    }
    if (lower.includes('jordan 4') || lower.includes('j4')) {
      return 'Jordan 4 prices in Kenya:\n- Military Black: KSh 22,000 - KSh 28,000\n- Thunder: KSh 25,000 - KSh 35,000\n- Red Cement: KSh 20,000 - KSh 30,000\n- Off-White Sail: KSh 60,000+ (Grail)\nAll prices depend on condition and size.';
    }
    if (lower.includes('jordan') || lower.includes('j1') || lower.includes('j3')) {
      return 'Air Jordans are our top sellers! Jordan 1 Retro High from KSh 15,000. Jordan 3 from KSh 18,000. Check the shop page for latest inventory. Most sizes 7-13 available.';
    }
    if (lower.includes('yeezy') || lower.includes('ye')) {
      return 'Yeezy prices in Kenya: Yeezy 350 v2: KSh 18,000 - KSh 35,000. Yeezy Slide: KSh 8,000 - KSh 15,000. Yeezy 500: KSh 20,000 - KSh 30,000. Post-Adidas models may vary.';
    }
    if (lower.includes('delivery') || lower.includes('shipping') || lower.includes('deliver')) {
      return 'Delivery options:\n- Nairobi CBD: FREE (same-day/next-day)\n- Nairobi (zones 1-4): KSh 200 (1-2 days)\n- Upcountry: KSh 400-800 (2-5 days)\nCouriers: G4S, Wells Fargo, Sendy. You\'ll get SMS tracking!';
    }
    if (lower.includes('sell') || lower.includes('list') || lower.includes('uza')) {
      return 'Unataka kuuza sneakers? Tengeneza account ya bure, piga picha nzuri za sneaker zako, set bei yako kwa KSh, na publish! Sisi tunachukua 8% commission peke yake baada ya kuuza.';
    }
    if (lower.includes('size') || lower.includes('saizi')) {
      return 'Size chart:\n- US 7 = UK 6 = EU 40\n- US 8 = UK 7 = EU 41\n- US 9 = UK 8 = EU 42.5\n- US 10 = UK 9 = EU 44\n- US 11 = UK 10 = EU 45\nMost sellers list in US sizing. DM us if unsure!';
    }
    if (lower.includes('hello') || lower.includes('hi') || lower.includes('sema') || lower.includes('mambo') || lower.includes('niaje')) {
      return 'Sema! Karibu KicksCultureKE! I can help with sneaker prices, authentication, delivery info, and more. What kicks are you looking for?';
    }
    if (lower.includes('cheap') || lower.includes('budget') || lower.includes('affordable')) {
      return 'Budget picks under KSh 5,000: Converse All Star from KSh 3,500, Vans Old Skool from KSh 4,000, Nike Court Vision from KSh 4,500. Check the "Under KSh 5,000" collection!';
    }

    return 'Thanks for asking! I can help with sneaker prices, authentication, M-Pesa payments, delivery info, and sizing. Try asking: "Bei ya Jordan 4?" or "How do I authenticate my kicks?"';
  }

  // ── INIT ──
  document.addEventListener('DOMContentLoaded', function () {
    Cart.updateBadge();
  });

})();
