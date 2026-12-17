<?php

namespace Database\Seeders;

use App\Models\CyberAlert;
use App\Models\EducationArticle;
use App\Models\ForumThread;
use App\Models\IncidentReport;
use App\Models\SopDocument;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. AKUN DEMO (2 ADMIN & 3 USER)
        $demoUsers = [
            [
                'name' => 'Admin SOC RADNET',
                'email' => 'admin@rad.net.id',
                'password' => Hash::make('radnet123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Koordinator CSIRT',
                'email' => 'soc.lead@rad.net.id',
                'password' => Hash::make('radnet123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Budi Santoso (IT Pemprov)',
                'email' => 'budi.it@jatimprov.go.id',
                'password' => Hash::make('user1234'),
                'role' => 'user',
            ],
            [
                'name' => 'Siti Rahmawati (PIC Instansi)',
                'email' => 'siti.pic@instansi.go.id',
                'password' => Hash::make('user1234'),
                'role' => 'user',
            ],
            [
                'name' => 'Andi Pratama (Konstituen)',
                'email' => 'andi.sec@perusahaan.co.id',
                'password' => Hash::make('user1234'),
                'role' => 'user',
            ],
        ];

        foreach ($demoUsers as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }

        // 2. PERSONEL TIM RADNET-CSIRT
        $members = [
            [
                'nama' => 'Darian Rizaludin',
                'inisial' => 'DR',
                'jabatan' => 'Koordinator & Pembina SOC RADNET-CSIRT',
                'foto_path' => null,
            ],
            [
                'nama' => 'Novi Mustar Prihadi',
                'inisial' => 'NM',
                'jabatan' => 'Anggota Tim RADNET-CSIRT',
                'foto_path' => 'img/photo_2026-11-26_19-37-22.jpg',
            ],
            [
                'nama' => 'Dika Antoni Putra',
                'inisial' => 'DA',
                'jabatan' => 'Anggota Tim RADNET-CSIRT',
                'foto_path' => 'img/photo_2026-11-26_19-37-19.jpg',
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['nama' => $member['nama']], $member);
        }

        // 3. PERINGATAN SIBER (CYBER ALERTS)
        $alerts = [
            [
                'tag' => 'CVE-2026-21904',
                'severity' => 'kritis',
                'judul' => 'Kerentanan Remote Code Execution (RCE) pada Layanan Web Gateway',
                'ringkasan' => 'Ditemukan celah eksekusi perintah jarak jauh tanpa autentikasi yang berpotensi dieksploitasi untuk penanaman web shell pada server publik.',
                'mitigasi' => 'Segera lakukan pembaruan patch keamanan ke versi terbaru, batasi akses port manajemen hanya dari IP internal SOC, dan audit log akses HTTP.',
                'gambar_url' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=640&q=75',
            ],
            [
                'tag' => 'RANSOMWARE-ID',
                'severity' => 'tinggi',
                'judul' => 'Kampanye Phishing Lampiran Arsip Berbahaya Menargetkan Instansi Daerah',
                'ringkasan' => 'Gelombang email penipuan menyamar sebagai surat pemberitahuan audit pajak dengan muatan skrip pengunduh ransomware.',
                'mitigasi' => 'Blokir ekstensi lampiran mencurigakan di email gateway, aktifkan MFA/2FA pada seluruh akun surat elektronik, dan pastikan backup offline terisolasi.',
                'gambar_url' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=640&q=75',
            ],
            [
                'tag' => 'DDOS-VOLUMETRIC',
                'severity' => 'sedang',
                'judul' => 'Peningkatan Anomali Trafik UDP Flood pada Infrastruktur DNS & Web',
                'ringkasan' => 'Terpantau lonjakan permintaan DNS amplification dan HTTP flood berskala menengah terhadap portal layanan publik.',
                'mitigasi' => 'Aktifkan rate limiting pada WAF/reverse proxy, tutup open resolver DNS, dan koordinasikan mitigasi scrubbing dengan SOC RADNET-CSIRT.',
                'gambar_url' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=640&q=75',
            ],
        ];

        foreach ($alerts as $alert) {
            CyberAlert::updateOrCreate(['tag' => $alert['tag']], $alert);
        }

        // 4. ARTIKEL EDUKASI & BERITA
        $articles = [
            [
                'kategori' => 'berita',
                'judul' => 'Pemprov Jawa Tengah dan BSSN Perkuat Kerja Sama Keamanan Siber',
                'ringkasan' => 'Pemerintah Provinsi Jawa Tengah dan Badan Siber dan Sandi Negara (BSSN) memperkuat kolaborasi untuk meningkatkan ketahanan keamanan siber di daerah.',
                'sumber' => 'ANTARA',
                'tanggal_publikasi' => '21 Agustus 2026',
                'link_sumber' => 'https://www.antaranews.com/berita/5706029/jateng-bssn-perkuat-kolaborasi-tingkatkan-keamanan-siber',
                'gambar_url' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=700&q=75',
            ],
            [
                'kategori' => 'edukasi',
                'judul' => 'Mengenal Bahaya Phishing dan Cara Mengenali Tautan Penipuan Online',
                'ringkasan' => 'Mengacu pada edukasi BSSN, phishing memakai tautan palsu yang meniru lembaga resmi. Kunci amannya adalah memverifikasi domain sebelum memasukkan kredensial.',
                'sumber' => 'RRI',
                'tanggal_publikasi' => '25 Juli 2026',
                'link_sumber' => 'https://rri.co.id/singaraja/iptek/2596583/mengenal-bahaya-phishing-dan-cara-mengenali-tautan-penipuan-online',
                'gambar_url' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=700&q=75',
            ],
            [
                'kategori' => 'panduan',
                'judul' => 'NIST SP 800-61 Rev. 3: Panduan Respons Insiden Keamanan Siber',
                'ringkasan' => 'Panduan komprehensif tahapan persiapan, deteksi, analisis, isolasi, eradikasi, dan pemulihan pasca-insiden selaras dengan Cybersecurity Framework 2.0.',
                'sumber' => 'NIST',
                'tanggal_publikasi' => 'April 2025',
                'link_sumber' => 'https://csrc.nist.gov/pubs/sp/800/61/r3/final',
                'gambar_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=700&q=75',
            ],
            [
                'kategori' => 'regulasi',
                'judul' => 'UU Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (PDP)',
                'ringkasan' => 'Mengatur hak pemilik data, kewajiban pengendali dan prosesor data, preservasi bukti, hingga kewajiban notifikasi 3x24 jam saat terjadi kegagalan pelindungan data.',
                'sumber' => 'JDIH BPK',
                'tanggal_publikasi' => '17 Oktober 2022',
                'link_sumber' => 'https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022',
                'gambar_url' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=700&q=75',
            ],
        ];

        foreach ($articles as $article) {
            EducationArticle::updateOrCreate(['judul' => $article['judul']], $article);
        }

        /// 5. DOKUMEN SOP PDF (OTOMATIS BUAT FILE PDF DUMMY AGAR BISA LANGSUNG DIUNDUH)
        Storage::disk('public')->makeDirectory('sop');
        $dummyPdfContent = "%PDF-1.4\n1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >>endobj\n4 0 obj<< /Length 68 >>stream\nBT /F1 14 Tf 72 720 Td (Dokumen Resmi SOP RADNET-CSIRT Surabaya) Tj ET\nendstream\nendobj\nxref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000198 00000 n \ntrailer<< /Size 5 /Root 1 0 R >>\nstartxref\n315\n%%EOF";

        $sops = [
            [
                'kode_sop' => 'SOP-01',
                'judul' => 'Triase & Eskalasi Insiden Siber',
                'deskripsi' => 'Prosedur klasifikasi tingkat kritikalitas insiden P1-P4 dan jalur eskalasi awal ke SOC Surabaya.',
                'file_path' => 'sop/sop-01-triase-insiden.pdf',
            ],
            [
                'kode_sop' => 'SOP-02',
                'judul' => 'Penanganan Malware & Ransomware',
                'deskripsi' => 'Langkah isolasi jaringan, pengamanan artefak memori/log, dan pemulihan cadangan terisolasi.',
                'file_path' => 'sop/sop-02-mitigasi-ransomware.pdf',
            ],
            [
                'kode_sop' => 'SOP-LAP-01',
                'judul' => 'Alur Pelaporan Insiden & Klasifikasi TLP',
                'deskripsi' => 'Panduan standar format laporan kronologi, IOC, serta penerapan label TLP:RED, TLP:AMBER, dan TLP:GREEN.',
                'file_path' => 'sop/sop-lap-01-alur-pelaporan.pdf',
            ],
            [
                'kode_sop' => 'SOP-LAP-02',
                'judul' => 'Preservasi Bukti Digital & Log Forensik',
                'deskripsi' => 'Standar pengamanan log server dan rantai bukti (chain of custody) sebelum proses pembersihan sistem.',
                'file_path' => 'sop/sop-lap-02-preservasi-log.pdf',
            ],
        ];

        foreach ($sops as $sop) {
            Storage::disk('public')->put($sop['file_path'], $dummyPdfContent);
            SopDocument::updateOrCreate(['kode_sop' => $sop['kode_sop']], $sop);
        }

        foreach ($sops as $sop) {
            Storage::disk('public')->put($sop['file_path'], $dummyPdfContent);
            SopDocument::updateOrCreate(['kode_sop' => $sop['kode_sop']], $sop);
        }

        // 6. TIKET LAPORAN INSIDEN AWAL (UNTUK DEMO DI PANEL ADMIN)
        $incidents = [
            [
                'ticket_code' => 'INC-20261213-001',
                'instansi' => 'Dinas Komunikasi dan Informatika Kota Surabaya',
                'tlp' => 'TLP:AMBER',
                'kritikalitas' => 'P1',
                'jenis_insiden' => 'Web defacement / pengambilalihan akun',
                'kronologi' => 'Terdeteksi perubahan halaman indeks pada subdomain layanan-publik pada pukul 08:15 WIB dari IP sumber 185.220.101.44. Server sementara sudah diisolasi.',
                'status' => 'Baru',
            ],
            [
                'ticket_code' => 'INC-20261213-002',
                'instansi' => 'PT Mitra Infrastruktur Digital',
                'tlp' => 'TLP:RED',
                'kritikalitas' => 'P2',
                'jenis_insiden' => 'Serangan DDoS',
                'kronologi' => 'Lonjakan trafik HTTP GET flood mencapai 12 Gbps ke gateway API utama sejak pukul 09:40 WIB. PIC Teknis: Andi (0812-3456-7890).',
                'status' => 'Ditangani',
            ],
        ];

        foreach ($incidents as $incident) {
            IncidentReport::updateOrCreate(['ticket_code' => $incident['ticket_code']], $incident);
        }

        // 7. THREAD FORUM LAPORAN (1 SUDAH DISETUJUI, 1 MENUNGGU MODERASI ADMIN)
        $threads = [
            [
                'nama' => 'Budi Santoso',
                'instansi' => 'Tim IT Pemprov',
                'email' => 'budi.it@jatimprov.go.id',
                'kategori' => 'Koordinasi & SOP (TLP:GREEN)',
                'judul' => 'Konfirmasi konfigurasi PGP Key untuk pengiriman log PCAP',
                'isi' => 'Halo tim SOC RADNET-CSIRT, kami ingin memastikan apakah enkripsi lampiran log analisis jaringan masih menggunakan Key ID 0x9B4F81C2 sebelum kami kirimkan.',
                'is_approved' => true,
            ],
            [
                'nama' => 'Siti Rahmawati',
                'instansi' => 'RSUD Daerah',
                'email' => 'siti.pic@instansi.go.id',
                'kategori' => 'Temuan Kerentanan / Web Shell (TLP:AMBER)',
                'judul' => 'Indikasi pemindaian port SSH berulang dari ASN luar negeri',
                'isi' => 'Log auth.log server kami mencatat ribuan percobaan brute-force SSH dalam 2 jam terakhir. Mohon arahan blokir blok IP terkait.',
                'is_approved' => false,
            ],
        ];

        foreach ($threads as $thread) {
            ForumThread::updateOrCreate(['judul' => $thread['judul']], $thread);
        }
    }
}
