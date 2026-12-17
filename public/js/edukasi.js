import { initNavbar } from './core/navbar.js';
import { initIncidentModal } from './core/modal.js';
import {
  SOP_SUMMARIES,
  downloadTextFile,
  initCopyPgp,
  initImageFallbacks,
  setButtonLoading,
  showToast,
  validateForm
} from './core/ui.js';

function initBulletinFilter() {
  const chips = Array.from(document.querySelectorAll('#eduChips .edu-chip'));
  const cards = Array.from(document.querySelectorAll('.edu-card'));
  const search = document.getElementById('eduSearch');
  const count = document.getElementById('eduCount');
  const empty = document.getElementById('eduEmpty');
  const resetBtn = document.getElementById('eduResetBtn');

  if (!cards.length) return;

  let filter = 'all';

  function apply() {
    const query = search ? search.value.trim().toLowerCase() : '';
    let shown = 0;

    cards.forEach((card) => {
      const okCat = filter === 'all' || card.dataset.cat === filter;
      const haystack = (card.dataset.search || '').toLowerCase();
      const okQuery = !query || haystack.includes(query);
      const show = okCat && okQuery;
      card.hidden = !show;
      if (show) shown++;
    });

    if (count) {
      count.textContent = `Menampilkan ${shown} dari ${cards.length} artikel`;
    }
    if (empty) {
      empty.hidden = shown !== 0;
    }
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      filter = chip.dataset.filter || 'all';
      chips.forEach((other) => {
        const active = other === chip;
        other.classList.toggle('active', active);
        other.setAttribute('aria-pressed', String(active));
      });
      apply();
    });
  });

  if (search) {
    search.addEventListener('input', apply);
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      filter = 'all';
      if (search) search.value = '';
      chips.forEach((chip) => {
        const isAll = chip.dataset.filter === 'all';
        chip.classList.toggle('active', isAll);
        chip.setAttribute('aria-pressed', String(isAll));
      });
      apply();
      if (search) search.focus();
    });
  }

  apply();
}

function initSingleAccordion(containerId) {
  const items = document.querySelectorAll(`#${containerId} details`);
  items.forEach((detail) => {
    detail.addEventListener('toggle', () => {
      if (detail.open) {
        items.forEach((other) => {
          if (other !== detail) other.open = false;
        });
      }
    });
  });
}

function initSopSelector() {
  const sopForm = document.getElementById('sopPdfForm');
  const selectAllBtn = document.getElementById('sopSelectAllBtn');
  const countLabel = document.getElementById('sopSelectedCount');
  if (!sopForm) return;

  const getCheckboxes = () => Array.from(sopForm.querySelectorAll('input[name="sopDoc"]'));

  function updateCount() {
    const all = getCheckboxes();
    const selected = all.filter((cb) => cb.checked);
    if (countLabel) {
      countLabel.textContent = `${selected.length} dokumen SOP dipilih`;
    }
    if (selectAllBtn) {
      selectAllBtn.textContent = selected.length === all.length ? 'Batal Pilih Semua' : 'Pilih Semua SOP';
    }
  }

  sopForm.addEventListener('change', updateCount);

  if (selectAllBtn) {
    selectAllBtn.addEventListener('click', () => {
      const all = getCheckboxes();
      const allChecked = all.every((cb) => cb.checked);
      all.forEach((cb) => {
        cb.checked = !allChecked;
      });
      updateCount();
    });
  }

  sopForm.setAttribute('novalidate', 'true');
  sopForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const selected = getCheckboxes().filter((cb) => cb.checked);
    if (selected.length === 0) {
      showToast('Pilih minimal satu dokumen SOP terlebih dahulu.', 'error');
      return;
    }
    if (!validateForm(sopForm)) return;

    const submitBtn = sopForm.querySelector('button[type="submit"]');
    const pic = document.getElementById('sopNama')?.value.trim() || '-';
    const email = document.getElementById('sopEmail')?.value.trim() || '-';

    setButtonLoading(submitBtn, true, 'Menyiapkan paket...');

    const lines = [
      'RINGKASAN PAKET SOP RADNET-CSIRT',
      `Pemohon: ${pic} (${email})`,
      'Catatan: Berkas PDF lengkap segera hadir; dokumen ini berisi ringkasan teknis SOP terpilih.',
      ''
    ];

    selected.forEach((cb) => {
      const key = cb.dataset.file || cb.value;
      const entry = SOP_SUMMARIES[key];
      if (entry) {
        lines.push(`- ${entry.title}`);
        lines.push(`  ${entry.summary}`);
        lines.push('');
      }
    });

    window.setTimeout(() => {
      downloadTextFile('SOP-RADNET-CSIRT-ringkasan.txt', lines.join('\n'));
      setButtonLoading(submitBtn, false);
      showToast(`Ringkasan ${selected.length} dokumen SOP berhasil diunduh (.txt).`);
    }, 260);
  });

  updateCount();
}

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initIncidentModal();
  initCopyPgp();
  initImageFallbacks();
  initBulletinFilter();
  initSingleAccordion('faqAccordion');
  initSingleAccordion('eduFaq');
  initSopSelector();
});
