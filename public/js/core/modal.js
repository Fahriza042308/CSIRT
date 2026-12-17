// Pengelolaan modal pelaporan insiden darurat (focus trap, Escape, validasi, & submit ke Laravel).
import { setButtonLoading, validateForm } from './ui.js';

export function initIncidentModal() {
  const modal = document.getElementById('incidentModal');
  const closeBtn = document.getElementById('closeModalBtn');
  const form = document.getElementById('incidentForm');
  if (!modal) return;

  let lastTrigger = null;
  let releaseTrap = null;

  function trapFocus() {
    const focusable = Array.from(
      modal.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled])')
    );
    if (!focusable.length) return () => {};

    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    function onKeydown(e) {
      if (e.key === 'Escape') {
        e.preventDefault();
        closeModal();
        return;
      }
      if (e.key !== 'Tab') return;

      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }

    modal.addEventListener('keydown', onKeydown);
    const firstField = form ? form.querySelector('input, select, textarea') : first;
    if (firstField) firstField.focus();

    return () => modal.removeEventListener('keydown', onKeydown);
  }

  function openModal(trigger) {
    lastTrigger = trigger || document.activeElement;
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
    if (releaseTrap) releaseTrap();
    releaseTrap = trapFocus();
  }

  function closeModal() {
    modal.classList.remove('show');
    document.body.style.overflow = '';
    if (releaseTrap) {
      releaseTrap();
      releaseTrap = null;
    }
    if (lastTrigger && typeof lastTrigger.focus === 'function') {
      lastTrigger.focus();
    }
    lastTrigger = null;
  }

  document.querySelectorAll('.open-incident-modal').forEach((btn) => {
    btn.addEventListener('click', () => openModal(btn));
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', closeModal);
  }

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  if (form) {
    form.setAttribute('novalidate', 'true');
    form.addEventListener('submit', (e) => {
      if (!validateForm(form)) {
        e.preventDefault();
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      setButtonLoading(submitBtn, true, 'Mengirim laporan...');
      // Form lanjut terkirim secara native (POST) ke route('incidents.store')
    });
  }
}
