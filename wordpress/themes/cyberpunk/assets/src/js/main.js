import '../scss/style.scss';

const initPromoFileInput = () => {
  const fileInputs = document.querySelectorAll('.s-promo-form__file-input');

  fileInputs.forEach((input) => {
    const fileLabel = input.closest('.s-promo-form__file')?.querySelector('[data-file-name]');
    if (!fileLabel) {
      return;
    }

    input.addEventListener('change', () => {
      const fileName = input.files && input.files[0] ? input.files[0].name : '';
      fileLabel.textContent = fileName || 'Файл не выбран';
    });
  });
};

document.addEventListener('DOMContentLoaded', () => {
  initPromoFileInput();
});
