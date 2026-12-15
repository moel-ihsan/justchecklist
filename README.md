# JustCheckList

**JustCheckList** adalah aplikasi web pencatatan, verifikasi keberangkatan, dan pemantauan keterlambatan kapal nelayan di pelabuhan berbasis **CodeIgniter 3 (PHP)** dan **MySQL/MariaDB**.

- **Live Demo:** `[URL live demo akan diperbarui setelah deploy ke Render]`

---

## Peran Pengguna & Fitur Utama

### 1. Admin Pelabuhan (`role = 1`)
- **Dashboard Statistik:** Ringkasan total keberangkatan, jumlah nelayan binaan, total keterlambatan, grafik batang keberangkatan bulanan, grafik garis faktor keterlambatan (*cuaca buruk*, *hasil tangkapan belum mencapai target*, *kapal rusak*), serta tabel jadwal.
- **Manajemen Kapal Binaan:** Mengundang akun bos kapal/member berdasarkan nama (*Undang Anggota*), melihat profil kapal & daftar ABK tiap kapal, serta menghapus relasi kapal dari pelabuhan.
- **Verifikasi Keberangkatan (Pesan Masuk):** Menerima notifikasi pengajuan keberangkatan berstatus *dalam proses*, memeriksa jadwal dan daftar ABK yang ikut, lalu menyetujui (*diterima*) atau menolak (*ditolak*).
- **Manajemen Profil:** Melihat dan memperbarui biodata, password, dan foto profil admin.

### 2. Member / Bos Kapal (`role = 2`)
- **Dashboard Statistik:** Ringkasan statistik pelayaran, jumlah nelayan kapal, grafik keberangkatan & keterlambatan, serta tabel jadwal.
- **Manajemen ABK/Kru Kapal:** Menambah, melihat detail, mengedit, menghapus data anggota kru, serta mencetak daftar anggota maupun profil individu.
- **Pengajuan Keberangkatan:** Mengisi jadwal keberangkatan & perkiraan tiba disertai *checklist* ABK yang ikut berlayar, lalu melihat ringkasan di halaman preview.
- **Konfirmasi Kedatangan:** Mengonfirmasi kedatangan tepat waktu (*On Time*) atau melaporkan keterlambatan (*Terlambat*) beserta penyebabnya, serta menghapus pengajuan yang ditolak.
- **Riwayat Pelayaran & Profil:** Melihat seluruh riwayat pelayaran yang telah selesai serta mengelola profil akun kapal.

---

## Technology Stack

- **Backend:** PHP 8.2+ (kompatibel PHP 7.4–8.2), CodeIgniter 3.1.10 (dengan patch kompatibilitas PHP 8)
- **Database:** MySQL / MariaDB / TiDB Cloud (driver `mysqli`, mendukung TLS/SSL via environment variables)
- **Frontend:** HTML5 semantik, CSS3 (CSS Variables), Bootstrap 4.3.1, Now UI Kit 1.3.0, jQuery 3.7.1, Chart.js 2.8.0, Bootstrap Datepicker
- **Code Quality:** ESLint 9 + Prettier 3 (untuk custom JS/CSS)

---

## Instalasi & Menjalankan Lokal

### Prasyarat
- PHP 7.4 atau PHP 8.x dengan ekstensi `mysqli`
- MySQL / MariaDB (mis. XAMPP, Homebrew MariaDB, atau Docker)
- Node.js 18+ (opsional, hanya untuk menjalankan lint & format)

### Langkah Setup
1. **Clone repository:**
   ```bash
   git clone https://github.com/moel-ihsan/justchecklist.git
   cd justchecklist
   ```

2. **Buat database & import SQL dump:**
   ```bash
   mysql -u root -e "CREATE DATABASE justchecklist;"
   mysql -u root justchecklist < justchecklist.sql
   ```

3. **Konfigurasi environment:**
   Salin `.env.example` menjadi `.env` lalu sesuaikan kredensial database lokal:
   ```bash
   cp .env.example .env
   ```
   Variabel utama di `.env`:
   - `CI_ENV=development`
   - `APP_URL=` *(opsional — otomatis terdeteksi jika dikosongkan)*
   - `APP_KEY=` *(string acak minimal 32 karakter untuk production)*
   - `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`
   - `DB_SSL=false` *(set `true` untuk database cloud seperti TiDB Cloud Starter)*

4. **Jalankan aplikasi secara lokal:**
   - **Cara 1 — PHP Built-in Server (paling cepat):**
     ```bash
     php -S 127.0.0.1:8080
     ```
     Lalu buka `http://127.0.0.1:8080/` di browser. *(Catatan: jika routing tanpa `index.php` dibutuhkan di PHP built-in server, gunakan Apache/XAMPP atau router script yang meneruskan request non-file ke `index.php`.)*
   - **Cara 2 — Apache / XAMPP:**
     Letakkan atau symlink folder repo di `htdocs`, aktifkan `mod_rewrite`, lalu buka `http://localhost/justchecklist/`.

5. **Lint & Format (opsional, untuk pengembangan):**
   ```bash
   npm install
   npm run lint
   npm run format:check
   ```

---

## Struktur Folder

```text
justchecklist/
├── index.php                     # Entry point CodeIgniter + loader .env
├── .htaccess                     # Apache URL rewrite (clean URL)
├── .env.example                  # Template konfigurasi environment
├── justchecklist.sql             # Skema & seed data MySQL/MariaDB
├── Dockerfile                    # Image produksi PHP 8.2 + Apache (Render)
├── render.yaml                   # Blueprint deploy otomatis Render
├── package.json                  # Script ESLint & Prettier
├── docs/
│   └── UX-RECOMMENDATIONS.md     # Rekomendasi peningkatan UI/UX visual
├── application/
│   ├── config/                   # Konfigurasi CI3 berbasis environment variable
│   ├── core/
│   │   └── MY_Controller.php     # Base controller (Auth Guard, Role Check, Upload)
│   ├── controllers/              # Landing, Admin, Home, Member
│   ├── models/                   # User_model, Member_model, Keberangkatan_model
│   └── views/
│       ├── landingpage/          # Landing, login, signup admin & member
│       ├── admin/                # Halaman dashboard, anggota, inbox, pesan, profil
│       ├── member/               # Halaman dashboard, ABK, berangkat, tiba, riwayat, cetak
│       └── templates/            # Header, footer, auth layout, dashboard partial
├── assets/
│   ├── css/                      # style.css (CSS variables), grafik.css, profil.css, vendor CSS
│   ├── js/                       # app.js (ES6+), core/ (jQuery 3.7.1, Bootstrap 4), plugins/
│   ├── img/, foto/, profil/      # Aset gambar & avatar
│   └── vendor/                   # Chart.js & FontAwesome
└── system/                       # Core framework CodeIgniter 3
```

---

## Keamanan & Praktik Modern
- **Role-Based Auth Guard:** Seluruh halaman Admin (`role = 1`) dan Member (`role = 2`) dilindungi pemeriksaan sesi dan role.
- **CSRF Protection:** Aktif di seluruh form POST (`csrf_justchecklist`).
- **State Mutation via POST:** Penghapusan anggota, persetujuan/penolakan keberangkatan, dan konfirmasi tiba menggunakan metode `POST` (bukan `GET`).
- **Anti-IDOR & Parameterized Queries:** Seluruh akses dan mutasi data memverifikasi kepemilikan terhadap user yang sedang login menggunakan Query Builder.
- **Output Escaping:** Seluruh output dinamis di view di-escape menggunakan `html_escape()`.

---

## Lisensi
MIT License — lihat [license.txt](license.txt).
