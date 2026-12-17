import { initNavbar } from './core/navbar.js';
import { initIncidentModal } from './core/modal.js';
import { initCopyPgp } from './core/ui.js';

const IMG_W = 2576;
const IMG_H = 1405;
const MAX_ZOOM = 4;

// Koordinat titik sensor pada piksel gambar asli peta-surabaya.jpg.
// offmap menandai titik di luar batas peta yang diletakkan di tepi sebagai penunjuk arah.
const NODES = [
  { x: 1185, y: 800, type: '' },
  { x: 1640, y: 775, type: '' },
  { x: 1420, y: 560, type: 'amber' },
  { x: 1500, y: 690, type: 'red' },
  { x: 1290, y: 470, type: '' },
  { x: 1420, y: 250, type: '' },
  { x: 1800, y: 430, type: '' },
  { x: 2400, y: 930, type: '', offmap: true },
  { x: 150, y: 640, type: '', offmap: true }
];

class SensorMapController {
  constructor() {
    this.holder = document.getElementById('mapStage');
    this.img = document.getElementById('mapImage');
    this.layer = document.getElementById('markerLayer');
    this.list = document.getElementById('sensorList');
    this.ttName = document.getElementById('ttName');
    this.ttCoord = document.getElementById('ttCoord');
    this.zoomInBtn = document.getElementById('zoomInBtn');
    this.zoomOutBtn = document.getElementById('zoomOutBtn');
    this.resetViewBtn = document.getElementById('resetViewBtn');
    this.statusOverlay = document.getElementById('mapStatusOverlay');
    this.statusText = document.getElementById('mapStatusText');
    this.retryBtn = document.getElementById('mapRetryBtn');

    if (!this.holder || !this.img || !this.layer || !this.list) return;

    this.items = Array.from(this.list.querySelectorAll('.sensor-item'));
    this.markers = [];
    this.vw = 0;
    this.vh = 0;
    this.minScale = 1;
    this.scale = 1;
    this.tx = 0;
    this.ty = 0;
    this.selected = 0;
    this.drag = null;
    this.pointers = new Map();
    this.pinchDist = null;
    this.panFrame = null;

    this.buildMarkers();
    this.bindEvents();
    this.initMediaState();
  }

