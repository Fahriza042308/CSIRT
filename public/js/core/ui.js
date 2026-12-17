// Utilitas UI bersama: toast, status loading tombol, salin PGP, validasi form, dan ringkasan SOP.
export const SOP_SUMMARIES = {
  'sop-triase-insiden.pdf': {
    title: 'SOP-01: Triase & Eskalasi Insiden Siber',
    summary: 'Panduan klasifikasi insiden P1-P4, penetapan label TLP, dan jalur eskalasi awal ke hotline 150-CSIRT atau (031) 5357900.'
  },
  'sop-mitigasi-malware-ransomware.pdf': {
    title: 'SOP-02: Penanganan Malware & Ransomware',
    summary: 'Isolasi segmen jaringan tanpa mematikan daya (menjaga RAM), pencatatan hash artefak, dan pemulihan dari cadangan terisolasi.'
  },
  'sop-respons-ddos-webshell.pdf': {
    title: 'SOP-03: Mitigasi DDoS, Web Shell & Intrusi Web',
    summary: 'Aktifkan rate limiting/WAF, blokir IP sumber anomali, audit direktori upload/, dan nonaktifkan eksekusi skrip di folder publik.'
  },
  'sop-pelindungan-data-forensik.pdf': {
    title: 'SOP-04: Preservasi Log & Pelaporan Kebocoran Data',
    summary: 'Pengamanan log akses, tangkapan paket .pcap, rantai bukti (chain of custody), dan pelaporan sesuai ketentuan UU PDP.'
  },
  'sop-alur-pelaporan-insiden.pdf': {
    title: 'SOP-LAP-01: Alur Pelaporan Insiden Siber',
    summary: 'Tahapan pelaporan mulai dari identifikasi dampak awal, kontak PIC 24/7, hingga pengiriman laporan ke csirt@rad.net.id.'
  },
  'sop-klasifikasi-tlp-eskalasi.pdf': {
    title: 'SOP-LAP-02: Klasifikasi TLP & Eskalasi',
    summary: 'Aturan Traffic Light Protocol (TLP:RED, TLP:AMBER, TLP:GREEN) untuk membatasi distribusi informasi insiden.'
  },
  'sop-format-bukti-kronologi.pdf': {
    title: 'SOP-LAP-03: Format Kronologi & Bukti Log',
    summary: 'Standar pencatatan stempel waktu WIB/UTC, IP/domain terdampak, IOC, dan larangan menyertakan kata sandi mentah.'
  },
  'sop-koordinasi-pemulihan-pasca-insiden.pdf': {
    title: 'SOP-LAP-04: Koordinasi & Penutupan Tiket',
    summary: 'Verifikasi perbaikan celah, pemantauan lanjutan pasca-pemulihan, dan dokumentasi evaluasi pasca-insiden.'
  }
};

let toastTimer = null;

export function showToast(message, variant = 'success') {
  const toast = document.getElementById('toastNotif');
  const toastMessage = document.getElementById('toastMessage');
  if (!toast || !toastMessage) return;

  const icon = toast.querySelector('.toast-icon');
  toast.classList.toggle('toast-error', variant === 'error');
  if (icon) {
    if (variant === 'error') {
      icon.className = 'fa-solid fa-circle-exclamation toast-icon';
    } else if (variant === 'info') {
      icon.className = 'fa-solid fa-circle-info toast-icon';
    } else {
      icon.className = 'fa-solid fa-circle-check toast-icon';
    }
  }

  // Kosongkan dulu agar screen reader mengumumkan pesan ulang yang identik
  toastMessage.textContent = '';
  toast.classList.add('show');
  window.requestAnimationFrame(() => {
    toastMessage.textContent = message;
  });

  window.clearTimeout(toastTimer);
  toastTimer = window.setTimeout(() => {
    toast.classList.remove('show');
  }, 4800);
}

