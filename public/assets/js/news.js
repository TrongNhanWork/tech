const newsPage = document.querySelector('.tz-news-page');

if (newsPage) {
  const cards = [...newsPage.querySelectorAll('[data-news-card]')];
  const searchInput = newsPage.querySelector('[data-news-search]');
  const categoryButtons = [...newsPage.querySelectorAll('[data-category]')];
  const emptyState = newsPage.querySelector('[data-news-empty]');
  const countLabel = newsPage.querySelector('[data-news-count]');
  let activeCategory = 'Tất cả';
  let searchTerm = '';

  const normalize = (value) => value.toLocaleLowerCase('vi-VN').trim();

  const applyFilters = () => {
    let visible = 0;
    cards.forEach((card) => {
      const matchCategory = activeCategory === 'Tất cả' || card.dataset.category === activeCategory;
      const text = normalize(`${card.dataset.title || ''} ${card.textContent || ''}`);
      const matchSearch = !searchTerm || text.includes(searchTerm);
      const isVisible = matchCategory && matchSearch;
      card.style.display = isVisible ? '' : 'none';
      if (isVisible) visible += 1;
    });

    emptyState?.classList.toggle('is-visible', visible === 0);
    if (countLabel) countLabel.textContent = `${visible} bài viết`;
  };

  categoryButtons.forEach((button) => {
    button.addEventListener('click', () => {
      activeCategory = button.dataset.category || 'Tất cả';
      categoryButtons.forEach((item) => item.classList.toggle('is-active', item === button));
      applyFilters();
    });
  });

  let searchTimer;
  searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
      searchTerm = normalize(searchInput.value);
      applyFilters();
    }, 180);
  });

  newsPage.querySelector('[data-news-search-form]')?.addEventListener('submit', (event) => {
    event.preventDefault();
    searchTerm = normalize(searchInput?.value || '');
    applyFilters();
  });

  newsPage.querySelector('[data-news-subscribe]')?.addEventListener('submit', (event) => {
    event.preventDefault();
    const email = event.currentTarget.querySelector('input[type="email"]');
    if (!email?.checkValidity()) {
      email?.focus();
      return;
    }
    if (window.Swal) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Đã đăng ký nhận tin TechZone',
        showConfirmButton: false,
        timer: 2400,
        background: '#0f172a',
        color: '#f8fafc',
      });
    }
    event.currentTarget.reset();
  });
}
