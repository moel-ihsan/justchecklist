# Rekomendasi Peningkatan UI/UX (Belum Diterapkan)

Dokumen ini berisi temuan UI/UX yang **membutuhkan perubahan visual** (warna, kontras, layout, atau teks tampil) sehingga **sengaja tidak diterapkan** selama refactor agar desain asli tetap 100% identik sesuai aturan proyek.

---

## 1. Kontras Warna (WCAG AA)

1. **Tagline & Footer di Halaman Publik (`landing`, `login`, `signup_admin`, `signup_member`)**
   - **Temuan:** Teks `"Let's check your list today"` dan teks copyright di atas latar belakang foto gelap memiliki rasio kontras rendah terhadap area terang/sedang pada gambar latar.
   - **Saran:** Naikkan opasitas warna teks (mis. `rgba(255, 255, 255, 0.9)`) atau perkuat overlay gelap pada `.page-header:before`.

2. **Placeholder Input di Halaman Auth (`login`, `signup_admin`, `signup_member`)**
   - **Temuan:** Input transparan dengan placeholder abu-abu terang di atas latar foto dapat sulit dibaca pada layar dengan kecerahan rendah.
   - **Saran:** Naikkan sedikit latar `rgba(255, 255, 255, 0.18)` pada `.form-control` di halaman login/signup agar batas kolom input lebih jelas.

3. **Datepicker di Form Keberangkatan (`/home/berangkat`)**
   - **Temuan:** Atribut `data-datepicker-color="primary"` membuat popup kalender berwarna oranye terang (`#f96332`) dengan teks putih/oranye yang memiliki kontras rendah saat hover/aktif, serta posisi popup kadang menutupi judul form.
   - **Saran:** Pertimbangkan mengganti tema datepicker ke latar putih berbatas jelas atau memperjelas warna teks hari aktif & hover.

4. **Teks Peringatan Modal Hapus (`text-warning`)**
   - **Temuan:** Kalimat *"Keputusan tidak dapat diulang."* menggunakan warna kuning muda (`#ffb236`) di atas latar putih yang kontrasnya di bawah 4.5:1.
   - **Saran:** Gunakan warna amber lebih gelap (mis. `#b7791f`) atau `text-danger` untuk pesan destruktif.

---

## 2. Navigasi & Responsivitas Mobile

1. **Off-Canvas Drawer Navbar (Now UI Kit)**
   - **Temuan:** Pada layar mobile (`<= 991px`), pola drawer off-canvas Now UI Kit menggeser seluruh halaman ke kiri saat menu terbuka, dan jika ukuran layar diubah dinamis dari desktop ke mobile, drawer kadang tertinggal terbuka menutupi sebagian konten.
   - **Saran:** Pertimbangkan dropdown collapse vertikal standar Bootstrap di bawah navbar untuk pengalaman mobile yang lebih stabil.

2. **Padding Container di Layar Sempit (`390px`)**
   - **Temuan:** Kelas `p-5` / `pl-5 pr-5` pada `.container-fluid` memberi jarak 48px di kiri dan kanan, sehingga ruang konten efektif di HP 390px hanya tersisa ~294px (membuat kartu statistik & grafik terlihat sempit).
   - **Saran:** Ganti menjadi padding responsif seperti `px-3 px-md-5` jika perubahan spacing diperbolehkan.

---

## 3. Kejelasan Alur & Feedback Pengguna

1. **Alur Setelah Submit Form Keberangkatan (`/home/berangkat` → `/home/preview`)**
   - **Temuan:** Saat user menekan *Submit* di `/home/berangkat`, data keberangkatan sebenarnya **sudah tersimpan ke database** sebelum tampil halaman `/home/preview`, lalu tombol *"Ajukan"* di halaman preview hanya mengarahkan kembali ke `/home`.
   - **Saran:** Jadikan halaman preview sebagai konfirmasi *sebelum* menyimpan ke DB, atau ubah label tombol di preview menjadi *"Kembali ke Beranda"* dengan banner status *"Pengajuan berhasil dikirim, menunggu konfirmasi admin."*

2. **Konsistensi Bahasa & Label**
   - **Temuan:**
     - Pada grafik batang `KEBERANGKATAN`, nama bulan di database `nelayan_berlayar` campur bahasa Inggris & Indonesia (`January`, `February`, `maret`, `April`, ...), serta judul grafik masih menyebut tahun statis `"tahun 2019"`.
     - Beberapa judul halaman masih berbahasa Inggris (`My Profile`, `Edit Profile`, `HISTORY JADWAL`, `Check`, `Close`) bercampur dengan bahasa Indonesia.
   - **Saran:** Seragamkan seluruh label ke bahasa Indonesia dan tampilkan tahun dinamis sesuai data di database.

3. **Aset Gambar Eksternal (Pexels)**
   - **Temuan:** Kelas `.bg-schedule-image` dan `.bg-preview-image` memuat foto langsung dari URL eksternal `images.pexels.com`. Jika URL eksternal suatu saat dihapus atau diblokir jaringan lokal, panel kiri form akan menjadi kosong.
   - **Saran:** Unduh dan simpan kedua gambar tersebut secara lokal di `assets/img/` (dengan memperhatikan lisensi) agar aplikasi 100% mandiri.

4. **Indikator Loading & Feedback Upload Foto**
   - **Temuan:** Input `custom-file-input` pada Edit Profil dan Tambah Anggota tidak menampilkan nama file atau pratinjau gambar secara langsung setelah user memilih foto baru.
   - **Saran:** Tambahkan preview avatar instan (`FileReader` / `URL.createObjectURL`) dan status tombol *disabled* ("Menyimpan...") saat form sedang disubmit untuk mencegah double-submit.
