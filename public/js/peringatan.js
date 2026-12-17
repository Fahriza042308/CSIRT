import { initNavbar } from './core/navbar.js';
import { initIncidentModal } from './core/modal.js';
import { initCopyPgp, initImageFallbacks } from './core/ui.js';

function initAdvisoryDirectory() {
  const chips = Array.from(document.querySelectorAll('#alertChips .filter-chip'));
  const items = Array.from(document.querySelectorAll('.advisory-item-card'));
  const searchInput = document.getElementById('alertSearch');
  const countEl = document.getElementById('alertCount');
  const emptyEl = document.getElementById('alertEmpty');
  const resetBtn = document.getElementById('alertResetBtn');

  if (!items.length) return;

  let activeFilter = 'all';

  function applyFilter() {
    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
    let visible = 0;

    items.forEach((item) => {
      const severity = item.dataset.severity || '';
      const haystack = (item.dataset.search || item.textContent || '').toLowerCase();
      const matchCat = activeFilter === 'all' || severity === activeFilter;
      const matchQuery = !query || haystack.includes(query);
      const show = matchCat && matchQuery;
      item.hidden = !show;
      if (show) visible++;
    });

    if (countEl) {
      countEl.textContent = `Menampilkan ${visible} dari ${items.length} pemberitahuan mitigasi`;
    }
    if (emptyEl) {
      emptyEl.hidden = visible !== 0;
    }
  }

  function resetAll() {
    activeFilter = 'all';
    if (searchInput) searchInput.value = '';
    chips.forEach((chip) => {
      const isAll = chip.dataset.filter === 'all';
      chip.classList.toggle('active', isAll);
      chip.setAttribute('aria-pressed', String(isAll));
    });
    applyFilter();
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      activeFilter = chip.dataset.filter || 'all';
      chips.forEach((other) => {
        const active = other === chip;
        other.classList.toggle('active', active);
        other.setAttribute('aria-pressed', String(active));
      });
      applyFilter();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', applyFilter);
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      resetAll();
      if (searchInput) searchInput.focus();
    });
  }

  // Buka filter bila pengguna mengklik tautan berita yang menuju buletin tertentu
  document.querySelectorAll('a[href^="#buletin-"]').forEach((link) => {
    link.addEventListener('click', () => {
      const targetId = link.getAttribute('href').slice(1);
      const target = document.getElementById(targetId);
      if (target && target.hidden) {
        resetAll();
      }
    });
  });

  applyFilter();
}

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initIncidentModal();
  initCopyPgp();
  initImageFallbacks();
  initAdvisoryDirectory();
});
