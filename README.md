# Website Sistem Pakar Identifikasi Awal Penyakit Kulit — Forward Chaining

Sistem Pakar berbasis web untuk membantu pengguna mengidentifikasi **indikasi awal kemungkinan penyakit kulit** dengan memilih kombinasi gejala yang dialami. Mesin inferensi mengevaluasi fakta gejala terhadap aturan deterministik **IF–AND–THEN** secara deterministik menggunakan metode **Forward Chaining** (Rule-Based Reasoning).

> **PENTING — POSISI PRODUK DAN KESELAMATAN MEDIS:**  
> Aplikasi ini menghasilkan **indikasi awal berbasis penalaran aturan**, bukan diagnosis medis definitif. Sistem ini bukan pengganti pemeriksaan tenaga kesehatan dan tidak memberikan resep atau dosis obat. Informasi penanganan awal hanya dipublikasikan setelah divalidasi oleh tenaga medis yang berwenang.

---

## 1. Sumber Ilmiah & Basis Pengetahuan

Basis pengetahuan sistem pakar ini diimplementasikan secara baku tanpa modifikasi dari penelitian:
- **Penulis:** Ni Wayan Priscila Yuni Praditya, Evi Purnamasari, Ricky Maulana Fajri (2025)
- **Judul:** *“Perancangan Sistem Pakar Diagnosis Penyakit Kulit Dengan Menggunakan Algoritma Forward Chaining”*
- **Publikasi:** *Jurnal Ilmiah Informatika Global*, Vol. 16 No. 1, April 2025, hlm. 50–56.

### Data Baseline Baku:
- **5 Penyakit (P01–P05):**
  1. `P01`: Cacar
  2. `P02`: Kudis
  3. `P03`: Panu
  4. `P04`: Kutu air
  5. `P05`: Bisul
- **19 Gejala (G20–G38):**
  - `G20`: Muncul bentol besar dan keras
  - `G21`: Terasa sangat gatal di malam hari
  - `G22`: Terasa demam dan pusing
  - `G23`: Muncul bercak putih di area kulit
  - `G24`: Adanya kerak tebal pada kulit
  - `G25`: Terasa sakit saat tersenggol
  - `G26`: Terjadi perubahan pada tekstur kulit
  - `G27`: Muncul bentol kecil berisi cairan
  - `G28`: Terasa sangat gatal dan perih
  - `G29`: Terasa sangat gatal di sela-sela kaki
  - `G30`: Terbentuk titik putih di bagian puncak benjolan
  - `G31`: Adanya luka akibat tergaruk
  - `G32`: Terasa nyeri
  - `G33`: Muncul bercak dengan garis tepi yang tegas
  - `G34`: Kulit kering, pecah-pecah dan terasa gatal
  - `G35`: Berwarna kemerahan dan hangat saat tersentuh
  - `G36`: Terjadi perubahan warna kulit (menjadi gelap/terang)
  - `G37`: Nafsu makan berkurang
  - `G38`: Kuku kaki berubah warna, tebal, dan rapuh
- **5 Aturan IF-AND-THEN (R01–R05):**
  - `R01` (Cacar): `G22 AND G27 AND G32 AND G37`
  - `R02` (Kudis): `G21 AND G26 AND G24 AND G31 AND G36`
  - `R03` (Panu): `G23 AND G28 AND G33`
  - `R04` (Kutu air): `G29 AND G34 AND G38`
  - `R05` (Bisul): `G20 AND G25 AND G30 AND G35`

---

## 2. Stack Teknologi

- **Backend:** Laravel 13.43.0, PHP 8.3+ (diuji pada PHP 8.5.6)
- **Frontend:** Laravel Blade Server-Rendered + Livewire 4.x
- **Styling:** Tailwind CSS 4.x (Tema: *Modern Medical Clean*)
- **Asset Bundling:** Vite + `@tailwindcss/vite`
- **Database:** MySQL (`DB_CONNECTION=mysql`)
- **Autentikasi:** Session-based Laravel Auth, 2 Role (`USER` & `ADMIN_PAKAR`), CSRF protection, object-level authorization via `DiagnosisPolicy`
- **Testing:** PHPUnit / Laravel Feature & Unit Tests (29 automated test cases passing)

---

## 3. Struktur 13 Halaman Utama

| No. | URL | Halaman | Hak Akses | Keterangan |
|---|---|---|---|---|
| 1 | `/` | Beranda | Publik | Pengenalan sistem, cara kerja 3 langkah, banner keselamatan medis |
| 2 | `/penyakit` | Informasi Penyakit | Publik | Kartu 5 penyakit, relasi gejala jurnal, status panduan medis |
| 3 | `/register` | Registrasi | Guest | Form pendaftaran akun publik (selalu menghasilkan role `USER`) |
| 4 | `/login` | Login | Guest | Form masuk akun dengan pembatasan percobaan (rate limiting) |
| 5 | `/diagnosis` | Form Diagnosis | `USER` | Checklist 19 gejala (Livewire), pencarian, counter, validasi server |
| 6 | `/diagnosis/{id}/hasil` | Hasil Diagnosis | `USER` (Pemilik) | Status `MATCH_SINGLE`, `MATCH_MULTIPLE`, atau `NO_MATCH`, transparansi inferensi, panduan terbit |
| 7 | `/riwayat` | Riwayat Diagnosis | `USER` | Daftar konsultasi sebelumnya, filter tanggal/status, hapus riwayat |
| 8 | `/admin` | Dashboard Admin | `ADMIN_PAKAR` | Statistik inferensi anonim, status validasi klinis, baseline status |
| 9 | `/admin/penyakit` | Data Penyakit | `ADMIN_PAKAR` | 5 penyakit baseline jurnal (read-only / terkunci) |
| 10 | `/admin/gejala` | Data Gejala | `ADMIN_PAKAR` | 19 gejala G20–G38 (read-only / terkunci) |
| 11 | `/admin/aturan` | Basis Aturan | `ADMIN_PAKAR` | 5 aturan logika IF-AND-THEN (read-only / terkunci) |
| 12 | `/admin/diagnosis` | Data Diagnosis | `ADMIN_PAKAR` | Log agregat anonim tanpa kebocoran data pribadi pasien |
| 13 | `/admin/penanganan` | Solusi Penanganan | `ADMIN_PAKAR` | Workflow draf, pengajuan telaah, pencatatan persetujuan dokter, dan publikasi |