  buildMarkers() {
    this.items.forEach((item, index) => {
      const node = NODES[index];
      if (!node) return;
      const nameEl = item.querySelector('.sensor-name');
      const name = nameEl ? nameEl.textContent.trim() : `Sensor ${index + 1}`;

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = ['node-marker', node.type, node.offmap ? 'offmap' : ''].filter(Boolean).join(' ');
      btn.setAttribute('aria-label', `Sensor ${name}`);

      const core = document.createElement('span');
      core.className = 'core';
      core.setAttribute('aria-hidden', 'true');

      const label = document.createElement('span');
      label.className = 'label';
      label.textContent = name;

      btn.append(core, label);
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        this.select(index, true);
      });

      this.layer.appendChild(btn);
      this.markers[index] = btn;
    });
  }

  clamp(val, min, max) {
    return Math.min(max, Math.max(min, val));
  }

  constrain() {
    const w = IMG_W * this.scale;
    const h = IMG_H * this.scale;
    this.tx = w > this.vw ? this.clamp(this.tx, this.vw - w, 0) : (this.vw - w) / 2;
    this.ty = h > this.vh ? this.clamp(this.ty, this.vh - h, 0) : (this.vh - h) / 2;
  }

  updateZoomControls() {
    const maxScale = this.minScale * MAX_ZOOM;
    if (this.zoomInBtn) {
      this.zoomInBtn.disabled = this.scale >= maxScale - 0.001;
    }
    if (this.zoomOutBtn) {
      this.zoomOutBtn.disabled = this.scale <= this.minScale + 0.001;
    }
  }

  render() {
    this.constrain();
    this.img.style.transform = `translate(${this.tx}px, ${this.ty}px) scale(${this.scale})`;
    this.markers.forEach((marker, idx) => {
      if (!marker) return;
      const x = this.tx + NODES[idx].x * this.scale;
      const y = this.ty + NODES[idx].y * this.scale;
      marker.style.transform = `translate(${x}px, ${y}px)`;
    });
    this.updateZoomControls();
  }

  measure() {
    this.vw = this.holder.clientWidth;
    this.vh = this.holder.clientHeight;
    this.minScale = Math.min(this.vw / IMG_W, this.vh / IMG_H);
  }

  resetView() {
    this.measure();
    this.scale = Math.max(this.vw / IMG_W, this.vh / IMG_H);
    this.tx = this.vw / 2 - 1300 * this.scale;
    this.ty = this.vh / 2 - 700 * this.scale;
    this.render();
  }

  zoomAt(factor, cx, cy) {
    const nextScale = this.clamp(this.scale * factor, this.minScale, this.minScale * MAX_ZOOM);
    const ratio = nextScale / this.scale;
    this.tx = cx - (cx - this.tx) * ratio;
    this.ty = cy - (cy - this.ty) * ratio;
    this.scale = nextScale;
    this.render();
  }

  panTo(index) {
    const node = NODES[index];
    if (!node) return;

    if (this.panFrame) {
      window.cancelAnimationFrame(this.panFrame);
    }

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targetX = this.vw / 2 - node.x * this.scale;
    const targetY = this.vh / 2 - node.y * this.scale;
    const w = IMG_W * this.scale;
    const h = IMG_H * this.scale;
    const wantX = w > this.vw ? this.clamp(targetX, this.vw - w, 0) : (this.vw - w) / 2;
    const wantY = h > this.vh ? this.clamp(targetY, this.vh - h, 0) : (this.vh - h) / 2;

    if (prefersReduced) {
      this.tx = wantX;
      this.ty = wantY;
      this.render();
      return;
    }

    const startX = this.tx;
    const startY = this.ty;
    let startTime = null;

    const step = (time) => {
      if (!startTime) startTime = time;
      const progress = Math.min(1, (time - startTime) / 360);
      const ease = 1 - Math.pow(1 - progress, 3);
      this.tx = startX + (wantX - startX) * ease;
      this.ty = startY + (wantY - startY) * ease;
      this.render();
      if (progress < 1) {
        this.panFrame = window.requestAnimationFrame(step);
      }
    };

    this.panFrame = window.requestAnimationFrame(step);
  }

  select(index, scrollList = false, noPan = false) {
    this.selected = index;
    this.items.forEach((item, idx) => {
      const active = idx === index;
      item.classList.toggle('active', active);
      if (active) {
        item.setAttribute('aria-current', 'true');
      } else {
        item.removeAttribute('aria-current');
      }
    });

    this.markers.forEach((marker, idx) => {
      if (marker) marker.classList.toggle('active', idx === index);
    });

    const activeItem = this.items[index];
    if (activeItem && this.ttName && this.ttCoord) {
      const nameEl = activeItem.querySelector('.sensor-name');
      const name = nameEl ? nameEl.textContent.trim() : '';
      this.ttName.textContent = name + (NODES[index].offmap ? ' (di luar cakupan peta)' : '');
      this.ttCoord.textContent = activeItem.getAttribute('data-coord') || '';
    }

    if (scrollList && activeItem) {
      activeItem.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    }
    if (!noPan) {
      this.panTo(index);
    }
  }

  bindEvents() {
    this.items.forEach((item, index) => {
      item.addEventListener('click', () => this.select(index, false));
    });

    if (this.zoomInBtn) {
      this.zoomInBtn.addEventListener('click', () => this.zoomAt(1.3, this.vw / 2, this.vh / 2));
    }
    if (this.zoomOutBtn) {
      this.zoomOutBtn.addEventListener('click', () => this.zoomAt(1 / 1.3, this.vw / 2, this.vh / 2));
    }
    if (this.resetViewBtn) {
      this.resetViewBtn.addEventListener('click', () => this.resetView());
    }

    this.holder.addEventListener(
      'wheel',
      (e) => {
        e.preventDefault();
        const rect = this.holder.getBoundingClientRect();
        this.zoomAt(e.deltaY < 0 ? 1.12 : 1 / 1.12, e.clientX - rect.left, e.clientY - rect.top);
      },
      { passive: false }
    );

    this.holder.addEventListener('pointerdown', (e) => {
      if (e.target.closest('.node-marker')) return;
      this.holder.setPointerCapture(e.pointerId);
      this.pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });

      if (this.pointers.size === 2) {
        const [a, b] = Array.from(this.pointers.values());
        this.pinchDist = Math.hypot(a.x - b.x, a.y - b.y);
        this.drag = null;
      } else {
        this.drag = { x: e.clientX, y: e.clientY, tx: this.tx, ty: this.ty };
        this.holder.classList.add('dragging');
      }
    });

    this.holder.addEventListener('pointermove', (e) => {
      if (!this.pointers.has(e.pointerId)) return;
      this.pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });

      if (this.pointers.size === 2 && this.pinchDist) {
        const [a, b] = Array.from(this.pointers.values());
        const dist = Math.hypot(a.x - b.x, a.y - b.y);
        const rect = this.holder.getBoundingClientRect();
        this.zoomAt(dist / this.pinchDist, (a.x + b.x) / 2 - rect.left, (a.y + b.y) / 2 - rect.top);
        this.pinchDist = dist;
      } else if (this.drag) {
        this.tx = this.drag.tx + (e.clientX - this.drag.x);
        this.ty = this.drag.ty + (e.clientY - this.drag.y);
        this.render();
      }
    });

    const endPointer = (e) => {
      this.pointers.delete(e.pointerId);
      if (this.pointers.size < 2) this.pinchDist = null;
      if (this.pointers.size === 0) {
        this.drag = null;
        this.holder.classList.remove('dragging');
      }
    };

    this.holder.addEventListener('pointerup', endPointer);
    this.holder.addEventListener('pointercancel', endPointer);

    // Dukungan keyboard pan saat fokus berada pada stage peta
    this.holder.addEventListener('keydown', (e) => {
      const step = 48;
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        this.tx += step;
        this.render();
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        this.tx -= step;
        this.render();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        this.ty += step;
        this.render();
      } else if (e.key === 'ArrowDown') {
        e.preventDefault();
        this.ty -= step;
        this.render();
      } else if (e.key === '+' || e.key === '=') {
        e.preventDefault();
        this.zoomAt(1.2, this.vw / 2, this.vh / 2);
      } else if (e.key === '-') {
        e.preventDefault();
        this.zoomAt(1 / 1.2, this.vw / 2, this.vh / 2);
      }
    });

    window.addEventListener('resize', () => {
      this.measure();
      this.render();
    });
  }

  initMediaState() {
    const showLoaded = () => {
      if (this.statusOverlay) this.statusOverlay.hidden = true;
      this.resetView();
      this.select(0, false, true);
    };

    const showError = () => {
      if (this.statusOverlay && this.statusText) {
        this.statusText.textContent = 'Peta wilayah gagal dimuat. Periksa koneksi lalu coba muat ulang.';
        this.statusOverlay.hidden = false;
        if (this.retryBtn) this.retryBtn.hidden = false;
      }
    };

    if (this.retryBtn) {
      this.retryBtn.addEventListener('click', () => {
        if (this.statusText) this.statusText.textContent = 'Memuat ulang peta...';
        this.retryBtn.hidden = true;
        const baseSrc = this.img.getAttribute('src').split('?')[0];
        this.img.src = `${baseSrc}?t=${Date.now()}`;
      });
    }

    if (this.img.complete) {
      if (this.img.naturalWidth > 0) {
        showLoaded();
      } else {
        showError();
      }
    } else {
      if (this.statusOverlay && this.statusText) {
        this.statusText.textContent = 'Memuat peta sensor...';
        this.statusOverlay.hidden = false;
        if (this.retryBtn) this.retryBtn.hidden = true;
      }
      this.img.addEventListener('load', showLoaded);
      this.img.addEventListener('error', showError);
      this.resetView();
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initIncidentModal();
  initCopyPgp();
  new SensorMapController();
});
