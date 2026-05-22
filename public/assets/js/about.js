(() => {
  const page = document.querySelector('.tz-about-page');
  if (!page) return;

  const visual = page.querySelector('.about-hero-visual');
  if (visual && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    page.querySelector('.about-hero')?.addEventListener('mousemove', (event) => {
      const rect = visual.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width - 0.5) * 10;
      const y = ((event.clientY - rect.top) / rect.height - 0.5) * 10;
      visual.style.transform = `translate3d(${x}px, ${y}px, 0)`;
    });

    page.querySelector('.about-hero')?.addEventListener('mouseleave', () => {
      visual.style.transform = 'translate3d(0, 0, 0)';
    });
  }
})();
