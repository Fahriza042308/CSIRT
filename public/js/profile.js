import { initNavbar } from './core/navbar.js';
import { initIncidentModal } from './core/modal.js';
import { initCopyPgp, initImageFallbacks } from './core/ui.js';

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initIncidentModal();
  initCopyPgp();
  initImageFallbacks();
});
