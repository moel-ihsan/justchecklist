<p align="center">
  <a href="https://justchecklist.rf.gd/">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="assets/brand/logo/logo-full-dark.svg" />
      <source media="(prefers-color-scheme: light)" srcset="assets/brand/logo/logo-full-light.svg" />
      <img src="assets/brand/logo/logo-full-light.svg" alt="Logo JustCheckList" width="240" />
    </picture>
  </a>
</p>

# JustCheckList: Sistem Checklist Keberangkatan dan Kedatangan Kapal Perikanan

[![Live Demo](https://img.shields.io/badge/Live%20Demo-justchecklist.rf.gd-15803d?style=flat)](https://justchecklist.rf.gd/)
[![PHP](https://img.shields.io/badge/PHP-8.2-435d7d?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1-ee4323?style=flat&logo=codeigniter&logoColor=white)](https://codeigniter.com/)
[![Database](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-0f766e?style=flat&logo=mariadb&logoColor=white)](https://mariadb.org/)
[![License](https://img.shields.io/badge/License-MIT-15803d?style=flat)](license.txt)

**JustCheckList** adalah aplikasi web pencatatan kru, verifikasi keberangkatan, dan pemantauan ketepatan waktu kedatangan kapal perikanan di pelabuhan berbasis **CodeIgniter 3 (PHP)** dan **MySQL/MariaDB**.

---

## Peran Pengguna & Fitur Utama

### 1. Admin Pelabuhan (`role = 1`)
- **Dasbor Statistik:** Ringkasan total keberangkatan, jumlah nelayan binaan, total keterlambatan, grafik batang keberangkatan bulanan, grafik garis faktor keterlambatan (*cuaca buruk*, *hasil tangkapan belum mencapai target*, *kapal rusak*), serta tabel jadwal.
- **Manajemen Kapal Binaan:** Mengundang akun bos kapal/anggota berdasarkan nama (*Undang Anggota*), melihat profil kapal dan daftar ABK tiap kapal, serta menghapus relasi kapal dari pelabuhan.
- **Verifikasi Keberangkatan (Pesan Masuk):** Menerima notifikasi pengajuan keberangkatan berstatus *dalam proses*, memeriksa jadwal dan daftar ABK yang ikut, lalu menyetujui (*diterima*) atau menolak (*ditolak*).
- **Manajemen Profil:** Melihat dan memperbarui biodata, kata sandi, dan foto profil admin.

### 2. Anggota / Bos Kapal (`role = 2`)
- **Dasbor Statistik:** Ringkasan statistik pelayaran, jumlah nelayan kapal, grafik keberangkatan & keterlambatan, serta tabel jadwal.
- **Manajemen ABK/Kru Kapal:** Menambah, melihat detail, mengubah, menghapus data anggota kru, serta mencetak daftar anggota maupun profil individu.
- **Pengajuan Keberangkatan:** Mengisi jadwal keberangkatan & perkiraan tiba disertai daftar centang ABK yang ikut berlayar, lalu meninjau ringkasan di halaman pratinjau.
- **Konfirmasi Kedatangan:** Mengonfirmasi kedatangan tepat waktu (*Tepat Waktu*) atau melaporkan keterlambatan (*Terlambat*) beserta penyebabnya, serta menghapus pengajuan yang ditolak.
- **Riwayat Pelayaran & Profil:** Melihat seluruh riwayat pelayaran yang telah selesai serta mengelola profil akun kapal.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+ (kompatibel PHP 7.4 sampai 8.2), CodeIgniter 3.1.10 (dengan patch kompatibilitas PHP 8)
- **Basis Data:** MySQL / MariaDB (driver `mysqli`, mendukung TLS/SSL via variabel lingkungan)
- **Frontend:** HTML5 semantik, CSS3 Design System (variabel CSS, palet *Ink Light* + Slate-blue `#435d7d`, Sora & Source Sans 3, ikon garis SVG seragam), Bootstrap 4.3.1, jQuery 3.7.1, Chart.js 2.8.0, Bootstrap Datepicker
- **Kualitas Kode:** ESLint 9 + Prettier 3 (untuk JS/CSS kustom)

---

## Instalasi & Menjalankan Lokal

### Prasyarat
- PHP 7.4 atau PHP 8.x dengan ekstensi `mysqli`
- MySQL / MariaDB (mis. XAMPP atau Homebrew MariaDB)
- Node.js 18+ (opsional, hanya untuk menjalankan lint & format)

### Langkah Pemasangan
1. **Klon repositori:**
   ```bash
   git clone https://github.com/moel-ihsan/justchecklist.git
   cd justchecklist
   ```

2. **Buat basis data dan impor berkas SQL:**
   ```bash
   mysql -u root -e "CREATE DATABASE justchecklist;"
   mysql -u root justchecklist < justchecklist.sql
   ```

3. **Konfigurasi lingkungan (`.env`):**
   Salin `.env.example` menjadi `.env` lalu sesuaikan kredensial basis data lokal:
   ```bash
   cp .env.example .env
   ```
   Variabel utama di `.env`:
   - `CI_ENV=development`
   - `APP_URL=` *(opsional, otomatis terdeteksi jika dikosongkan)*
   - `APP_KEY=` *(string acak minimal 32 karakter untuk produksi)*
   - `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`
   - `DB_SSL=false` *(set `true` jika basis data cloud mewajibkan TLS)*

4. **Jalankan aplikasi secara lokal:**
   - **Cara 1: Server Bawaan PHP (paling cepat)**
     ```bash
     php -S 127.0.0.1:8080
     ```
     Lalu buka `http://127.0.0.1:8080/` di peramban. *(Catatan: jika routing tanpa `index.php` dibutuhkan di server bawaan PHP, gunakan Apache/XAMPP atau skrip router yang meneruskan permintaan non-berkas ke `index.php`.)*
   - **Cara 2: Apache / XAMPP**
     Letakkan atau tautkan folder repositori di `htdocs`, aktifkan `mod_rewrite`, lalu buka `http://localhost/justchecklist/`.

5. **Pemeriksaan Lint & Format (opsional, untuk pengembangan):**
   ```bash
   npm install
   npm run lint
   npm run format:check
   ```

---

## Akun Demo (Data Dummy)

Setelah mengimpor [justchecklist.sql](justchecklist.sql), akun berikut siap digunakan untuk menguji seluruh alur per peran:

| Peran | Nama | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin Pelabuhan** | Rahmat Hidayat | `admin@justchecklist.test` | `admin123` | PPS Kutaraja (Lampulo) (`#1`), memiliki 1 pengajuan menunggu verifikasi |
| **Anggota (Nakhoda)** | Fajar Pratama | `nakhoda@justchecklist.test` | `member123` | Kapal `#1`, memiliki 3 ABK dan jadwal lintas seluruh status |
| **Anggota (Belum Diundang)** | Teuku Reza | `reza@justchecklist.test` | `member123` | Kapal `#2`, siap diuji lewat fitur Undang Anggota pada akun Admin |

---

## Struktur Folder

```text
justchecklist/
├── index.php                     # Titik masuk CodeIgniter + pemuat .env
├── .htaccess                     # Aturan rewrite Apache + proteksi berkas sensitif
├── .env.example                  # Templat konfigurasi lingkungan
├── favicon.ico / favicon.svg     # Ikon tab peramban (adaptasi palet #435d7d + #ffc107)
├── site.webmanifest              # Manifes aplikasi web (PWA)
├── justchecklist.sql             # Skema & data awal MySQL/MariaDB
├── .github/
│   └── workflows/deploy.yml      # Otomatisasi deploy FTP ke InfinityFree (GitHub Actions)
├── package.json                  # Skrip ESLint & Prettier
├── docs/
│   ├── brand/                    # Panduan identitas logo (tidak diunggah ke hosting)
│   └── UX-RECOMMENDATIONS.md     # Rekomendasi peningkatan UI/UX visual
├── application/
│   ├── config/                   # Konfigurasi CI3 berbasis variabel lingkungan
│   ├── core/
│   │   └── MY_Controller.php     # Controller dasar (Auth Guard, Role Check, Unggah)
│   ├── controllers/              # Landing, Admin, Home, Member
│   ├── models/                   # User_model, Member_model, Keberangkatan_model
│   └── views/
│       ├── landingpage/          # Halaman utama, masuk, daftar admin & anggota
│       ├── admin/                # Dasbor, anggota, pesan masuk, detail pesan, profil
│       ├── member/               # Dasbor, ABK, berangkat, tiba, riwayat, cetak
│       └── templates/            # Header, footer, metadata brand, layout autentikasi
├── assets/
│   ├── brand/
│   │   ├── logo/                 # Logo vektor SVG adaptasi palet app (utama, ringkas, cetak)
│   │   └── icons/                # Favicon PNG, Apple Touch Icon, ikon PWA, kartu OG
│   ├── css/                      # style.css (desain sistem tunggal), bootstrap.min.css
│   ├── js/                       # app.js (ES6+), core/ (jQuery 3.7.1, Bootstrap 4), bootstrap-datepicker
│   ├── img/, foto/, profil/      # Aset foto latar & avatar pengguna
│   └── vendor/                   # Chart.min.js
└── system/                       # Inti framework CodeIgniter 3
```

---

## Keamanan & Praktik Modern
- **Proteksi Berbasis Peran:** Seluruh halaman Admin (`role = 1`) dan Anggota (`role = 2`) dilindungi pemeriksaan sesi dan peran.
- **Proteksi CSRF:** Aktif di seluruh formulir `POST` (`csrf_justchecklist`).
- **Mutasi Data via POST:** Penghapusan anggota, persetujuan/penolakan keberangkatan, dan konfirmasi tiba menggunakan metode `POST` (bukan `GET`).
- **Anti-IDOR & Query Builder:** Seluruh akses dan perubahan data memverifikasi kepemilikan terhadap pengguna yang sedang masuk menggunakan Query Builder.
- **Escaping Output:** Seluruh keluaran dinamis di view diamankan dengan `html_escape()`.

---

## Lisensi
Lisensi MIT. Lihat berkas [license.txt](license.txt).
