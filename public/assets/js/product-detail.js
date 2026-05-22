// Product detail interactions: gallery, countdown, tabs and buy-now flow.
(() => {
  const page = document.querySelector('.tz-product-page');
  if (!page) return;

  const showToast = (message, icon = 'success') => {
    if (!window.Swal) return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon,
      title: message,
      showConfirmButton: false,
      timer: icon === 'error' ? 3200 : 2300,
      timerProgressBar: true,
      background: '#0f172a',
      color: '#f8fafc',
    });
  };

  page.querySelectorAll('[data-product-thumbs]').forEach((rail) => {
    const mainImage = page.querySelector('[data-product-main-image]');
    const thumbs = rail.querySelectorAll('.tz-thumb');

    const activate = (thumb) => {
      const nextImage = thumb.dataset.image;
      if (!nextImage || !mainImage) return;
      thumbs.forEach((item) => item.classList.remove('is-active'));
      thumb.classList.add('is-active');
      mainImage.style.opacity = '0.45';
      window.setTimeout(() => {
        mainImage.src = nextImage;
        mainImage.style.opacity = '1';
      }, 90);
    };

    thumbs.forEach((thumb) => {
      thumb.addEventListener('click', () => activate(thumb));
      thumb.addEventListener('mouseenter', () => activate(thumb));
    });
  });

  const countdown = page.querySelector('[data-product-countdown]');
  if (countdown) {
    const deadlineValue = countdown.dataset.deadline || '';
    const parsedDeadline = deadlineValue ? new Date(deadlineValue.replace(' ', 'T')).getTime() : NaN;
    const end = Number.isNaN(parsedDeadline)
      ? Date.now() + ((2 * 60 * 60) + (32 * 60) + 45) * 1000
      : parsedDeadline;
    const tick = () => {
      const remaining = Math.max(0, Math.floor((end - Date.now()) / 1000));
      const hours = String(Math.floor(remaining / 3600)).padStart(2, '0');
      const minutes = String(Math.floor((remaining % 3600) / 60)).padStart(2, '0');
      const seconds = String(remaining % 60).padStart(2, '0');
      countdown.textContent = `${hours}:${minutes}:${seconds}`;
      if (remaining > 0) window.setTimeout(tick, 1000);
    };
    tick();
  }

  page.querySelectorAll('.tz-buy-form').forEach((form) => {
    form.querySelectorAll('.tz-option-row').forEach((group) => {
      group.querySelectorAll('.tz-option-pill').forEach((option) => {
        option.addEventListener('click', () => {
          group.querySelectorAll('.tz-option-pill').forEach((item) => item.classList.remove('is-active'));
          option.classList.add('is-active');
        });
      });
    });

    form.querySelector('[data-buy-now-action]')?.addEventListener('click', async (event) => {
      const button = event.currentTarget;
      const original = button.innerHTML;
      button.disabled = true;
      button.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Đang chuyển...';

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
        window.location.href = `${document.body.dataset.baseUrl || '/Tech'}/index.php?url=checkout`;
      } catch {
        button.disabled = false;
        button.innerHTML = original;
        showToast('Không thể chuyển tới thanh toán.', 'error');
      }
    });
  });

  page.querySelectorAll('[data-detail-tabs]').forEach((tabs) => {
    const buttons = tabs.querySelectorAll('[data-tab-target]');
    const panels = page.querySelectorAll('[data-tab-panel]');

    buttons.forEach((button) => {
      button.addEventListener('click', () => {
        const target = button.dataset.tabTarget;
        buttons.forEach((item) => item.classList.toggle('is-active', item === button));
        panels.forEach((panel) => panel.classList.toggle('is-active', panel.dataset.tabPanel === target));
      });
    });
  });

  page.querySelector('[data-product-chat]')?.addEventListener('click', () => {
    showToast('TechZone đã nhận yêu cầu chat. Nhân viên sẽ phản hồi ngay.', 'success');
  });
})();
