import { initNavbar } from './core/navbar.js';
import { initIncidentModal } from './core/modal.js';
import {
  initCopyPgp,
  setButtonLoading,
  validateForm
} from './core/ui.js';

function initForumReport() {
  const forumForm = document.getElementById('reportForumForm');
  const forumList = document.getElementById('forumThreadList');
  const forumEmpty = document.getElementById('forumEmpty');
  if (!forumForm || !forumList) return;

  function syncEmptyState() {
    if (!forumEmpty) return;
    const count = forumList.querySelectorAll('.forum-item').length;
    forumEmpty.hidden = count > 0;
  }

  forumForm.setAttribute('novalidate', 'true');
  forumForm.addEventListener('submit', (e) => {
    if (!validateForm(forumForm)) {
      e.preventDefault();
      return;
    }

    const submitBtn = forumForm.querySelector('button[type="submit"]');
    setButtonLoading(submitBtn, true, 'Mengirim ke forum...');
    // Lanjut terkirim secara native (POST) ke route('forum.store')
  });

  syncEmptyState();
}

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initIncidentModal();
  initCopyPgp();
  initForumReport();
});
