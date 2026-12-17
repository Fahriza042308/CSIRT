<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil RADNET-CSIRT - PT Radnet Digital Indonesia</title>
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
          <h1>Tentang RADNET-CSIRT</h1>
          <p>Unit tanggap insiden siber PT Radnet Digital Indonesia yang mengelola pemantauan keamanan jaringan dan koordinasi penanganan insiden melalui SOC Surabaya 24/7.</p>
        </div>
        <div class="page-header-note">
          <strong>Operasional SOC Surabaya</strong>
          Koordinasi teknis 24/7 melalui <a href="mailto:csirt@rad.net.id" class="mono">csirt@rad.net.id</a> atau <a href="tel:+62315357900" class="mono">(031) 5357900</a>.
        </div>
      </div>
    </section>

    <section id="profil-perusahaan" class="section">
      <div class="container">
        <div class="split-narrative">
          <div>
            <span class="section-kicker mono">Profil Perusahaan</span>
            <h2>Digital Solution Provider untuk Ketahanan Siber</h2>
          </div>
          <div class="narrative-stack">
            <p>
              <strong>PT Radnet Digital Indonesia</strong> adalah perusahaan penyedia layanan solusi digital. Kami membantu organisasi, instansi, maupun kebutuhan operasional bisnis dengan menghadirkan infrastruktur digital yang andal, mulai dari konektivitas internet, layanan cloud dan server, manajemen domain serta DNS, hingga pengamanan sistem.
            </p>
            <p>
              Melalui <strong>RADNET-CSIRT</strong> yang didukung oleh <strong>SOC Surabaya</strong>, tim kami menjalankan pemantauan keamanan jaringan, deteksi dini anomali, triase laporan insiden, serta koordinasi mitigasi dan pemulihan agar layanan digital konstituen tetap berjalan aman.
            </p>
            <p>
              Komitmen kami adalah memastikan pemanfaatan infrastruktur digital memiliki tingkat ketahanan keamanan siber yang terukur dan responsif terhadap berbagai potensi ancaman.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section id="visi-misi" class="section section-surface">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Arah Operasional</span>
          <h2>Visi &amp; Misi RADNET-CSIRT</h2>
          <p>Landasan kerja dan komitmen perlindungan keamanan informasi bagi seluruh konstituen.</p>
        </div>

        <div class="grid-2">
          <article class="surface-card">
            <span class="section-kicker mono">VISI</span>
            <h3>Garda Terdepan Respons &amp; Ketahanan Siber yang Terpercaya</h3>
            <p>
              Mewujudkan ekosistem digital yang aman, tangguh, dan berkesinambungan bagi PT Radnet Digital Indonesia serta seluruh konstituen melalui deteksi dini, mitigasi insiden yang cepat, dan peningkatan kesadaran keamanan informasi.
            </p>
          </article>

          <article class="surface-card">
            <span class="section-kicker mono">MISI</span>
            <h3>Komitmen Operasional Sehari-hari</h3>
            <ul class="check-list">
              <li>
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>Menjalankan pemantauan jaringan dan deteksi anomali 24/7 melalui SOC Surabaya.</span>
              </li>
              <li>
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>Melakukan triase, mitigasi serangan siber, analisis forensik, dan pemulihan sistem terdampak.</span>
              </li>
              <li>
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>Menyebarkan peringatan dini kerentanan, intelijen ancaman, serta edukasi keamanan bagi konstituen.</span>
              </li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section id="tim-csirt" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Personel Inti</span>
          <h2>Tim RADNET-CSIRT</h2>
          <p>Tim inti yang mengoordinasikan kesiapsiagaan teknis dan penanganan insiden di SOC Surabaya.</p>
        </div>

        <div class="grid-2">
          @forelse($members as $member)
            <article class="team-card">
              <div class="team-avatar">
                @if($member->foto_path)
                  <img src="{{ asset($member->foto_path) }}" alt="Foto {{ $member->nama }}" loading="lazy" data-fallback>
                @endif
                <div data-fallback-box {{ $member->foto_path ? 'hidden' : '' }} class="media-fallback mono">{{ $member->inisial }}</div>
              </div>
              <div>
                <h3 class="team-name">{{ $member->nama }}</h3>
                <p class="team-role">{{ $member->jabatan }}</p>
              </div>
            </article>
          @empty
            <p>Belum ada data personel tim yang ditambahkan.</p>
          @endforelse
        </div>
      </div>
    </section>

    <section id="rfc2350" class="section section-surface">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Tata Kelola &amp; Kepatuhan</span>
          <h2>Standar RFC 2350 &amp; Landasan Regulasi</h2>
          <p>Acuan komunikasi insiden dan kepatuhan hukum yang diterapkan RADNET-CSIRT bersama konstituen.</p>
        </div>

        <div class="governance-grid">
          <article class="surface-card">
            <span class="section-kicker mono">RFC 2350</span>
            <h3>Informasi Konstituen &amp; Komunikasi Terenkripsi</h3>
            <p>
              RADNET-CSIRT mempublikasikan saluran kontak resmi 24/7 (<span class="mono">csirt@rad.net.id</span> dan <span class="mono">150-CSIRT</span>), cakupan konstituen infrastruktur PT Radnet Digital Indonesia, serta Key ID PGP <span class="mono">0x9B4F81C2</span> untuk pertukaran laporan dengan klasifikasi Traffic Light Protocol (TLP:RED, TLP:AMBER, dan TLP:GREEN).
            </p>
          </article>

          <article id="regulasi" class="surface-card">
            <span class="section-kicker mono">REGULASI NASIONAL</span>
            <h3>Landasan Hukum Keamanan &amp; Pelindungan Data</h3>
            <ul class="check-list">
              <li>
                <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                <span><strong>UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (PDP):</strong> Pengendalian, preservasi bukti, dan kewajiban pemberitahuan insiden kebocoran data.</span>
              </li>
              <li>
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <span><strong>Perpres No. 82 Tahun 2022 tentang Pelindungan Infrastruktur Informasi Vital:</strong> Koordinasi ketahanan dan pelaporan insiden pada sistem strategis.</span>
              </li>
            </ul>
          </article>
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

  <script type="module" src="{{ asset('js/profile.js') }}"></script>
</body>
</html>
