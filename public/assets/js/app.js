const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const toast = (message, icon = 'success') => {
  if (!message) return;
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon,
    title: message,
    showConfirmButton: false,
    timer: icon === 'error' ? 3600 : 2600,
    timerProgressBar: true,
    background: '#0f172a',
    color: '#f8fafc',
    iconColor: icon === 'success' ? '#22c55e' : icon === 'warning' ? '#f59e0b' : '#ef4444',
    customClass: { popup: 'tz-toast' },
  });
};

const setButtonLoading = (button, loadingText = 'Đang xử lý...') => {
  if (!button) return () => {};
  const original = button.innerHTML;
  button.disabled = true;
  button.classList.add('is-loading');
  button.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i> ${loadingText}`;
  return () => {
    button.disabled = false;
    button.classList.remove('is-loading');
    button.innerHTML = original;
  };
};

const fallbackUploadImage = `${document.body?.dataset.baseUrl || '/Tech'}/public/uploads/products/default.svg`;

document.addEventListener('error', (event) => {
  const image = event.target;
  if (!(image instanceof HTMLImageElement) || image.dataset.fallbackApplied === '1') {
    return;
  }
  image.dataset.fallbackApplied = '1';
  image.src = image.dataset.fallbackSrc || fallbackUploadImage;
}, true);

const showSkeleton = (type = 'products') => {
  const target = document.querySelector(`[data-skeleton-container="${type}"]`)
    || (type === 'table' ? document.querySelector('.table-responsive, .table-wrap') : null);
  if (!target) return;
  const count = type === 'table' ? 6 : 8;
  const card = type === 'table'
    ? '<div class="skeleton-row"><span></span><span></span><span></span><span></span></div>'
    : '<article class="skeleton-card"><div></div><span></span><span></span><strong></strong></article>';
  target.classList.add('is-loading-skeleton');
  target.innerHTML = Array.from({ length: count }, () => card).join('');
};

document.querySelectorAll('[data-confirm]').forEach((button) => {
  button.addEventListener('click', (event) => {
    event.preventDefault();
    Swal.fire({
      title: button.dataset.confirm || 'Xác nhận thao tác?',
      text: 'Hành động này sẽ được ghi nhận trong hệ thống.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Đồng ý',
      cancelButtonText: 'Hủy',
      reverseButtons: true,
      focusCancel: true,
      background: '#0f172a',
      color: '#f8fafc',
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#334155',
      customClass: { popup: 'tz-modal' },
      showClass: { popup: 'swal2-show tz-modal-in' },
      hideClass: { popup: 'swal2-hide tz-modal-out' },
    }).then((result) => {
      if (result.isConfirmed) button.closest('form')?.submit();
    });
  });
});

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (!entry.isIntersecting) return;
    entry.target.classList.add('in-view');
    if (entry.target.classList.contains('stagger')) {
      [...entry.target.children].forEach((child, index) => {
        child.style.transitionDelay = `${Math.min(index * 55, 420)}ms`;
        child.classList.add('in-view');
      });
    }
    revealObserver.unobserve(entry.target);
  });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

if (!prefersReducedMotion) {
  document.querySelectorAll('.reveal, .stagger, .product-card, .card, .stat-card').forEach((el) => revealObserver.observe(el));
} else {
  document.querySelectorAll('.reveal, .stagger, .product-card, .card, .stat-card').forEach((el) => el.classList.add('in-view'));
}

document.querySelectorAll('[data-counter]').forEach((counter) => {
  const target = Number(counter.dataset.counter || 0);
  let current = 0;
  const step = Math.max(1, Math.ceil(target / 46));
  const tick = () => {
    current = Math.min(target, current + step);
    counter.textContent = current.toLocaleString('vi-VN');
    if (current < target) requestAnimationFrame(tick);
  };
  tick();
});

const siteHeader = document.querySelector('[data-site-header], .site-header, .admin-header');
const backToTop = document.querySelector('[data-back-to-top]');
const onScroll = () => {
  const scrolled = window.scrollY > 12;
  siteHeader?.classList.toggle('is-scrolled', scrolled);
  backToTop?.classList.toggle('is-visible', window.scrollY > 500);
};
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

const drawer = document.querySelector('[data-mobile-drawer]');
const backdrop = document.querySelector('[data-mobile-backdrop]');
const openDrawer = () => {
  drawer?.classList.add('is-open');
  backdrop?.classList.add('is-open');
  document.body.classList.add('drawer-open');
  drawer?.setAttribute('aria-hidden', 'false');
};
const closeDrawer = () => {
  drawer?.classList.remove('is-open');
  backdrop?.classList.remove('is-open');
  document.body.classList.remove('drawer-open');
  drawer?.setAttribute('aria-hidden', 'true');
};
document.querySelector('[data-mobile-menu-open]')?.addEventListener('click', openDrawer);
document.querySelector('[data-mobile-menu-close]')?.addEventListener('click', closeDrawer);
backdrop?.addEventListener('click', closeDrawer);
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') closeDrawer();
});

document.querySelectorAll('form[data-show-skeleton]').forEach((form) => {
  form.addEventListener('submit', () => showSkeleton(form.dataset.showSkeleton));
});

document.addEventListener('submit', (event) => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement)) return;
  if (form.matches('[data-ajax-cart]')) return;
  const submitter = event.submitter || form.querySelector('button[type="submit"]');
  if (!submitter || submitter.dataset.confirm) return;
  if (document.body.classList.contains('admin-body')) showSkeleton('table');
  setButtonLoading(submitter, 'Đang xử lý...');
});

document.querySelectorAll('input[required], textarea[required], select[required]').forEach((field) => {
  const validate = () => field.toggleAttribute('data-invalid', !field.checkValidity());
  field.addEventListener('blur', validate);
  field.addEventListener('input', validate);
});

document.querySelectorAll('[data-toast]').forEach((el) => {
  toast(el.dataset.toast, el.classList.contains('error') ? 'error' : el.classList.contains('warning') ? 'warning' : 'success');
});

const tableSearch = document.querySelector('[data-table-search]');
if (tableSearch) {
  tableSearch.addEventListener('input', () => {
    const term = tableSearch.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach((row) => {
      row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
    });
  });
}

const chartOptions = {
  plugins: { legend: { labels: { color: '#dbeafe' } } },
  scales: { x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,.12)' } }, y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,.12)' } } },
  animation: { duration: prefersReducedMotion ? 0 : 900, easing: 'easeOutQuart' },
};

const revenueCanvas = document.querySelector('#revenueChart');
if (revenueCanvas && window.Chart) {
  const data = JSON.parse(revenueCanvas.dataset.chart || '[]');
  new Chart(revenueCanvas, {
    type: 'line',
    data: {
      labels: data.map((item) => item.label),
      datasets: [{ label: 'Doanh thu', data: data.map((item) => item.value), borderColor: '#22d3ee', backgroundColor: 'rgba(34,211,238,.18)', tension: .35, fill: true }],
    },
    options: chartOptions,
  });
}

const statusCanvas = document.querySelector('#statusChart');
if (statusCanvas && window.Chart) {
  const data = JSON.parse(statusCanvas.dataset.chart || '[]');
  new Chart(statusCanvas, {
    type: 'doughnut',
    data: {
      labels: data.map((item) => item.label),
      datasets: [{ data: data.map((item) => item.value), backgroundColor: ['#22d3ee', '#a78bfa', '#34d399', '#f59e0b', '#ef4444', '#64748b'] }],
    },
    options: { plugins: { legend: { labels: { color: '#dbeafe' } } }, animation: { duration: prefersReducedMotion ? 0 : 900 } },
  });
}

const categoryCanvas = document.querySelector('#categoryChart');
if (categoryCanvas && window.Chart) {
  const data = JSON.parse(categoryCanvas.dataset.chart || '[]');
  new Chart(categoryCanvas, {
    type: 'bar',
    data: {
      labels: data.map((item) => item.label),
      datasets: [{ label: 'Doanh thu', data: data.map((item) => item.value), backgroundColor: 'rgba(34,211,238,.55)', borderColor: '#22d3ee', borderWidth: 1, borderRadius: 10 }],
    },
    options: chartOptions,
  });
}

const ajaxSearch = document.querySelector('[data-ajax-search]');
const suggestBox = document.querySelector('[data-search-suggest]');
if (ajaxSearch && suggestBox) {
  let timer;
  let controller;
  const closeSuggest = () => {
    suggestBox.innerHTML = '';
    suggestBox.classList.remove('open');
  };
  ajaxSearch.addEventListener('input', () => {
    clearTimeout(timer);
    const q = ajaxSearch.value.trim();
    if (q.length < 2) {
      closeSuggest();
      return;
    }
    suggestBox.innerHTML = '<div class="suggest-state"><i class="fa-solid fa-circle-notch fa-spin"></i> Đang tìm sản phẩm...</div>';
    suggestBox.classList.add('open');
    timer = setTimeout(async () => {
      controller?.abort();
      controller = new AbortController();
      try {
        const separator = ajaxSearch.dataset.searchUrl.includes('?') ? '&' : '?';
        const response = await fetch(`${ajaxSearch.dataset.searchUrl}${separator}q=${encodeURIComponent(q)}`, { signal: controller.signal });
        const items = await response.json();
        if (!items.length) {
          suggestBox.innerHTML = '<div class="suggest-state"><i class="fa-regular fa-face-frown"></i> Không tìm thấy sản phẩm</div>';
          return;
        }
        suggestBox.innerHTML = items.map((item) => `
          <a href="${item.url}">
            <img src="${item.image}" alt="" loading="lazy">
            <span>${item.name}<small>${item.price}</small></span>
          </a>
        `).join('');
      } catch (error) {
        if (error.name !== 'AbortError') {
          suggestBox.innerHTML = '<div class="suggest-state"><i class="fa-solid fa-triangle-exclamation"></i> Không thể tải gợi ý</div>';
        }
      }
    }, 260);
  });
  document.addEventListener('click', (event) => {
    if (!suggestBox.contains(event.target) && event.target !== ajaxSearch) closeSuggest();
  });
}

document.querySelectorAll('[data-gallery-thumbs] img').forEach((thumb) => {
  thumb.addEventListener('click', () => {
    const main = document.querySelector('.main-image');
    if (main) main.src = thumb.src;
  });
});

document.querySelectorAll('[data-ajax-cart]').forEach((form) => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const submitter = event.submitter || form.querySelector('button[type="submit"]');
    const restore = setButtonLoading(submitter, 'Đang thêm...');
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
      toast(data.message || 'Đã thêm sản phẩm vào giỏ hàng.', data.ok === false ? 'warning' : 'success');
    } catch {
      toast('Không thể thêm sản phẩm vào giỏ hàng.', 'error');
    } finally {
      restore();
    }
  });
});

const voucherInput = document.querySelector('[data-voucher-code]');
if (voucherInput) {
  voucherInput.addEventListener('change', async () => {
    const form = voucherInput.closest('form');
    const response = await fetch(voucherInput.dataset.voucherUrl, {
      method: 'POST',
      body: new FormData(form),
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    const data = await response.json();
    document.querySelector('[data-voucher-discount]').textContent = data.discount;
    document.querySelector('[data-voucher-total]').textContent = data.grand_total;
    toast(data.message, data.ok ? 'success' : 'warning');
  });
}

document.querySelectorAll('[data-wishlist]').forEach((button) => {
  button.addEventListener('click', async () => {
    const form = new FormData();
    const csrf = document.querySelector('input[name="_csrf"]')?.value || '';
    form.append('_csrf', csrf);
    form.append('product_id', button.dataset.productId);
    const response = await fetch(`${document.body.dataset.baseUrl || '/Tech'}/index.php?url=wishlist/toggle`, {
      method: 'POST',
      body: form,
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (response.redirected || response.url.includes('/login')) {
      Swal.fire({
        title: 'Bạn cần đăng nhập',
        text: 'Đăng nhập để lưu sản phẩm yêu thích và đồng bộ giỏ hàng.',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Đăng nhập',
        cancelButtonText: 'Để sau',
        background: '#0f172a',
        color: '#f8fafc',
        confirmButtonColor: '#22d3ee',
        customClass: { popup: 'tz-modal' },
      }).then((result) => {
        if (result.isConfirmed) window.location.href = `${document.body.dataset.baseUrl || '/Tech'}/login`;
      });
      return;
    }
    const data = await response.json();
    button.classList.toggle('active', data.active);
    button.querySelector('i')?.classList.toggle('fa-solid', data.active);
    toast(data.message);
  });
});

document.querySelectorAll('[data-quick-view]').forEach((button) => {
  button.addEventListener('click', (event) => {
    event.preventDefault();
    event.stopPropagation();
    const card = button.closest('[data-product-card]');
    if (!card) return;
    Swal.fire({
      html: `
        <div class="quick-view-modal">
          <img src="${card.dataset.quickImage}" alt="">
          <div>
            <span>TechZone Quick View</span>
            <h2>${card.dataset.quickName}</h2>
            <p>${card.dataset.quickDesc}</p>
            <strong>${card.dataset.quickPrice}</strong>
            <a class="btn btn-primary" href="${card.dataset.quickUrl}">Xem chi tiết <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      `,
      showConfirmButton: false,
      showCloseButton: true,
      background: '#0f172a',
      color: '#f8fafc',
      width: 760,
      customClass: { popup: 'tz-modal quick-view-popup' },
    });
  });
});

const buildForm = document.querySelector('[data-pc-build]');
if (buildForm) {
  const updateBuild = () => {
    const selects = [...buildForm.querySelectorAll('[data-build-part]')];
    const total = selects.reduce((sum, select) => sum + Number(select.selectedOptions[0]?.dataset.price || 0), 0);
    const missing = selects.filter((select) => !select.value).length;
    document.querySelector('[data-build-total]').textContent = total.toLocaleString('vi-VN') + 'đ';
    document.querySelector('[data-build-warning]').textContent = missing ? `Thiếu ${missing} linh kiện` : 'Cấu hình đã đủ linh kiện';
  };
  buildForm.querySelectorAll('[data-build-part]').forEach((select) => select.addEventListener('change', updateBuild));
  updateBuild();
}
