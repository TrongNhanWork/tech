(() => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const moneyFormatter = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', maximumFractionDigits: 0 });

  const parseChartData = (canvas) => {
    if (!canvas) return [];
    try {
      return JSON.parse(canvas.dataset.chart || '[]');
    } catch {
      return [];
    }
  };

  const baseChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    animation: { duration: prefersReducedMotion ? 0 : 850, easing: 'easeOutQuart' },
    plugins: {
      legend: { labels: { color: '#334155', font: { weight: 700 } } },
      tooltip: {
        backgroundColor: '#020617',
        titleColor: '#fff',
        bodyColor: '#e2e8f0',
        padding: 12,
        cornerRadius: 12,
      },
    },
    scales: {
      x: { ticks: { color: '#64748b' }, grid: { display: false } },
      y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(148, 163, 184, .18)' } },
    },
  };

  const createGradient = (ctx, colorA, colorB) => {
    const gradient = ctx.createLinearGradient(0, 0, 0, 280);
    gradient.addColorStop(0, colorA);
    gradient.addColorStop(1, colorB);
    return gradient;
  };

  const renderCharts = () => {
    if (!window.Chart) return;

    const revenueCanvas = document.querySelector('#tzRevenue7Chart');
    if (revenueCanvas) {
      const data = parseChartData(revenueCanvas);
      const gradient = createGradient(revenueCanvas.getContext('2d'), 'rgba(227, 0, 25, .28)', 'rgba(227, 0, 25, 0)');
      new Chart(revenueCanvas, {
        type: 'line',
        data: {
          labels: data.map((item) => item.label),
          datasets: [{
            label: 'Doanh thu',
            data: data.map((item) => Number(item.value || 0)),
            borderColor: '#e30019',
            backgroundColor: gradient,
            pointBackgroundColor: '#e30019',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            tension: .38,
            fill: true,
          }],
        },
        options: {
          ...baseChartOptions,
          plugins: {
            ...baseChartOptions.plugins,
            tooltip: {
              ...baseChartOptions.plugins.tooltip,
              callbacks: { label: (ctx) => `Doanh thu: ${moneyFormatter.format(ctx.parsed.y || 0)}` },
            },
          },
        },
      });
    }

    const statusCanvas = document.querySelector('#tzOrderStatusChart');
    if (statusCanvas) {
      const data = parseChartData(statusCanvas);
      new Chart(statusCanvas, {
        type: 'doughnut',
        data: {
          labels: data.map((item) => item.label),
          datasets: [{
            data: data.map((item) => Number(item.value || 0)),
            backgroundColor: ['#f97316', '#2563eb', '#7c3aed', '#06b6d4', '#10b981', '#ef4444', '#64748b'],
            borderWidth: 0,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '62%',
          animation: { duration: prefersReducedMotion ? 0 : 850 },
          plugins: { legend: { position: 'bottom', labels: { color: '#334155', boxWidth: 12, font: { weight: 700 } } } },
        },
      });
    }

    const topProductsCanvas = document.querySelector('#tzTopProductsChart');
    if (topProductsCanvas) {
      const data = parseChartData(topProductsCanvas);
      new Chart(topProductsCanvas, {
        type: 'bar',
        data: {
          labels: data.map((item) => String(item.name || '').slice(0, 22)),
          datasets: [{
            label: 'Đã bán',
            data: data.map((item) => Number(item.sold || 0)),
            backgroundColor: 'rgba(15, 23, 42, .86)',
            borderRadius: 12,
            maxBarThickness: 42,
          }],
        },
        options: baseChartOptions,
      });
    }

    const monthlyCanvas = document.querySelector('#tzMonthlyRevenueChart');
    if (monthlyCanvas) {
      const data = parseChartData(monthlyCanvas);
      new Chart(monthlyCanvas, {
        type: 'bar',
        data: {
          labels: data.map((item) => item.label),
          datasets: [{
            label: 'Doanh thu',
            data: data.map((item) => Number(item.value || 0)),
            backgroundColor: 'rgba(37, 99, 235, .72)',
            borderRadius: 12,
            maxBarThickness: 34,
          }],
        },
        options: {
          ...baseChartOptions,
          plugins: {
            ...baseChartOptions.plugins,
            tooltip: {
              ...baseChartOptions.plugins.tooltip,
              callbacks: { label: (ctx) => `Doanh thu: ${moneyFormatter.format(ctx.parsed.y || 0)}` },
            },
          },
        },
      });
    }
  };

  const bindNotifications = () => {
    const toggle = document.querySelector('[data-admin-notification-toggle]');
    const panel = document.querySelector('[data-admin-notification-panel]');
    if (!toggle || !panel) return;

    const close = () => {
      panel.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', (event) => {
      event.stopPropagation();
      const opened = panel.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
    });

    panel.addEventListener('click', (event) => event.stopPropagation());
    document.addEventListener('click', close);
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') close();
    });
  };

  const bindSidebar = () => {
    const openButton = document.querySelector('[data-admin-sidebar-toggle]');
    const closeButton = document.querySelector('[data-admin-sidebar-close]');
    const backdrop = document.querySelector('[data-admin-sidebar-backdrop]');
    const open = () => document.body.classList.add('admin-sidebar-open');
    const close = () => document.body.classList.remove('admin-sidebar-open');

    openButton?.addEventListener('click', open);
    closeButton?.addEventListener('click', close);
    backdrop?.addEventListener('click', close);
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') close();
    });
  };

  bindNotifications();
  bindSidebar();
  if (document.querySelector('.admin-dashboard-page')) {
    renderCharts();
  }
})();
