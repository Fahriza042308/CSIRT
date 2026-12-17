import { initNavbar } from './core/navbar.js';
import { initIncidentModal } from './core/modal.js';
import {
  downloadTextFile,
  initCopyPgp,
  initImageFallbacks,
  setButtonLoading,
  showToast
} from './core/ui.js';

function initHeroVideo() {
  const frame = document.getElementById('videoFrame');
  const video = document.getElementById('profileVideo');
  const btn = document.getElementById('videoPlayBtn');
  const statusEl = document.getElementById('videoStatus');
  if (!frame || !video || !btn) return;

  function setStatus(text) {
    if (!statusEl) return;
    statusEl.textContent = text;
    statusEl.hidden = !text;
  }

  btn.addEventListener('click', () => {
    setStatus('Memuat video profil...');
    video.controls = true;
    frame.classList.add('playing');

    const playback = video.play();
    if (playback && typeof playback.then === 'function') {
      playback
        .then(() => setStatus(''))
        .catch(() => {
          video.controls = false;
          frame.classList.remove('playing');
          setStatus('Video gagal diputar. Pastikan berkas media tersedia.');
          showToast('Video gagal diputar pada browser ini.', 'error');
        });
    }
  });

  video.addEventListener('playing', () => setStatus(''));

  video.addEventListener('error', () => {
    video.controls = false;
    frame.classList.remove('playing');
    setStatus('Berkas video tidak dapat dimuat.');
  });

  video.addEventListener('ended', () => {
    video.controls = false;
    frame.classList.remove('playing');
    video.currentTime = 0;
    video.load();
  });
}

function initSopDownload() {
  const btn = document.getElementById('downloadSopBtn');
  if (!btn) return;

  btn.addEventListener('click', () => {
    setButtonLoading(btn, true, 'Menyiapkan SOP...');

    const sopContent = [
      'SOP-CSIRT-01: Ringkasan pertolongan pertama insiden siber RADNET-CSIRT',
      '',
      '01. Isolasi sistem dan jaringan. Cabut kabel LAN atau matikan Wi-Fi. Jangan matikan daya agar memori RAM tetap utuh.',
      '02. Kumpulkan bukti forensik: log server, rekaman .pcap, tangkapan layar, dan hash berkas anomali.',
      '03. Tentukan label TLP (RED/AMBER/GREEN). Enkripsi lampiran sensitif dengan PGP Key ID 0x9B4F81C2.',
      '04. Kirim laporan ke csirt@rad.net.id atau hubungi hotline 150-CSIRT / (031) 5357900.'
    ].join('\n');

    window.setTimeout(() => {
      downloadTextFile('SOP-CSIRT-01-ringkasan.txt', sopContent);
      setButtonLoading(btn, false);
      showToast('Ringkasan SOP-CSIRT-01 berhasil diunduh.');
    }, 220);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initIncidentModal();
  initCopyPgp();
  initImageFallbacks();
  initHeroVideo();
  initSopDownload();
});
