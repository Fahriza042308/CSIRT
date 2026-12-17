<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edukasi &amp; Media - RADNET-CSIRT Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/edukasi.css') }}">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

  @include('partials.header')

  <main id="main-content" tabindex="-1">
    <section class="page-header">
      <div class="container page-header-grid">
        <div>
          <h1>Edukasi, Berita &amp; Panduan Keamanan Siber</h1>
          <p>Referensi terverifikasi seputar berita keamanan siber, panduan teknis, regulasi nasional, kamus istilah, dan ringkasan SOP penanganan insiden.</p>
        </div>
        <div class="page-header-note">
          <strong>Navigasi Cepat</strong>
          <a href="#berita">Buletin Berita</a> &bull; <a href="#tips">Mitigasi Dasar</a> &bull; <a href="#faq">FAQ</a> &bull; <a href="#sop-pdf">Ringkasan SOP</a>
        </div>
      </div>
    </section>

    <section id="berita" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Buletin berita &amp; edukasi</span>
          <h2>Kabar, Panduan, dan Aturan Terbaru</h2>
          <p>Setiap kartu menautkan langsung ke sumber resmi penerbitnya.</p>
        </div>

        <div class="toolbar-row">
          <div class="filter-group" id="eduChips" role="group" aria-label="Filter kategori">
            <button type="button" class="filter-chip edu-chip active" data-filter="all" aria-pressed="true">Semua</button>
            <button type="button" class="filter-chip edu-chip" data-filter="berita" aria-pressed="false">Berita</button>
            <button type="button" class="filter-chip edu-chip" data-filter="edukasi" aria-pressed="false">Edukasi</button>
            <button type="button" class="filter-chip edu-chip" data-filter="panduan" aria-pressed="false">Panduan</button>
            <button type="button" class="filter-chip edu-chip" data-filter="regulasi" aria-pressed="false">Regulasi &amp; Laporan</button>
          </div>
          <label class="search-field" for="eduSearch">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <span class="sr-only">Cari artikel edukasi</span>
            <input type="search" id="eduSearch" placeholder="Cari topik, misalnya phishing">
          </label>
        </div>
        <p class="results-count" id="eduCount" aria-live="polite"></p>

        <div class="edu-grid" id="eduGrid">
          @forelse($articles as $article)
            <article class="edu-card" data-cat="{{ $article->kategori }}" data-search="{{ strtolower($article->judul . ' ' . $article->ringkasan . ' ' . $article->sumber . ' ' . $article->kategori) }}">
              <div class="edu-card-media">
                <img src="{{ $article->gambar_url ?: 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=700&q=75' }}" alt="{{ $article->judul }}" width="700" height="394" loading="lazy" data-fallback>
                <div data-fallback-box hidden class="media-fallback mono">{{ ucfirst($article->kategori) }}</div>
              </div>
              <div class="edu-card-content">
                <div class="edu-card-top">
                  <span class="edu-badge edu-{{ $article->kategori }}">{{ ucfirst($article->kategori) }}</span>
                  <span class="edu-date">{{ $article->tanggal_publikasi }}</span>
                </div>
                <h3>{{ $article->judul }}</h3>
                <p>{{ $article->ringkasan }}</p>
                <div class="edu-card-foot">
                  <span class="edu-src">{{ $article->sumber }}</span>
                  <a href="{{ $article->link_sumber }}" target="_blank" rel="noopener noreferrer" class="edu-link">
                    Baca di sumber <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </article>
          @empty
            <p>Belum ada artikel edukasi atau berita yang ditambahkan oleh admin.</p>
          @endforelse
        </div>

        <div class="empty-state" id="eduEmpty" hidden>
          <p>Tidak ada artikel yang cocok dengan pencarian Anda.</p>
          <button type="button" class="btn btn-outline" id="eduResetBtn">Reset pencarian</button>
        </div>
      </div>
    </section>

    <section id="tips" class="section section-surface">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Mitigasi dasar</span>
          <h2>Langkah Mitigasi Dasar &amp; Pencegahan Phishing</h2>
          <p>Kebiasaan mitigasi dasar mengacu pada imbauan BSSN di <a href="https://jabar.antaranews.com/berita/591721/simak-bssn-berbagi-kiat-agar-masyarakat-tak-terkecoh-sms-phishing-lebaran-2025" target="_blank" rel="noopener noreferrer" class="edu-inline">ANTARA</a> dan <a href="https://rri.co.id/singaraja/iptek/2596583/mengenal-bahaya-phishing-dan-cara-mengenali-tautan-penipuan-online" target="_blank" rel="noopener noreferrer" class="edu-inline">RRI</a>.</p>
        </div>

        <ol class="edu-steps">
          <li>
            <span class="edu-num mono">1</span>
            <div>
              <h3>Cek siapa pengirimnya &amp; batasi akses</h3>
              <p>Pastikan pesan atau permintaan perubahan datang dari sumber resmi, serta terapkan prinsip hak akses minimum (<em>least privilege</em>) dan MFA/2FA.</p>
            </div>
          </li>
          <li>
            <span class="edu-num mono">2</span>
            <div>
              <h3>Perhatikan tautannya &amp; perbarui sistem</h3>
              <p>Baca nama domain huruf demi huruf sebelum klik, sekaligus rutin melakukan <em>patch</em> sistem operasi, aplikasi, dan <em>plugin</em>.</p>
            </div>
          </li>
          <li>
            <span class="edu-num mono">3</span>
            <div>
              <h3>Gembok https bukan jaminan &amp; siapkan backup</h3>
              <p>Situs palsu juga bisa memakai https. Pastikan alamat domain benar dan lakukan pencadangan data (<em>backup</em>) rutin yang terisolasi.</p>
            </div>
          </li>
          <li>
            <span class="edu-num mono">4</span>
            <div>
              <h3>Jangan bagikan data pribadi</h3>
              <p>Kode OTP, kata sandi, dan kredensial sensitif tidak boleh diberikan kepada siapa pun, termasuk pihak yang mengaku petugas.</p>
            </div>
          </li>
          <li>
            <span class="edu-num mono">5</span>
            <div>
              <h3>Verifikasi lewat kanal resmi &amp; pantau log</h3>
              <p>Jika ragu, hubungi layanan melalui kanal resmi, catat kronologi dan log saat ada anomali, lalu segera laporkan ke tim CSIRT.</p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <section id="faq" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">FAQ siber</span>
          <h2>Pertanyaan yang Sering Diajukan (FAQ)</h2>
          <p>Jawaban singkat seputar pelaporan insiden, penanganan awal, dan keamanan akun.</p>
        </div>

        <div class="edu-faq" id="faqAccordion">
          <details open>
            <summary>Apa yang harus dilakukan pertama kali saat sistem terindikasi terkena serangan siber?</summary>
            <p>Isolasi perangkat atau layanan terdampak dari jaringan agar penyebaran tidak meluas, amankan log dan waktu kejadian, lalu segera hubungi tim RADNET-CSIRT atau isi formulir lapor insiden.</p>
          </details>
          <details>
            <summary>Bagaimana membedakan tautan atau pesan resmi dengan phishing?</summary>
            <p>Periksa ejaan nama domain secara teliti, hindari mengklik tautan mendesak dari pesan yang tidak diharapkan, dan buka situs atau aplikasi resmi langsung melalui alamat terpercaya.</p>
          </details>
          <details>
            <summary>Apakah kata sandi yang kuat saja sudah cukup melindungi akun?</summary>
            <p>Belum cukup. Aktifkan autentikasi multifaktor (MFA/2FA) dan gunakan kata sandi unik pada setiap layanan agar satu kebocoran akun tidak berdampak ke akun lain.</p>
          </details>
          <details>
            <summary>Seberapa penting pencadangan data (backup) dalam mitigasi ransomware?</summary>
            <p>Sangat penting. Cadangan data berkala yang tersimpan terpisah (<em>offline</em> atau <em>immutable</em>) membantu pemulihan layanan tanpa harus memenuhi tuntutan tebusan.</p>
          </details>
        </div>
      </div>
    </section>

    <section id="istilah" class="section section-surface">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Kamus siber</span>
          <h2>Kamus Singkat Keamanan Siber</h2>
          <p>Pilih istilah di bawah ini untuk melihat definisinya.</p>
        </div>

        <div class="edu-faq" id="eduFaq">
          <details>
            <summary>Phishing</summary>
            <p>Penipuan yang memancing pengguna memberikan data pribadi lewat pesan, email, atau situs palsu yang menyerupai lembaga resmi.</p>
          </details>
          <details>
            <summary>Malware</summary>
            <p>Perangkat lunak berbahaya yang dirancang untuk merusak atau mengakses sistem komputer tanpa izin.</p>
          </details>
          <details>
            <summary>Ransomware</summary>
            <p>Jenis malware yang mengenkripsi berkas sehingga tidak bisa dipakai, lalu pelaku meminta tebusan agar berkas dibuka kembali.</p>
          </details>
          <details>
            <summary>DDoS</summary>
            <p>Serangan yang membanjiri sebuah layanan dengan lalu lintas palsu sampai layanan melambat atau tidak dapat diakses.</p>
          </details>
          <details>
            <summary>Web defacement</summary>
            <p>Pengubahan tampilan situs oleh pihak tidak berwenang, misalnya mengganti halaman utama dengan pesan tertentu.</p>
          </details>
          <details>
            <summary>CSIRT</summary>
            <p><em>Computer Security Incident Response Team</em>, yaitu tim yang menerima laporan, menganalisis, dan membantu memulihkan sistem saat terjadi insiden keamanan siber.</p>
          </details>
          <details>
            <summary>Kebocoran data</summary>
            <p>Kejadian ketika data yang seharusnya rahasia terbuka atau tersebar kepada pihak yang tidak berhak.</p>
          </details>
        </div>
      </div>
    </section>

    <section id="sop-pdf" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Dokumen SOP</span>
          <h2>Kumpulan SOP Penanganan Insiden</h2>
          <p>Pilih dokumen SOP yang dibutuhkan dan lengkapi data PIC untuk mengunduh paket ringkasan SOP (format PDF lengkap sedang disiapkan).</p>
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
                  <a href="{{ asset('storage/' . $sop->file_path) }}" target="_blank" class="edu-link">
                    Unduh PDF <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            @empty
              <p>Dokumen SOP resmi belum diunggah oleh tim SOC.</p>
            @endforelse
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

  <script type="module" src="{{ asset('js/edukasi.js') }}"></script>

</body>
</html>
