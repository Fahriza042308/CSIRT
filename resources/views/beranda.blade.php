<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda RADNET-CSIRT - PT Radnet Digital Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css')}}">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @include('partials.header')

  <main id="main-content" tabindex="-1">
    <section class="hero" aria-labelledby="heroHeading">
      <div class="container hero-container">
        <div class="hero-copy">
          <h1 id="heroHeading">Layanan pertahanan, penanggulangan, dan mitigasi insiden siber</h1>
          <p>Layanan RADNET-CSIRT untuk konstituen, instansi, dan pengelola infrastruktur informasi vital (IIV) bersama tim pemantauan SOC Surabaya 24/7.</p>
          <div class="hero-actions">
            <button type="button" class="btn btn-primary open-incident-modal">Lapor Insiden Siber</button>
            <a href="#layanan" class="btn btn-outline btn-outline-dark">Lihat Taksonomi Layanan</a>
          </div>
        </div>
        <div class="hero-video">
          <div class="video-frame" id="videoFrame">
            <video id="profileVideo" width="1280" height="720" poster="{{ asset('video/profil-csirt-poster.jpg') }}" ...>
                <source src="{{ asset('video/YTDown.com_YouTube_Media_...mp4') }}" type="video/mp4">
              Browser Anda tidak mendukung pemutaran video.
            </video>
            <button type="button" class="video-play" id="videoPlayBtn" aria-label="Putar video profil CSIRT">
              <i class="fa-solid fa-play" aria-hidden="true"></i>
            </button>
          </div>
          <p class="video-status-note" id="videoStatus" role="status" aria-live="polite" hidden></p>
        </div>
      </div>
    </section>

    <section id="layanan" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Taksonomi layanan RFC 2350</span>
          <h2>Tiga kategori layanan CSIRT</h2>
          <p>Portofolio layanan ini disusun mengikuti kerangka RFC 2350 dan regulasi keamanan siber nasional.</p>
        </div>

        <div class="taxonomy-list">
          <article class="category-wrapper cat-1">
            <div class="category-header">
              <div>
                <span class="cat-pill mono">KATEGORI 01</span>
                <h3>Respon Darurat &amp; Mitigasi Langsung</h3>
              </div>
              <span class="category-sub">Layanan Reaktif (Reactive Services)</span>
            </div>
            <div class="service-rows">
              <div class="service-row">
                <div>
                  <h4>Penanganan Insiden Siber (Incident Handling &amp; Coordination)</h4>
                  <p>Penerimaan laporan ancaman, analisis triase cepat, isolasi lalu lintas berbahaya, dan koordinasi pemulihan sistem secara menyeluruh.</p>
                </div>
                <div class="service-meta">
                  <span>SLA Respon: <strong class="mono">&lt; 15 Menit</strong></span>
                  <strong class="mono">Siaga 24/7</strong>
                </div>
              </div>
              <div class="service-row">
                <div>
                  <h4>Investigasi &amp; Digital Forensics</h4>
                  <p>Akuisisi bukti digital, analisis memori, rekayasa balik artefak malware berbahaya, dan pemeliharaan rantai bukti (chain of custody).</p>
                </div>
                <div class="service-meta">
                  <span>Pedoman forensik</span>
                  <strong class="mono">ISO/IEC 27037</strong>
                </div>
              </div>
              <div class="service-row">
                <div>
                  <h4>Bantuan Penanggulangan Darurat (On-Site CIRT)</h4>
                  <p>Pengerahan tim teknis tanggap darurat ke lokasi fisik infrastruktur informasi vital yang mengalami gangguan kelumpuhan akibat insiden siber.</p>
                </div>
                <div class="service-meta">
                  <span>Pengerahan tim</span>
                  <strong class="mono">Seluruh Indonesia</strong>
                </div>
              </div>
            </div>
          </article>

          <article class="category-wrapper cat-2">
            <div class="category-header">
              <div>
                <span class="cat-pill mono">KATEGORI 02</span>
                <h3>Pencegahan &amp; Deteksi Dini</h3>
              </div>
              <span class="category-sub">Layanan Proaktif (Proactive Services)</span>
            </div>
            <div class="service-rows">
              <div class="service-row">
                <div>
                  <h4>Asesmen Kerentanan &amp; Uji Penetrasi (VAPT)</h4>
                  <p>Pengujian aplikasi web, API, infrastruktur jaringan instansi, simulasi eksploitasi terkendali, serta rekomendasi remediasi celah keamanan.</p>
                </div>
                <div class="service-meta">
                  <span>Metodologi</span>
                  <strong class="mono">OWASP &amp; PTES</strong>
                </div>
              </div>
              <div class="service-row">
                <div>
                  <h4>Threat Intelligence &amp; Early Warning</h4>
                  <p>Diseminasi indikator kompromi (IoC), pengawasan indikasi kebocoran data, serta buletin peringatan kerentanan keamanan siber.</p>
                </div>
                <div class="service-meta">
                  <span>Umpan data</span>
                  <strong class="mono">MISP &amp; STIX/TAXII</strong>
                </div>
              </div>
              <div class="service-row">
                <div>
                  <h4>Audit Kepatuhan &amp; Arsitektur Keamanan</h4>
                  <p>Penilaian kesesuaian arsitektur terhadap ISO/IEC 27001, kerangka SPBE, UU PDP No. 27/2022, dan Perpres pengamanan infrastruktur kritis.</p>
                </div>
                <div class="service-meta">
                  <span>Standar regulasi</span>
                  <strong class="mono">BSSN &amp; Komdigi</strong>
                </div>
              </div>
            </div>
          </article>

          <article class="category-wrapper cat-3">
            <div class="category-header">
              <div>
                <span class="cat-pill mono">KATEGORI 03</span>
                <h3>Pengembangan Kapabilitas &amp; Tata Kelola</h3>
              </div>
              <span class="category-sub">Manajemen Kualitas Keamanan</span>
            </div>
            <div class="service-rows">
              <div class="service-row">
                <div>
                  <h4>Edukasi &amp; Pelatihan Cyber Drill / Tabletop Exercise</h4>
                  <p>Simulasi penanganan skenario krisis siber dan pelatihan teknis bagi personel TI instansi serta badan usaha.</p>
                </div>
                <div class="service-meta">
                  <span>Format pelaksanaan</span>
                  <strong class="mono">Hybrid &amp; Range Cyber</strong>
                </div>
              </div>
              <div class="service-row">
                <div>
                  <h4>Konsultasi Pembentukan CSIRT Sektoral / Instansi</h4>
                  <p>Pendampingan pembentukan tim CSIRT instansi maupun korporasi, termasuk penyusunan mandat, SOP respons, dan integrasi RFC 2350.</p>
                </div>
                <div class="service-meta">
                  <span>Pedoman pembentukan</span>
                  <strong class="mono">RFC 2350</strong>
                </div>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="prosedur" class="section section-surface">
      <div class="container">
        <div class="guide-main-card">
          <div class="guide-card-header">
            <div>
              <h2>Tata Cara &amp; Langkah Pelaporan Insiden Siber</h2>
              <p>Empat langkah pertolongan pertama dan eskalasi pelaporan insiden keamanan.</p>
            </div>
            <span class="sop-code mono">SOP-CSIRT-01</span>
          </div>

          <div class="steps-grid">
            <div class="step-card">
              <div>
                <div class="step-num mono">01</div>
                <h3>Isolasi Sistem &amp; Jaringan</h3>
                <p>Cabut kabel LAN atau nonaktifkan Wi-Fi perangkat terdampak. <strong>Jangan matikan daya listrik</strong> agar bukti memori RAM tetap utuh.</p>
              </div>
              <span class="step-badge">Amankan Volatile Data</span>
            </div>

            <div class="step-card">
              <div>
                <div class="step-num mono">02</div>
                <h3>Kumpulkan Bukti Forensik</h3>
                <p>Amankan log server, rekaman paket (.pcap), tangkapan layar pesan ransom atau defacement, dan hash berkas anomali untuk rantai bukti.</p>
              </div>
              <span class="step-badge">Ekstrak Log &amp; Artefak</span>
            </div>

            <div class="step-card">
              <div>
                <div class="step-num mono">03</div>
                <h3>Klasifikasi TLP &amp; Enkripsi</h3>
                <p>Tentukan label TLP (RED/AMBER/GREEN) untuk batas kerahasiaan. Gunakan PGP Public Key resmi untuk enkripsi lampiran sensitif.</p>
              </div>
              <span class="step-badge mono">Key ID: 0x9B4F81C2</span>
            </div>

            <div class="step-card">
              <div>
                <div class="step-num mono">04</div>
                <h3>Kirim Laporan &amp; Eskalasi</h3>
                <p>Kirim laporan melalui formulir atau hubungi hotline siaga 24/7 untuk eskalasi insiden kritis level 1 saat layanan publik terhenti.</p>
              </div>
              <span class="step-badge">24/7 Triage Siaga</span>
            </div>
          </div>

          <div class="guide-card-footer">
            <div class="emergency-call">
              Kondisi darurat: hubungi <strong class="mono">150-CSIRT</strong> atau <strong class="mono">(031) 5357900</strong>
            </div>
            <div class="guide-actions">
              <button type="button" class="btn btn-outline" id="downloadSopBtn">
                <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Unduh ringkasan SOP (.txt)
              </button>
              <button type="button" class="btn btn-primary open-incident-modal">Isi Formulir Laporan</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="sla" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Mutu layanan</span>
          <h2>Matriks target waktu respons</h2>
          <p>Target respons awal dan penanganan lanjutan berdasarkan tingkat keparahan insiden.</p>
        </div>

        <div class="sla-card">
          <div class="table-responsive">
            <table class="sla-table">
              <thead>
                <tr>
                  <th scope="col">Tingkat kritikalitas</th>
                  <th scope="col">Dampak</th>
                  <th scope="col">Respons awal</th>
                  <th scope="col">Target penanggulangan</th>
                  <th scope="col">Saluran komunikasi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><span class="prio-badge p1">Kritis (P1)</span></td>
                  <td>Kelumpuhan total infrastruktur vital atau kebocoran data rahasia negara</td>
                  <td><strong class="mono sla-critical-time">&lt; 15 Menit</strong></td>
                  <td><strong class="mono">&lt; 2 Jam</strong></td>
                  <td>Hotline 150-CSIRT, (031) 5357900, On-Site CIRT</td>
                </tr>
                <tr>
                  <td><span class="prio-badge p2"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Tinggi (P2)</span></td>
                  <td>Gangguan operasional signifikan pada sistem publik utama tanpa eksfiltrasi data</td>
                  <td><strong class="mono">&lt; 30 Menit</strong></td>
                  <td><strong class="mono">&lt; 6 Jam</strong></td>
                  <td>Portal Laporan, Hotline, Email csirt@rad.net.id</td>
                </tr>
                <tr>
                  <td><span class="prio-badge p3">Sedang (P3)</span></td>
                  <td>Percobaan intrusi, anomali lalu lintas, atau temuan kerentanan berisiko sedang</td>
                  <td><strong class="mono">&lt; 2 Jam</strong></td>
                  <td><strong class="mono">&lt; 24 Jam</strong></td>
                  <td>Portal Laporan &amp; Email csirt@rad.net.id</td>
                </tr>
                <tr>
                  <td><span class="prio-badge p4">Rendah (P4)</span></td>
                  <td>Pertanyaan umum, konsultasi kepatuhan, atau permintaan jadwal pelatihan</td>
                  <td><strong class="mono">&lt; 8 Jam</strong></td>
                  <td><span class="mono">Sesuai Jadwal</span></td>
                  <td>Forum Laporan / Email Konsultasi</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <section id="latest-update" class="section section-surface">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker mono">Berita &amp; Informasi Terkini</span>
          <h2>Pembaruan Terbaru</h2>
          <p>Kabar terbaru seputar operasional keamanan, peringatan ancaman siber, dan edukasi publik.</p>
        </div>

        <div class="grid-3">
          <article class="editorial-card">
            <div class="editorial-thumb">
              <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80" alt="Berita peringatan kerentanan sistem dan jaringan" width="800" height="450" loading="lazy" data-fallback>
              <div data-fallback-box hidden class="media-fallback">Berita Siber</div>
            </div>
            <div class="editorial-body">
              <div class="editorial-meta mono">
                <span class="editorial-tag alert">BERITA SIBER</span>
                <span>25 Nov 2026</span>
              </div>
              <h3>Imbauan Mitigasi Kerentanan RCE pada Gateway &amp; Akses SSH</h3>
              <p>Administrator sistem diimbau segera memperbarui paket keamanan dan membatasi akses port manajemen jaringan.</p>
              <div class="editorial-foot">
                <span>Peringatan Siber</span>
                <a href="peringatansiber.html#buletin-php2shell" class="text-link">Buka peringatan</a>
              </div>
            </div>
          </article>

          <article class="editorial-card">
            <div class="editorial-thumb">
              <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80" alt="Berita panduan keamanan akun dan edukasi digital" width="800" height="450" loading="lazy" data-fallback>
              <div data-fallback-box hidden class="media-fallback">Edukasi</div>
            </div>
            <div class="editorial-body">
              <div class="editorial-meta mono">
                <span class="editorial-tag">EDUKASI</span>
                <span>22 Nov 2026</span>
              </div>
              <h3>Waspada Phishing Panel Domain &amp; Panduan Aktivasi 2FA</h3>
              <p>Panduan praktis mengenali tautan palsu berkedok pembaruan domain serta mengamankan kredensial organisasi.</p>
              <div class="editorial-foot">
                <span>Edukasi &amp; Media</span>
                <a href="edukasi.html#tips" class="text-link">Lihat panduan</a>
              </div>
            </div>
          </article>

          <article class="editorial-card">
            <div class="editorial-thumb">
              <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80" alt="Pemantauan infrastruktur dan wilayah konstituen" width="800" height="450" loading="lazy" data-fallback>
              <div data-fallback-box hidden class="media-fallback">Pemantauan</div>
            </div>
            <div class="editorial-body">
              <div class="editorial-meta mono">
                <span class="editorial-tag">PEMANTAUAN</span>
                <span>18 Nov 2026</span>
              </div>
              <h3>Perluasan Sensor Pemantauan &amp; Koordinasi Konstituen</h3>
              <p>Pembaruan cakupan pemantauan anomali lalu lintas serta sinkronisasi koordinat sensor pada wilayah konstituen aktif.</p>
              <div class="editorial-foot">
                <span>Wilayah Pantau</span>
                <a href="pantau.html" class="text-link">Buka peta pantau</a>
              </div>
            </div>
          </article>
        </div>

        <div id="media-sosial-feed" class="media-strip-box">
          <div class="section-header">
            <span class="section-kicker mono">Kanal Resmi</span>
            <h2>Media Sosial PT Radnet Digital Indonesia</h2>
            <p>Cuplikan video dan publikasi yang terhubung langsung ke kanal resmi perusahaan.</p>
          </div>

          <div class="grid-3">
            <article class="editorial-card">
              <div class="editorial-thumb">
                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80" alt="Video YouTube tanggap insiden siber" width="800" height="450" loading="lazy" data-fallback>
                <div data-fallback-box hidden class="media-fallback">YouTube</div>
              </div>
              <div class="editorial-body">
                <div class="editorial-meta mono">
                  <span class="editorial-tag alert"><i class="fa-brands fa-youtube" aria-hidden="true"></i> YouTube</span>
                  <span>Video</span>
                </div>
                <h3>Briefing Respons Insiden &amp; Pemantauan Siber</h3>
                <p>Ringkasan alur koordinasi dan penanganan insiden keamanan pada kanal video YouTube resmi.</p>
                <div class="editorial-foot">
                  <span>Kanal YouTube</span>
                  <a href="https://www.youtube.com/@radnetdigital" target="_blank" rel="noopener noreferrer" class="text-link">
                    Tonton video <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </article>

            <article class="editorial-card">
              <div class="editorial-thumb">
                <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80" alt="Video Instagram edukasi keamanan siber" width="800" height="450" loading="lazy" data-fallback>
                <div data-fallback-box hidden class="media-fallback">Instagram</div>
              </div>
              <div class="editorial-body">
                <div class="editorial-meta mono">
                  <span class="editorial-tag"><i class="fa-brands fa-instagram" aria-hidden="true"></i> Instagram</span>
                  <span>Video</span>
                </div>
                <h3>Tips Singkat: Cegah Phishing &amp; Amankan Akun</h3>
                <p>Konten video edukasi keamanan akun, domain, dan autentikasi dua faktor di Instagram resmi.</p>
                <div class="editorial-foot">
                  <span>Kanal Instagram</span>
                  <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="text-link">
                    Lihat kanal <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </article>

            <article class="editorial-card">
              <div class="editorial-thumb">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80" alt="Publikasi LinkedIn keamanan infrastruktur" width="800" height="450" loading="lazy" data-fallback>
                <div data-fallback-box hidden class="media-fallback">LinkedIn</div>
              </div>
              <div class="editorial-body">
                <div class="editorial-meta mono">
                  <span class="editorial-tag"><i class="fa-brands fa-linkedin" aria-hidden="true"></i> LinkedIn</span>
                  <span>Publikasi</span>
                </div>
                <h3>Penguatan Ketahanan Infrastruktur &amp; Kolaborasi</h3>
                <p>Publikasi gambar dan informasi kolaborasi keamanan siber pada halaman LinkedIn resmi.</p>
                <div class="editorial-foot">
                  <span>Kanal LinkedIn</span>
                  <a href="https://www.linkedin.com/company/pt-radnet-digital-indonesia/" target="_blank" rel="noopener noreferrer" class="text-link">
                    Buka LinkedIn <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </article>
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

    <script type="module" src="{{ asset('js/beranda.js') }}"></script>
</body>
</html>
