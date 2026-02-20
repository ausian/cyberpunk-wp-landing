import '../scss/components/_modal.scss';

const initModal = () => {
  const openButtons = document.querySelectorAll('[data-modal-open]');

  openButtons.forEach((button) => {
    button.addEventListener('click', (event) => {
      const modalId = button.getAttribute('data-modal-open');
      if (!modalId) {
        return;
      }

      const modal = document.getElementById(modalId);
      if (!modal) {
        return;
      }

      event.preventDefault();
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';

      const closeButton = modal.querySelector('[data-modal-close]');
      if (closeButton instanceof HTMLElement) {
        closeButton.focus();
      }

      const closeModal = (returnFocus = true) => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (returnFocus && button instanceof HTMLElement) {
          button.focus();
        }

        cleanup();
      };

      const onEsc = (keyboardEvent) => {
        if (keyboardEvent.key === 'Escape') {
          closeModal(true);
        }
      };

      const onCloseClick = () => closeModal(true);
      const onHashClick = () => closeModal(false);

      const closeTargets = modal.querySelectorAll('[data-modal-close]');
      const hashLinks = modal.querySelectorAll('a[href^="#"]');

      const cleanup = () => {
        document.removeEventListener('keydown', onEsc);
        closeTargets.forEach((el) => el.removeEventListener('click', onCloseClick));
        hashLinks.forEach((el) => el.removeEventListener('click', onHashClick));
      };

      document.addEventListener('keydown', onEsc);
      closeTargets.forEach((el) => el.addEventListener('click', onCloseClick));
      hashLinks.forEach((el) => el.addEventListener('click', onHashClick));
    });
  });
};

document.addEventListener('DOMContentLoaded', () => {
  initModal();
});
