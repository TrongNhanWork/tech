const contactPage = document.querySelector('.tz-contact-page');

if (contactPage) {
  const form = contactPage.querySelector('[data-contact-form]');

  form?.addEventListener('submit', (event) => {
    const fields = [...form.querySelectorAll('input[required], select[required], textarea[required]')];
    const invalid = fields.find((field) => !field.checkValidity());

    fields.forEach((field) => field.toggleAttribute('data-invalid', !field.checkValidity()));

    if (invalid) {
      event.preventDefault();
      invalid.focus();
      if (window.Swal) {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'warning',
          title: 'Vui lòng kiểm tra lại thông tin liên hệ',
          showConfirmButton: false,
          timer: 2600,
          background: '#0f172a',
          color: '#f8fafc',
        });
      }
      return;
    }

    const button = form.querySelector('.contact-submit');
    if (button) {
      button.disabled = true;
      button.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Đang gửi...';
    }
  });

  contactPage.querySelector('[data-contact-chat]')?.addEventListener('click', () => {
    if (window.Swal) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'info',
        title: 'Tính năng chat CSKH sẽ được kết nối trong hệ thống admin',
        showConfirmButton: false,
        timer: 3000,
        background: '#0f172a',
        color: '#f8fafc',
      });
    }
  });

  contactPage.querySelectorAll('[data-contact-faq] .contact-faq-item button').forEach((button) => {
    button.addEventListener('click', () => {
      const item = button.closest('.contact-faq-item');
      item?.classList.toggle('is-open');
    });
  });
}
