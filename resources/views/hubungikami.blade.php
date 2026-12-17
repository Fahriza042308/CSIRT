<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami - RADNET-CSIRT Indonesia</title>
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
          <h1>Hubungi Kami</h1>
          <p>Akses tata cara pelaporan insiden siber, daftar ringkasan SOP pelaporan, serta forum diskusi dan eskalasi langsung ke tim RADNET-CSIRT.</p>
        </div>
        <div class="page-header-note">
          <strong>Saluran Siaga 24/7</strong>
          Telp: <a href="tel:15027478" class="mono">150-CSIRT</a> / <a href="tel:+62315357900" class="mono">(031) 5357900</a><br>
          Email: <a href="mailto:csirt@rad.net.id" class="mono">csirt@rad.net.id</a>
        </div>
      </div>
    </section>

    <section id="tata-cara-pelaporan" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Prosedur Resmi</span>
          <h2>Tata Cara Pelaporan Insiden Siber</h2>
          <p>Ikuti langkah terperinci berikut mulai dari penyiapan bukti, penyusunan isi laporan, hingga pengiriman laporan melalui email resmi.</p>
        </div>

        <div class="grid-3">
          <article class="procedure-step">
            <span class="section-kicker mono">LANGKAH 01</span>
            <h3>Identifikasi &amp; Amankan Bukti Awal</h3>
            <ul>
              <li>Catat waktu kejadian lengkap dengan zona waktu (WIB/UTC) dan gejala insiden.</li>
              <li>Identifikasi IP, subdomain, direktori, atau akun yang terdampak.</li>
              <li>Simpan log akses atau sistem, hash berkas, dan tangkapan layar tanpa merusak bukti.</li>
            </ul>
          </article>

          <article class="procedure-step">
            <span class="section-kicker mono">LANGKAH 02</span>
            <h3>Susun Isi Laporan &amp; Klasifikasi TLP</h3>
            <ul>
              <li>Cantumkan nama instansi/PIC, kontak 24/7, jenis insiden, dan kronologi singkat.</li>
              <li>Lampirkan indikator teknis (IP/URL/IOC) serta langkah mitigasi awal yang sudah dilakukan.</li>
              <li>Tetapkan klasifikasi TLP:RED, TLP:AMBER, atau TLP:GREEN sesuai sensitivitas data.</li>
            </ul>
          </article>

          <article class="procedure-step">
            <span class="section-kicker mono">LANGKAH 03</span>
            <h3>Kirim via Email Resmi &amp; Pantau Triase</h3>
            <ul>
              <li>Kirim laporan ke <a href="mailto:csirt@rad.net.id" class="mono">csirt@rad.net.id</a> dengan subjek jelas (misal: <span class="mono">[TLP:AMBER] Insiden Web Shell - Nama Instansi</span>).</li>
              <li>Untuk insiden darurat aktif, hubungi juga hotline <strong class="mono">150-CSIRT</strong> atau <strong class="mono">(031) 5357900</strong>.</li>
              <li>Ikuti koordinasi triase dan mitigasi bersama tim CSIRT hingga selesai.</li>
            </ul>
          </article>
        </div>

        <div class="procedure-checklist">
          <div class="procedure-checklist-head">
            <strong>Checklist Isi Laporan Sebelum Dikirim ke Email</strong>
            <span class="mono">Tujuan: csirt@rad.net.id</span>
          </div>
          <p>
            <strong>1. Identitas &amp; TLP:</strong> Nama instansi, PIC &amp; kontak aktif, serta label TLP.
            <strong>2. Aset &amp; Waktu:</strong> Domain/IP terdampak &amp; waktu kejadian.
            <strong>3. Kronologi &amp; Bukti:</strong> Urutan kejadian, potongan log/IOC (hindari kata sandi mentah), &amp; tindakan awal yang dijalankan.
          </p>
        </div>
      </div>
    </section>

    <section id="sop-pelaporan-pdf" class="section section-surface">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Dokumen SOP</span>
          <h2>SOP Pelaporan Insiden</h2>
          <p>Unduh dokumen SOP resmi terkait alur pelaporan, klasifikasi TLP, dan format bukti insiden.</p>
        </div>

        <div class="edu-sop-box">
          <div class="sop-grid">
            @forelse($sops as $sop)
              <div class="sop-card">
                <div>
                  <strong>{{ $sop->kode_sop }}: {{ $sop->judul }}</strong>
                  <span class="sop-meta">{{ $sop->deskripsi }}</span>
                </div>
                <div class="sop-foot">
                  <span class="mono">Dokumen PDF Resmi</span>
                  <a href="{{ asset('storage/' . $sop->file_path) }}" target="_blank" class="text-link">
                    Unduh PDF <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            @empty
              <p>Dokumen SOP pelaporan belum diunggah oleh tim SOC.</p>
            @endforelse
          </div>
        </div>
      </div>
    </section>

    <section id="forum-laporan" class="section">
      <div class="container">
        <div class="bottom-cards-grid">
          <div class="form-card">
            <span class="section-kicker mono">Forum Laporan</span>
            <h2>Kirim Laporan &amp; Diskusi Insiden</h2>
            <p>Sampaikan laporan insiden, temuan kerentanan, atau pertanyaan koordinasi ke daftar catatan sesi laporan.</p>

            <form id="reportForumForm" action="{{ route('forum.store') }}" method="POST">
              @csrf
              <div class="form-grid">
                <div class="form-group">
                  <label for="forumNama">Nama Pelapor / PIC *</label>
                  <input type="text" id="forumNama" name="nama" required placeholder="Contoh: Tim IT / SOC">
                </div>
                <div class="form-group">
                  <label for="forumInstansi">Instansi / Organisasi *</label>
                  <input type="text" id="forumInstansi" name="instansi" required placeholder="Contoh: PT / Instansi / ASN">
                </div>
                <div class="form-group">
                  <label for="forumEmail">Email Kontak *</label>
                  <input type="email" id="forumEmail" name="email" required placeholder="nama@instansi.go.id">
                </div>
                <div class="form-group">
                  <label for="forumKategori">Kategori Topik &amp; TLP *</label>
                  <select id="forumKategori" name="kategori">
                    <option value="Laporan Insiden (TLP:AMBER)">Laporan Insiden (TLP:AMBER)</option>
                    <option value="Temuan Kerentanan / Web Shell (TLP:AMBER)">Temuan Kerentanan / Web Shell (TLP:AMBER)</option>
                    <option value="Koordinasi & SOP (TLP:GREEN)">Koordinasi &amp; SOP (TLP:GREEN)</option>
                    <option value="Insiden Kritis (TLP:RED)">Insiden Kritis (TLP:RED)</option>
                  </select>
                </div>
                <div class="form-group full">
                  <label for="forumJudul">Ringkasan Judul Laporan *</label>
                  <input type="text" id="forumJudul" name="judul" required placeholder="Contoh: Indikasi akses mencurigakan pada subdomain">
                </div>
                <div class="form-group full">
                  <label for="forumIsi">Detail Laporan / Kronologi / Pertanyaan *</label>
                  <textarea id="forumIsi" name="isi" rows="3" required placeholder="Tuliskan kronologi singkat, IP/domain terdampak, atau hal yang ingin dikoordinasikan."></textarea>
                </div>
              </div>

              <div class="form-footer">
                <span class="form-note">* Hindari mencantumkan kredensial sensitif atau kata sandi mentah.</span>
                <button type="submit" class="btn btn-primary">Kirim ke Forum Laporan</button>
              </div>
            </form>
          </div>

          <div class="forum-stack">
            <div class="form-card">
              <span class="section-kicker mono">Catatan Sesi Lokal</span>
              <h3>Papan Thread Laporan Terbaru</h3>
              <p>Laporan yang dikirim melalui formulir tampil di daftar ini untuk sesi browser saat ini.</p>

              <div id="forumThreadList" class="forum-feed" aria-live="polite">
                @forelse($threads as $thread)
                  <article class="forum-item">
                    <div class="forum-item-head">
                      <span class="forum-item-cat mono">{{ strtoupper($thread->kategori) }}</span>
                      <span class="forum-item-meta mono">{{ $thread->nama }} ({{ $thread->instansi }}) &bull; {{ $thread->created_at->diffForHumans() }}</span>
                    </div>
                    <strong>{{ $thread->judul }}</strong>
                    <p>{{ $thread->isi }}</p>
                  </article>
                @empty
                  <p>Belum ada diskusi atau laporan publik.</p>
                @endforelse
              </div>
              <div id="forumEmpty" class="empty-state" hidden>
                <p>Belum ada catatan laporan pada sesi ini.</p>
              </div>
            </div>

            <div id="darurat" class="emergency-card">
              <div>
                <span class="section-kicker mono">Saluran Darurat Insiden Siber</span>
                <h2>Butuh eskalasi segera?</h2>
                <p>Hubungi tim siaga SOC Radnet Surabaya untuk insiden aktif yang memerlukan tindakan darurat.</p>
              </div>
              <div class="hotline-box">
                <span>Hotline SOC Surabaya 24/7</span>
                <strong class="mono">(031) 5357900</strong>
              </div>
              <button type="button" class="btn-emergency-full open-incident-modal">
                Buka Formulir Lapor Insiden
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-surface">
      <div class="container">
        <div class="cta-panel">
          <div>
            <h2>Menemukan kejanggalan atau mengalami insiden?</h2>
            <p>Laporkan segera agar tim RADNET-CSIRT dapat membantu menilai, mengisolasi, dan menangani insiden secara tepat.</p>
          </div>
          <button type="button" class="btn-lapor open-incident-modal">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Lapor Insiden
          </button>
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

  <script type="module" src="{{ asset('js/hubungikami.js') }}"></script>
</body>
</html>
