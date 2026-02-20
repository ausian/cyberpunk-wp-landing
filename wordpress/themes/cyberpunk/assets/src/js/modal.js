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

      const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (button instanceof HTMLElement) {
          button.focus();
        }
      };

      modal.querySelectorAll('[data-modal-close]').forEach((el) => {
        el.addEventListener('click', closeModal, { once: true });
      });

      const onEsc = (keyboardEvent) => {
        if (keyboardEvent.key === 'Escape') {
          closeModal();
          document.removeEventListener('keydown', onEsc);
        }
      };

      document.addEventListener('keydown', onEsc);
    });
  });
};

document.addEventListener('DOMContentLoaded', initModal);
