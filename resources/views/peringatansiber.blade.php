<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peringatan Siber - RADNET-CSIRT Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

  @include('partials.header')

  <main id="main-content" tabindex="-1">
    <section class="page-header">
      <div class="container page-header-grid">
        <div>
          <h1>Pusat Informasi &amp; Peringatan Siber</h1>
          <p>Ringkasan tren serangan siber terkini, pemberitahuan ancaman seperti PHP2Shell, serta langkah mitigasi teknis yang ringkas dan aplikatif.</p>
        </div>
        <div class="page-header-note">
          <strong>Eskalasi Temuan Kerentanan</strong>
          <p>Temukan indikasi eksploitasi aktif? Laporkan segera lewat <a href="mailto:csirt@rad.net.id" class="mono">csirt@rad.net.id</a> atau isi formulir darurat.</p>
          <button type="button" class="btn-lapor open-incident-modal" aria-label="Buka formulir lapor insiden">Lapor Insiden</button>
        </div>
      </div>
    </section>

    <section id="berita-serangan-siber" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">26 Nov 2026</span>
          <h2>Kabar &amp; Tren Serangan Siber</h2>
          <p>Ringkasan ancaman aktif yang perlu diwaspadai tim teknis dan administrator sistem.</p>
        </div>

        <div class="grid-3">
          <article class="editorial-card">
            <div class="editorial-thumb">
              <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=640&q=75" alt="Ilustrasi serangan web shell pada skrip PHP" width="640" height="360" loading="lazy" data-fallback>
              <div data-fallback-box hidden class="media-fallback mono">WEB SHELL</div>
            </div>
            <div class="editorial-body">
              <div class="editorial-meta mono">
                <span class="editorial-tag alert">WEB SHELL &bull; PHP2SHELL</span>
              </div>
              <h3>Penyisipan Web Shell Lewat Celah Upload PHP Masih Menjadi Target</h3>
              <p>Penyerang mengincar form unggahan dan eksekusi skrip untuk menanamkan backdoor di folder aplikasi web.</p>
              <div class="editorial-foot">
                <span>Prioritas Kritis</span>
                <a href="#buletin-php2shell" class="text-link">Lihat mitigasi</a>
              </div>
            </div>
          </article>

          <article class="editorial-card">
            <div class="editorial-thumb">
              <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=640&q=75" alt="Ilustrasi lonjakan trafik jaringan DDoS dan brute force" width="640" height="360" loading="lazy" data-fallback>
              <div data-fallback-box hidden class="media-fallback mono">DDoS</div>
            </div>
            <div class="editorial-body">
              <div class="editorial-meta mono">
                <span class="editorial-tag">DDoS &amp; BRUTE FORCE</span>
              </div>
              <h3>Lonjakan Request Anomali &amp; Tebak Sandi Menguji Ketersediaan Layanan</h3>
              <p>Trafik berlebih dan percobaan login berulang terpantau menekan performa server serta panel autentikasi.</p>
              <div class="editorial-foot">
                <span>Prioritas Tinggi</span>
                <a href="#buletin-ddos" class="text-link">Lihat mitigasi</a>
              </div>
            </div>
          </article>

          <article class="editorial-card">
            <div class="editorial-thumb">
              <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=640&q=75" alt="Ilustrasi perlindungan phishing kredensial dan domain" width="640" height="360" loading="lazy" data-fallback>
              <div data-fallback-box hidden class="media-fallback mono">PHISHING</div>
            </div>
            <div class="editorial-body">
              <div class="editorial-meta mono">
                <span class="editorial-tag">PHISHING &amp; DNS</span>
              </div>
              <h3>Halaman Tiruan &amp; Pesan Palsu Incar Kredensial Admin dan Domain</h3>
              <p>Modusnya meniru notifikasi sistem atau pembaruan akun untuk mencuri kredensial login maupun akses DNS.</p>
              <div class="editorial-foot">
                <span>Prioritas Sedang-Tinggi</span>
                <a href="#buletin-phishing" class="text-link">Lihat mitigasi</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="pemberitahuan-serangan" class="section section-surface">
      <div class="container">
        <div class="directory-panel">
          <div class="section-header">
            <span class="section-kicker mono">Pemberitahuan &amp; Mitigasi</span>
            <h2>Pemberitahuan Serangan Siber &amp; Mitigasinya</h2>
            <p>Saring berdasarkan tingkat keparahan atau cari topik kerentanan untuk melihat langkah penanggulangan teknis.</p>
          </div>

          <div class="toolbar-row">
            <div class="filter-group" id="alertChips" role="group" aria-label="Filter keparahan peringatan">
              <button type="button" class="filter-chip active" data-filter="all" aria-pressed="true">Semua</button>
              <button type="button" class="filter-chip" data-filter="kritis" aria-pressed="false">Kritis</button>
              <button type="button" class="filter-chip" data-filter="tinggi" aria-pressed="false">Tinggi</button>
              <button type="button" class="filter-chip" data-filter="sedang" aria-pressed="false">Sedang-Tinggi</button>
            </div>
            <label class="search-field" for="alertSearch">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              <span class="sr-only">Cari buletin peringatan siber</span>
              <input type="search" id="alertSearch" placeholder="Cari topik, misalnya PHP2Shell">
            </label>
          </div>
          <p class="results-count" id="alertCount" aria-live="polite"></p>

          <div class="advisory-stack">
            @forelse($alerts as $alert)
              <article id="buletin-{{ $alert->id }}" class="advisory-item-card" data-severity="{{ $alert->severity }}" data-search="{{ strtolower($alert->tag . ' ' . $alert->judul . ' ' . $alert->mitigasi) }}">
                <div class="advisory-thumb">
                  <img src="{{ $alert->gambar_url ?: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=640&q=75' }}" alt="{{ $alert->judul }}" width="640" height="400" loading="lazy" data-fallback>
                  <div data-fallback-box hidden class="media-fallback mono">{{ $alert->tag }}</div>
                </div>
                <div class="advisory-body">
                  <div class="advisory-top">
                    <span class="prio-badge {{ $alert->severity === 'kritis' ? 'p1' : ($alert->severity === 'tinggi' ? 'p2' : 'p3') }} mono">
                      {{ strtoupper($alert->severity) }} &bull; {{ $alert->tag }}
                    </span>
                    <button type="button" class="btn-lapor open-incident-modal">Lapor Insiden</button>
                  </div>
                  <h3>{{ $alert->judul }}</h3>
                  <p>{{ $alert->ringkasan }}</p>
                  <div class="mitigation-note">
                    <strong>Mitigasi:</strong> {{ $alert->mitigasi }}
                  </div>
                </div>
              </article>
            @empty
              <p>Belum ada buletin peringatan siber yang diterbitkan oleh tim SOC.</p>
            @endforelse
          </div>

          <div class="empty-state" id="alertEmpty" hidden>
            <p>Tidak ada pemberitahuan yang cocok dengan filter atau kata kunci pencarian Anda.</p>
            <button type="button" class="btn btn-outline" id="alertResetBtn">Tampilkan semua peringatan</button>
          </div>
        </div>
      </div>
    </section>
  </main>

  @include('partials.footer')

  @include('partials.incident-modal')

  <div class="toast" id="toastNotif" role="status" aria-live="polite" aria-atomic="true">
    <i class="fa-solid fa-circle-check toast-icon" aria-hidden="true"></i>
    <span id="toastMessage"></span>
  </div>

  <script type="module" src="{{ asset('js/peringatan.js') }}"></script>
</body>
</html>
