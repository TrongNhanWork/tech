const homePage = document.querySelector('.tz-home-page');

const scrollRail = (rail, direction = 1) => {
  if (!rail) return;
  const card = rail.querySelector('.product-card, .home-mini-sale-card');
  const gap = 12;
  const amount = card ? card.getBoundingClientRect().width + gap : rail.clientWidth * 0.8;
  rail.scrollBy({ left: direction * amount, behavior: 'smooth' });
};

if (homePage) {
  homePage.querySelectorAll('[data-home-countdown]').forEach((countdown) => {
    const configuredDeadline = countdown.dataset.deadline || '';
    const deadline = configuredDeadline
      ? new Date(configuredDeadline.replace(' ', 'T'))
      : new Date();
    if (!configuredDeadline || Number.isNaN(deadline.getTime())) {
      deadline.setHours(23, 59, 59, 999);
    }

    const renderCountdown = () => {
      const diff = Math.max(0, deadline.getTime() - Date.now());
      const days = Math.floor(diff / 86400000);
      const daysEl = countdown.querySelector('[data-days]');
      const hours = Math.floor((diff % 86400000) / 3600000) + (daysEl ? 0 : days * 24);
      const minutes = Math.floor((diff % 3600000) / 60000);
      const seconds = Math.floor((diff % 60000) / 1000);
      const hoursEl = countdown.querySelector('[data-hours]');
      const minutesEl = countdown.querySelector('[data-minutes]');
      const secondsEl = countdown.querySelector('[data-seconds]');
      if (daysEl) daysEl.textContent = String(days).padStart(2, '0');
      if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
      if (minutesEl) minutesEl.textContent = String(minutes).padStart(2, '0');
      if (secondsEl) secondsEl.textContent = String(seconds).padStart(2, '0');
    };

    renderCountdown();
    setInterval(renderCountdown, 1000);
  });

  homePage.querySelectorAll('[data-home-rail-wrap]').forEach((wrap) => {
    const rail = wrap.querySelector('[data-home-rail]');
    wrap.querySelector('[data-rail-prev]')?.addEventListener('click', () => scrollRail(rail, -1));
    wrap.querySelector('[data-rail-next]')?.addEventListener('click', () => scrollRail(rail, 1));
  });

  homePage.querySelectorAll('[data-mini-sale]').forEach((wrap) => {
    const rail = wrap.querySelector('[data-mini-rail]');
    wrap.querySelector('[data-mini-prev]')?.addEventListener('click', () => scrollRail(rail, -1));
    wrap.querySelector('[data-mini-next]')?.addEventListener('click', () => scrollRail(rail, 1));
  });
}

document.querySelectorAll('[data-mega-menu]').forEach((menu) => {
  const toggle = menu.querySelector('[data-mega-toggle]');
  const close = () => {
    menu.classList.remove('is-open');
    toggle?.setAttribute('aria-expanded', 'false');
  };

  toggle?.addEventListener('click', (event) => {
    event.preventDefault();
    const opened = menu.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
  });

  document.addEventListener('click', (event) => {
    if (!menu.contains(event.target)) close();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') close();
  });
});

document.querySelectorAll('[data-home-newsletter]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const input = form.querySelector('input[type="email"]');
    if (!input?.checkValidity()) {
      input?.focus();
      return;
    }
    form.reset();
    if (window.Swal) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Đã đăng ký nhận tin khuyến mãi',
        showConfirmButton: false,
        timer: 2400,
        background: '#0f172a',
        color: '#f8fafc',
      });
    }
  });
});
