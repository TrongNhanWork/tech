(() => {
  const page = document.querySelector('.tz-products-page');
  if (!page) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const panel = page.querySelector('[data-filter-panel]');
  const backdrop = page.querySelector('[data-filter-backdrop]');

  const showToast = (message, icon = 'success') => {
    if (window.Swal) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title: message,
        showConfirmButton: false,
        timer: icon === 'error' ? 3600 : 2400,
        timerProgressBar: true,
        background: '#0f172a',
        color: '#f8fafc',
        confirmButtonColor: '#ef233c',
      });
      return;
    }
    console.info(message);
  };

  const escapeHtml = (value = '') => String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

  const openFilters = () => {
    panel?.classList.add('is-open');
    backdrop?.classList.add('is-open');
    document.body.classList.add('drawer-open');
  };

  const closeFilters = () => {
    panel?.classList.remove('is-open');
    backdrop?.classList.remove('is-open');
    document.body.classList.remove('drawer-open');
  };

  page.querySelectorAll('[data-filter-open]').forEach((button) => button.addEventListener('click', openFilters));
  page.querySelector('[data-filter-close]')?.addEventListener('click', closeFilters);
  backdrop?.addEventListener('click', closeFilters);
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeFilters();
  });

  page.querySelector('[data-products-sort]')?.addEventListener('change', (event) => {
    event.currentTarget.closest('form')?.submit();
  });

  page.querySelectorAll('[data-products-view]').forEach((link) => {
    link.addEventListener('click', () => {
      page.querySelector('[data-products-grid]')?.classList.add('is-loading-skeleton');
    });
  });

  page.querySelector('[data-products-scroll-top]')?.addEventListener('click', (event) => {
    event.preventDefault();
    window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
  });

  const submitQuickCart = async (form, button) => {
    const original = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Đang thêm...';
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      });
      const data = await response.json();
      document.querySelectorAll('.cart-badge').forEach((badge) => {
        badge.textContent = data.count;
        badge.classList.remove('bump');
        requestAnimationFrame(() => badge.classList.add('bump'));
      });
      showToast(data.message || 'Đã thêm sản phẩm vào giỏ hàng.');
      Swal.close();
    } catch {
      showToast('Không thể thêm sản phẩm vào giỏ hàng.', 'error');
    } finally {
      button.disabled = false;
      button.innerHTML = original;
    }
  };

  document.addEventListener('click', (event) => {
    const quickButton = event.target.closest('.tz-products-page [data-quick-view]');
    if (!quickButton) return;

    event.preventDefault();
    event.stopPropagation();
    event.stopImmediatePropagation();

    const card = quickButton.closest('[data-product-card]');
    if (!card || !window.Swal) return;

    const base = document.body.dataset.baseUrl || '';
    const csrf = document.querySelector('input[name="_csrf"]')?.value || '';
    const stock = Number(card.dataset.quickStock || 0);

    Swal.fire({
      html: `
        <div class="products-quick-modal">
          <img src="${escapeHtml(card.dataset.quickImage)}" alt="${escapeHtml(card.dataset.quickName)}">
          <div class="products-quick-content">
            <span class="quick-brand">${escapeHtml(card.dataset.quickBrand || 'TechZone')}</span>
            <h2>${escapeHtml(card.dataset.quickName)}</h2>
            <div class="products-quick-meta">
              <span><i class="fa-solid fa-star"></i> ${escapeHtml(card.dataset.quickRating || '5.0')}</span>
              <span><i class="fa-solid ${stock > 0 ? 'fa-check' : 'fa-xmark'}"></i> ${stock > 0 ? 'Còn hàng' : 'Hết hàng'}</span>
            </div>
            <p>${escapeHtml(card.dataset.quickDesc || '')}</p>
            <div class="products-quick-price">
              <strong>${escapeHtml(card.dataset.quickPrice || '')}</strong>
              ${card.dataset.quickOldPrice ? `<del>${escapeHtml(card.dataset.quickOldPrice)}</del>` : ''}
            </div>
            <div class="products-quick-actions">
              <form action="${base}/index.php?url=cart/add" method="post" data-products-quick-cart>
                <input type="hidden" name="_csrf" value="${escapeHtml(csrf)}">
                <input type="hidden" name="product_id" value="${escapeHtml(card.dataset.productId)}">
                <input type="hidden" name="qty" value="1">
                <button class="products-btn products-btn-red" type="submit" ${stock <= 0 ? 'disabled' : ''}>
                  <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
                </button>
              </form>
              <a class="products-btn products-btn-light" href="${escapeHtml(card.dataset.quickUrl)}">Xem chi tiết</a>
            </div>
          </div>
        </div>
      `,
      showConfirmButton: false,
      showCloseButton: true,
      width: 820,
      background: '#0f172a',
      color: '#f8fafc',
      customClass: { popup: 'tz-modal products-quick-popup' },
      didOpen: (popup) => {
        const form = popup.querySelector('[data-products-quick-cart]');
        form?.addEventListener('submit', (submitEvent) => {
          submitEvent.preventDefault();
          submitQuickCart(form, form.querySelector('button[type="submit"]'));
        });
      },
    });
  }, true);
})();
