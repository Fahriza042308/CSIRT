# RADNET-CSIRT Web Platform
**PT Radnet Digital Indonesia — SOC Surabaya**

Platform portal resmi dan sistem manajemen tanggap insiden siber (*Computer Security Incident Response Team*) berbasis **Laravel 13**. Aplikasi ini mengintegrasikan halaman informasi publik untuk konstituen dengan panel kendali admin SOC (*Security Operations Center*) untuk pengelolaan tiket insiden, moderasi forum, peringatan dini kerentanan, edukasi, dokumen SOP, dan personel tim.

---

## 1. Fitur Utama Aplikasi

### Halaman Publik & Konstituen
- **Beranda & Profil CSIRT (`/` & `/profile`):** Informasi operasional SOC Surabaya 24/7, cakupan konstituen sesuai standar RFC 2350, landasan regulasi (UU PDP No. 27/2022 & Perpres No. 82/2022), serta daftar personel inti tim RADNET-CSIRT secara dinamis.
- **Pelaporan Insiden Darurat (Modal Global):** Formulir pelaporan cepat dari seluruh halaman dengan klasifikasi *Traffic Light Protocol* (`TLP:RED`, `TLP:AMBER`, `TLP:GREEN`), tingkat kritikalitas (`P1–P3`), serta pembuatan nomor tiket otomatis (`INC-YYYYMMDD-XXX`).
- **Peringatan Siber (`/peringatan-siber`):** Buletin kerentanan dan ancaman siber aktif lengkap dengan filter tingkat keparahan, pencarian cepat, dan panduan mitigasi.
- **Edukasi & Media (`/edukasi`):** Katalog berita, panduan teknis, regulasi nasional, kamus istilah siber, FAQ, serta unduhan dokumen PDF SOP resmi.
- **Hubungi Kami & Forum Laporan (`/hubungi-kami`):** Kanal koordinasi terenkripsi (PGP Key `0x9B4F81C2`), papan diskusi/laporan konstituen, dan unduhan SOP pelaporan.

### Panel Admin SOC (`/admin/*`)
- **Proteksi Hak Akses (RBAC):** Dilindungi oleh middleware `EnsureUserIsAdmin`—pengguna yang belum login atau berstatus `user` biasa otomatis ditolak (`403 Forbidden`).
- **Dashboard Monitoring (`/admin/dashboard`):** Ringkasan statistik tiket insiden masuk, laporan berstatus baru, serta aktivitas operasional.
- **Manajemen Tiket Insiden (`/admin/incidents`):** Pemantauan detail kronologi insiden dan pembaruan status penanganan (`Baru`, `Ditangani`, `Selesai`).
- **Moderasi Forum (`/admin/forum`):** Persetujuan (*approve*) atau penghapusan thread laporan konstituen sebelum tampil di halaman publik.
- **CRUD Konten & Dokumen:** Pengelolaan penuh (*Tambah, Edit, Hapus*) untuk **Peringatan Siber**, **Artikel Edukasi**, **Unggah PDF SOP**, dan **Personel Tim CSIRT** (termasuk unggah foto profil).

---

## 2. Desain Struktur Database

Aplikasi menggunakan **7 tabel utama** yang dikelola melalui Laravel Migrations:

| Nama Tabel | Deskripsi & Kolom Utama |
| :--- | :--- |
| `users` | Menyimpan data akun pengguna, kata sandi terenkripsi (`hashed`), dan kolom `role` (`admin` / `user`) untuk kontrol akses. |
| `incident_reports` | Menyimpan tiket laporan insiden darurat (`ticket_code`, `instansi`, `tlp`, `kritikalitas`, `jenis_insiden`, `kronologi`, `status`). |
| `forum_threads` | Menyimpan kiriman diskusi/laporan publik (`nama`, `instansi`, `email`, `kategori`, `judul`, `isi`, `is_approved`). |
| `cyber_alerts` | Menyimpan buletin peringatan siber (`tag`, `severity`, `judul`, `ringkasan`, `mitigasi`, `gambar_url`). |
| `education_articles` | Menyimpan referensi berita & edukasi (`kategori`, `judul`, `ringkasan`, `sumber`, `tanggal_publikasi`, `link_sumber`, `gambar_url`). |
| `sop_documents` | Menyimpan arsip dokumen SOP PDF (`kode_sop`, `judul`, `deskripsi`, `kategori`, `file_path`). |
| `team_members` | Menyimpan data personel tim SOC (`nama`, `inisial`, `jabatan`, `foto_path`). |

---

## 3. Persyaratan Sistem

- **Sistem Operasi Server:** Debian 13 (Trixie)
- **PHP:** Versi 8.2 atau lebih baru / PHP 8.4 (ekstensi `php-fpm`, `php-mysql`, `php-mbstring`, `php-xml`, `php-curl`, `php-zip`, `php-gd`).
- **Composer:** Versi 2.x.
- **Database:** MariaDB / MySQL Server.
- **Web Server:** Caddy Web Server (dengan `php_fastcgi` melalui socket PHP-FPM).

---

## 4. Cara Instalasi & Deployment ke Debian 13 + Caddy

### A. Transfer Proyek dari Mesin Lokal ke Server Debian 13
Kirim direktori proyek `CSIRT-TUGAS` ke server Debian melalui SSH (`scp` atau `rsync`):
```bash
scp -P 2222 -r /home/fahriza/CSIRT-TUGAS fahriza@localhost:/tmp/