---

## 4. Panduan Instalasi dan Menjalankan Aplikasi

### 4.1 Prasyarat
- PHP >= 8.3 dengan ekstensi PDO MySQL, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON.
- Composer >= 2.x
- Node.js >= 20.x & NPM >= 10.x
- MySQL Server (misalnya melalui Laragon / XAMPP) pada port 3306

### 4.2 Langkah Instalasi

1. **Konfigurasi Lingkungan (`.env`):**
   Pastikan berkas `.env` telah disesuaikan:
   ```dotenv
   APP_NAME="Sistem Pakar Penyakit Kulit"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistem_pakar_kulit
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=database
   ```

2. **Jalankan Migrasi Database:**
   ```bash
   php artisan migrate
   ```

3. **Isi Basis Pengetahuan Baku Jurnal (Seeder Idempotent):**
   ```bash
   php artisan seed:journal-baseline
   ```
   *Perintah ini akan memastikan tepat 5 penyakit, 19 gejala, 5 aturan, dan 19 relasi rule-conditions terdaftar di database.*

4. **Buat Akun Admin / Pakar Medis:**
   Karena registrasi publik hanya menghasilkan akun role `USER`, akun `ADMIN_PAKAR` diprovisi secara aman melalui command:
   ```bash
   php artisan user:create-admin admin@dermacare.test --name="dr. Admin Pakar Medis" --password="PasswordKuat123!"
   ```

5. **Kompilasi Aset Frontend:**
   ```bash
   npm run build
   ```

6. **Jalankan Server Pengembangan:**
   Di terminal 1 (Laravel Artisan):
   ```bash
   php artisan serve
   ```
   Di terminal 2 (Vite Development - opsional jika ingin hot reload):
   ```bash
   npm run dev
   ```

7. Buka browser pada alamat `http://localhost:8000`.

---

## 5. Menjalankan Pengujian Otomatis

Aplikasi dilengkapi dengan 29 skenario pengujian otomatis yang mencakup Unit Test mesin inferensi (FC-01 sampai FC-12) dan Feature Test (Autentikasi, Otorisasi, Alur Diagnosis, dan Tata Kelola Solusi Penanganan):

```bash
php artisan test
```

### Ringkasan Skenario Uji:
- **Unit/ForwardChainingEngineTest (12 test):**
  - FC-01 s/d FC-05: Kecocokan tunggal deterministik R01–R05.
  - FC-06 & FC-09: Evaluasi parsial/tidak lengkap menghasilkan `NO_MATCH` tanpa perkiraan persentase.
  - FC-07: Gejala tambahan tidak membatalkan aturan yang lengkap.
  - FC-08: Gejala yang melengkapi dua aturan menghasilkan `MATCH_MULTIPLE`.
  - FC-10 & FC-11: Validasi input kosong dan normalisasi gejala.
  - FC-12: Normalisasi gejala duplikat.
- **Feature/AuthenticationTest (3 test):**
  - Tamu diarahkan ke login saat mengakses rute terlindungi.
  - Payload registrasi manipulatif tidak dapat memberikan hak akses admin.
  - Rate limiting aktif saat terjadi kegagalan login berulang.
- **Feature/AuthorizationTest (4 test):**
  - Pengguna biasa dilarang membuka `/admin` (403 Forbidden).
  - Admin/Pakar dapat membuka panel dashboard.
  - Pengguna dilarang melihat hasil diagnosis milik akun lain (Object-Level Authorization).
  - Pembuatan akun admin melalui command artisan.
- **Feature/DiagnosisFlowTest (5 test):**
  - Alur lengkap konsultasi gejala hingga tampil hasil.
  - Konsistensi snapshot hasil dan versi basis pengetahuan.
  - Kondisi `NO_MATCH` tidak menampilkan penyakit atau panduan palsu.
  - Idempotency token mencegah duplikasi rekaman saat klik ganda.
- **Feature/CareGuidePublishingTest (4 test):**
  - Draf panduan dan panduan yang belum terbit tidak pernah tampil ke pengguna umum.
  - Publikasi ditolak jika belum memiliki bukti telaah dan kredensial tenaga medis.
  - Panduan yang telah `PUBLISHED` tampil secara lengkap dengan informasi reviewer dan sumber ilmiah.

---

## 6. Lisensi dan Catatan Hukum

Hak cipta kode aplikasi &copy; 2026. Implementasi sistem pakar ini ditujukan untuk tujuan penelitian, edukasi, dan identifikasi awal.
