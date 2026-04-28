function formClientValidation() {
  document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const required = form.querySelectorAll('[data-required]');
      for (const el of required) {
        const v = (el.value || '').trim();
        if (!v) {
          e.preventDefault();
          el.focus();
          alert('Please fill all required fields.');
          return;
        }
      }
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  formClientValidation();
});