export function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
  if (!button) return;
  if (isLoading) {
    if (!button.dataset.originalText) {
      button.dataset.originalText = button.textContent.trim();
    }
    button.disabled = true;
    button.setAttribute('aria-busy', 'true');
    button.classList.add('is-loading');
    button.textContent = '';
    const spinner = document.createElement('i');
    spinner.className = 'fa-solid fa-spinner fa-spin';
    spinner.setAttribute('aria-hidden', 'true');
    button.append(spinner, document.createTextNode(` ${loadingText}`));
  } else {
    button.disabled = false;
    button.removeAttribute('aria-busy');
    button.classList.remove('is-loading');
    if (button.dataset.originalText) {
      button.textContent = button.dataset.originalText;
    }
  }
}

export async function copyToClipboard(text) {
  if (navigator.clipboard && window.isSecureContext) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch {
      // Lanjut ke fallback textarea di bawah
    }
  }

  const area = document.createElement('textarea');
  area.value = text;
  area.setAttribute('readonly', '');
  area.style.position = 'fixed';
  area.style.opacity = '0';
  document.body.appendChild(area);
  area.select();
  let ok = false;
  try {
    ok = document.execCommand('copy');
  } catch {
    ok = false;
  }
  area.remove();
  return ok;
}

export function initCopyPgp() {
  const copyBtn = document.getElementById('copyPgp');
  if (!copyBtn) return;

  copyBtn.addEventListener('click', async () => {
    const keyId = '0x9B4F81C2';
    const copied = await copyToClipboard(keyId);
    if (copied) {
      showToast(`Key ID PGP ${keyId} berhasil disalin ke clipboard.`);
    } else {
      showToast(`Salin manual Key ID PGP: ${keyId}`, 'info');
    }
  });
}

export function downloadTextFile(filename, content) {
  const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  link.remove();
  URL.revokeObjectURL(url);
}

function clearFieldError(field) {
  field.removeAttribute('aria-invalid');
  const errorId = field.getAttribute('data-error-id');
  if (!errorId) return;
  const errEl = document.getElementById(errorId);
  if (errEl) errEl.remove();
  field.removeAttribute('aria-describedby');
}

export function validateForm(form) {
  if (!form) return true;
  form.setAttribute('novalidate', 'true');

  const oldSummary = form.querySelector('.form-error-summary');
  if (oldSummary) oldSummary.remove();

  const fields = Array.from(form.querySelectorAll('input, select, textarea'));
  let firstInvalid = null;
  let errorCount = 0;

  fields.forEach((field) => {
    clearFieldError(field);
    if (!field.hasAttribute('required') && field.type !== 'email') return;

    const value = field.value.trim();
    let msg = '';

    if (field.hasAttribute('required') && !value) {
      msg = 'Kolom ini wajib diisi.';
    } else if (field.type === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
      msg = 'Masukkan alamat email yang valid (contoh: nama@instansi.go.id).';
    }

    if (msg) {
      errorCount++;
      if (!firstInvalid) firstInvalid = field;
      const errId = `${field.id || 'field'}-error-${errorCount}`;
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('data-error-id', errId);
      field.setAttribute('aria-describedby', errId);

      const errEl = document.createElement('p');
      errEl.id = errId;
      errEl.className = 'field-error';
      errEl.setAttribute('role', 'alert');
      errEl.textContent = msg;
      field.insertAdjacentElement('afterend', errEl);

      field.addEventListener('input', () => clearFieldError(field), { once: true });
    }
  });

  if (errorCount > 0) {
    const summary = document.createElement('div');
    summary.className = 'form-error-summary';
    summary.setAttribute('role', 'alert');
    summary.textContent = `Terdapat ${errorCount} kolom yang perlu dilengkapi sebelum mengirim.`;
    form.prepend(summary);
    if (firstInvalid) firstInvalid.focus();
    return false;
  }

  return true;
}

export function initImageFallbacks() {
  document.querySelectorAll('img[data-fallback]').forEach((img) => {
    const showFallback = () => {
      img.style.display = 'none';
      const next = img.nextElementSibling;
      if (next && next.hasAttribute('data-fallback-box')) {
        next.hidden = false;
      }
    };

    img.addEventListener('error', showFallback);
    if (img.complete && img.naturalWidth === 0) {
      showFallback();
    }
  });
}
