// ============================
// MAISON MODE - App JavaScript
// ============================

document.addEventListener('DOMContentLoaded', () => {

  // ---- NAVBAR ----
  const navbar = document.getElementById('navbar');
  const menuToggle = document.getElementById('menuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileOverlay = document.getElementById('mobileOverlay');
  const mobileClose = document.getElementById('mobileClose');

  function openMobileMenu() {
    mobileMenu?.classList.add('open');
    mobileOverlay?.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  function closeMobileMenu() {
    mobileMenu?.classList.remove('open');
    mobileOverlay?.classList.remove('show');
    document.body.style.overflow = '';
  }

  menuToggle?.addEventListener('click', openMobileMenu);
  mobileClose?.addEventListener('click', closeMobileMenu);
  mobileOverlay?.addEventListener('click', closeMobileMenu);

  // Scroll effect on navbar
  window.addEventListener('scroll', () => {
    if (window.scrollY > 80) {
      navbar?.classList.add('scrolled');
    } else {
      navbar?.classList.remove('scrolled');
    }
  });

  // ---- SEARCH BAR ----
  const searchToggle = document.getElementById('searchToggle');
  const searchBar = document.getElementById('searchBar');
  const searchClose = document.getElementById('searchClose');

  searchToggle?.addEventListener('click', (e) => {
    e.preventDefault();
    searchBar?.classList.toggle('active');
    if (searchBar?.classList.contains('active')) {
      searchBar.querySelector('input')?.focus();
    }
  });
  searchClose?.addEventListener('click', () => {
    searchBar?.classList.remove('active');
  });

  // ---- CART BADGE ----
  async function fetchCartCount() {
    try {
      const res = await fetch('/panier/count', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if (res.ok) {
        const data = await res.json();
        updateCartBadge(data.count);
      }
    } catch (e) { /* silent */ }
  }

  function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
      badge.textContent = count;
      badge.style.display = count > 0 ? 'flex' : 'none';
    }
  }

  // ---- ADD TO CART (product cards) ----
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn--add-to-cart');
    if (!btn) return;
    e.preventDefault();

    const productId = btn.dataset.productId;
    const variantId = btn.dataset.variantId;
    if (!productId || !variantId) return;

    const formData = new FormData();
    formData.append('productId', productId);
    formData.append('variantId', variantId);
    formData.append('quantity', 1);

    try {
      const res = await fetch('/panier/ajouter', { method: 'POST', body: formData });
      const data = await res.json();
      if (data.success) {
        updateCartBadge(data.count);
        showNotification(data.message || 'Ajouté au panier !');

        // Animate btn
        const origText = btn.innerHTML;
        btn.innerHTML = '<i class="ri-check-line"></i> Ajouté';
        btn.style.background = '#4CAF50';
        setTimeout(() => {
          btn.innerHTML = origText;
          btn.style.background = '';
        }, 1800);
      }
    } catch (e) {
      showNotification('Erreur réseau.', 'error');
    }
  });

  // ---- SHOP FILTERS (mobile) ----
  const filtersToggle = document.getElementById('filtersToggle');
  const shopFilters = document.getElementById('shopFilters');
  const filtersClose = document.getElementById('filtersClose');
  const filtersOverlay = document.getElementById('filtersOverlay');

  filtersToggle?.addEventListener('click', () => {
    shopFilters?.classList.add('open');
    filtersOverlay?.classList.add('show');
    document.body.style.overflow = 'hidden';
  });

  function closeFilters() {
    shopFilters?.classList.remove('open');
    filtersOverlay?.classList.remove('show');
    document.body.style.overflow = '';
  }
  filtersClose?.addEventListener('click', closeFilters);
  filtersOverlay?.addEventListener('click', closeFilters);

  // ---- PASSWORD TOGGLE ----
  document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.parentElement.querySelector('input');
      if (input) {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.querySelector('i').className = isPassword ? 'ri-eye-off-line' : 'ri-eye-line';
      }
    });
  });

  // ---- FLASH AUTO DISMISS ----
  document.querySelectorAll('.flash').forEach(flash => {
    setTimeout(() => {
      flash.style.opacity = '0';
      flash.style.transform = 'translateX(100%)';
      flash.style.transition = 'all .3s ease';
      setTimeout(() => flash.remove(), 300);
    }, 4000);
  });

  // ---- WISHLIST (local storage) ----
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.wishlist-btn');
    if (!btn) return;
    const icon = btn.querySelector('i');
    const isFilled = icon.classList.contains('ri-heart-fill');
    icon.className = isFilled ? 'ri-heart-line' : 'ri-heart-fill';
    if (!isFilled) icon.style.color = '#e53935';
    else icon.style.color = '';
  });

  // Initialize
  fetchCartCount();
});

// ---- NOTIFICATION ----
function showNotification(message, type = 'success') {
  const existing = document.querySelector('.notification');
  if (existing) existing.remove();

  const notif = document.createElement('div');
  notif.className = 'notification';
  notif.textContent = message;
  if (type === 'error') notif.style.background = '#c62828';
  document.body.appendChild(notif);

  setTimeout(() => {
    notif.style.opacity = '0';
    notif.style.transform = 'translateX(-50%) translateY(1rem)';
    notif.style.transition = 'all .3s ease';
    setTimeout(() => notif.remove(), 300);
  }, 2500);
}
