# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Website Sistem Pakar Identifikasi Awal Penyakit Kulit — Forward Chaining

| Atribut | Detail |
|---|---|
| Versi | **2.0 FINAL — stack teknologi sudah ditetapkan** |
| Tanggal | 20 November 2026 |
| Status | **Spesifikasi final implementasi untuk Codex**; isi panduan medis tetap **menunggu validasi klinis** |
| Nama kerja | Sistem Pakar Penyakit Kulit |
| Platform | Website responsif (desktop, tablet, mobile), **memakai folder Laravel yang sudah dimiliki pengguna** |
| Metode | Forward Chaining + Rule Based Reasoning (RBR) |
| Stack final | Laravel **13.43.0**, PHP **8.3+**, Blade, Livewire **4.x**, Tailwind CSS **4.x**, Vite, MySQL |
| Status proyek | **Existing Laravel project**; sudah ada `artisan` dan `composer.json`; **JANGAN buat aplikasi Laravel baru** |
| Aktor aplikasi | Pengguna dan Admin/Pakar (2 role) |
| Halaman utama | 13 halaman |
| Sumber basis pengetahuan | Ni Wayan Priscila Yuni Praditya, Evi Purnamasari, Ricky Maulana Fajri, “Perancangan Sistem Pakar Diagnosis Penyakit Kulit Dengan Menggunakan Algoritma Forward Chaining,” *Jurnal Ilmiah Informatika Global*, Vol. 16 No. 1, April 2025, hlm. 50–56 |

> **Posisi produk dan keselamatan**: Aplikasi menghasilkan **indikasi awal berbasis aturan**, bukan diagnosis medis yang pasti. Jangan gunakan sebagai pengganti pemeriksaan tenaga kesehatan. Tidak ada pemberian resep, dosis obat, perhitungan probabilitas penyakit, atau klaim akurasi tanpa data pengujian klinis. Informasi penanganan awal hanya boleh dipublikasikan setelah divalidasi oleh tenaga medis yang kompeten.

---

## 0. Keputusan teknis final dan instruksi pembatas bagi Codex

**Keputusan ini sudah disetujui pemilik proyek dan bersifat wajib, bukan daftar opsi.**

| Lapisan | Keputusan final | Catatan implementasi |
|---|---|---|
| Proyek | **Gunakan Laravel yang SUDAH ADA** | Folder lokal sudah memiliki `artisan` dan `composer.json`; periksa isinya terlebih dahulu. |
| Laravel | **13.43.0** | Target versi proyek yang dilaporkan pengguna. Jangan jalankan upgrade/downgrade otomatis. |
| Runtime PHP | **PHP >=8.3** | Cek `php -v`, ekstensi PHP, dan constraint di Composer. |
| Backend | **PHP + Laravel MVC / Service Layer** | Engine inferensi dipisahkan dalam service PHP, bukan di view. |
| Frontend | **Blade** | Layout publik, pengguna, dan admin menggunakan Blade. |
| Interaktivitas | **Livewire 4.x** | Komponen interaktif untuk diagnosis, filter riwayat, dan CRUD; jangan gunakan React/Vue/Inertia. |
| Styling | **Tailwind CSS 4.x** | Gunakan token desain Modern Medical Clean; jangan mencampur Bootstrap sebagai framework UI kedua. |
| Aset frontend | **Vite + plugin Laravel** | Pertahankan konfigurasi yang sudah ada, sesuaikan agar CSS/JS dibangun melalui Vite. |
| Database | **MySQL** | Bukan SQLite untuk environment target; `DB_CONNECTION=mysql`. |
| Autentikasi | **Laravel session-based authentication** | Satu tabel `users`, dua role, middleware `auth`, policies/role middleware, CSRF. |
| Testing | **PHPUnit / Laravel Feature & Unit Tests** | Gunakan runner yang sudah ada dalam proyek; tambah test engine, akses, dan validasi publikasi. |
| Paket tambahan | **Minimal dan kompatibel** | Cek `composer.json`, `composer.lock`, `package.json`, dan lockfile NPM sebelum instalasi. |

**Instruksi larangan:** Jangan jalankan `laravel new`, `composer create-project`, membuat ulang folder Laravel, mengganti framework, menginisialisasi starter kit baru di atas file yang ada, menghapus file pengguna, atau mengubah konfigurasi/data produksi secara destruktif. Jangan berasumsi paket Livewire/Tailwind/bentuk auth tertentu sudah ada sampai struktur proyek benar-benar diperiksa.

**Bukti kompatibilitas:** dokumentasi Laravel 13 menyebut PHP 8.3+; Laravel 13 memiliki starter kit berbasis Livewire 4 dan Tailwind, sedangkan asset bundling menggunakan Vite. Referensi resmi ada pada §25. Ini **tidak** berarti starter kit wajib diinstal ulang.

---

## 1. Ringkasan eksekutif

Bangun website sistem pakar untuk membantu pengguna yang sudah mempunyai akun mengidentifikasi **kemungkinan** jenis penyakit kulit dengan memilih gejala yang dialami. Mesin inferensi mencocokkan gejala terhadap lima aturan **IF–AND–THEN** dari jurnal sumber. Hasilnya menampilkan indikasi penyakit, alasan kecocokan, dan panduan penanganan awal yang telah mendapat persetujuan pakar, serta menyimpan riwayat untuk akun pengguna.

Pengembangan terhadap jurnal mencakup desain UI/UX baru, dashboard admin, modul pengelolaan basis pengetahuan, riwayat diagnosis, sumber medis, dan sistem persetujuan konten penanganan. **Data dasar dan aturan diagnosis versi awal tidak boleh dimodifikasi dari isi jurnal.**

## 2. Dasar penelitian, batasan, dan ketertelusuran

### 2.1 Yang diambil langsung dari jurnal

- Metode penalaran **Forward Chaining** dengan pendekatan **Rule Based Reasoning** (RBR).
- **5 penyakit** dengan nomor asli 1–5: cacar, kudis, panu, kutu air, bisul.
- **19 gejala**, bernomor asli 20–38.
- **5 aturan** yang menghubungkan kombinasi gejala menggunakan logika AND.
- Konsep input gejala → pencocokan aturan → hasil diagnosis.
- Registrasi, login, pemilihan gejala, dan hasil diagnosis sebagai fungsi aplikasi.

Sumber bagian data: halaman 52 (Tabel 1 dan Tabel 2), halaman 53 (Tabel 3), serta halaman 54–55 (tampilan dan pengujian).

### 2.2 Keputusan baru untuk aplikasi ini

- Dua **role akun**: `USER` dan `ADMIN_PAKAR`. Jurnal menunjukkan aktor User dan Pakar pada diagram konteks, tetapi **tidak mendokumentasikan sistem login dan dashboard admin/pakar yang lengkap**; role gabungan Admin/Pakar adalah desain baru.
- **13 halaman utama**, termasuk dashboard admin, informasi penyakit, dan riwayat diagnosis.
- **Panduan penanganan awal** yang ditautkan ke penyakit, diambil dari referensi medis eksternal, lalu ditinjau oleh tenaga medis.
- Pengendalian revisi basis pengetahuan, audit log, keamanan, dan perlindungan data pengguna.
- Penyajian hasil sebagai **indikasi**, dengan kondisi cocok tunggal, beberapa cocok, dan tidak ada cocok.

### 2.3 Batas yang harus dijaga

- Tidak mengubah nama, nomor, atau kombinasi gejala/penyakit dari jurnal pada **versi seed asli**.
- Jangan menganggap istilah penyakit **“cacar”** pasti berarti **cacar air/varisela** tanpa verifikasi pakar; nama dalam jurnal tetap “Cacar”.
- Jangan menganggap gejala dan relasi pada jurnal telah tervalidasi klinis hanya karena tercantum di publikasi. Contoh yang perlu ditinjau pakar: kode G38 tentang kuku kaki pada rule “Kutu air”.
- Jangan menampilkan bobot, persentase keyakinan, atau skor probabilitas hasil diagnosis. Jurnal tidak menyediakan bobot tersebut.
- Jangan menyatakan bahwa empat pengujian Black Box di jurnal adalah bukti akurasi medis 100%.

## 3. Tujuan dan indikator keberhasilan

### Tujuan produk

1. Pengguna dapat registrasi/login dan menjalankan identifikasi dengan mudah.
2. Algoritma menerapkan **secara deterministik** lima aturan sesuai jurnal.
3. Hasil memberikan penjelasan transparan tentang gejala yang cocok dan keterbatasannya.
4. Panduan penanganan awal dapat dikelola dan dipublikasikan secara bertanggung jawab.
5. Admin dapat memantau fungsi aplikasi dan mengelola data tanpa merusak baseline penelitian.
6. Pengalaman mobile dan desktop konsisten dan dapat diakses.

### Kriteria keberhasilan rilis pertama

- Kelima aturan lolos seluruh pengujian otomatis dengan hasil tepat.
- Semua 19 gejala dan 5 penyakit identik dengan seed jurnal yang disimpan sebagai baseline.
- Registrasi, login, otorisasi, diagnosis, hasil, riwayat, dan modul admin lulus pengujian fungsional.
- Tidak ada akun biasa yang dapat membuka endpoint admin atau riwayat milik pengguna lain.
- Tidak ada panduan penanganan medis yang dipublikasikan dalam status draf/belum tervalidasi.
- Aplikasi berfungsi pada viewport mobile dan desktop, tanpa overflow horizontal untuk tugas inti.

## 4. Target pengguna, role, dan hak akses

### 4.1 Role 1 — Pengguna (`USER`)

- Registrasi dan login sebelum membuka formulir diagnosis.
- Mengakses beranda dan informasi penyakit.
- Memilih satu atau lebih gejala, memproses diagnosis, dan melihat hasilnya.
- Melihat indikasi yang cocok, daftar gejala terpilih, referensi/panduan yang telah dipublikasikan, dan peringatan medis.
- Melihat detail riwayat diagnosis miliknya, serta menghapus riwayatnya sesuai kebijakan retensi yang ditetapkan.
- Mengelola profil minimal, mengganti kata sandi, dan logout.
- Tidak bisa mengakses fungsi CRUD basis pengetahuan atau data pengguna lain.

### 4.2 Role 2 — Admin/Pakar (`ADMIN_PAKAR`)

- Login dengan akun yang dibuat melalui jalur aman; **tidak ada registrasi publik untuk admin**.
- Mengakses dashboard dan statistik penggunaan.
- Melihat data lima penyakit, 19 gejala, dan lima aturan; mode awal **read-only/terkunci** untuk baseline jurnal.
- Mengusulkan revisi data pada **versi baru** dengan alasan dan jejak audit; baseline tidak ditimpa.
- Membuat dan mengedit draf panduan penanganan serta melampirkan sumber medis dan bukti persetujuan tenaga medis.
- Mempublikasikan panduan **hanya jika** identitas reviewer medis, tanggal persetujuan, dan bukti validasi sudah tercatat; pengelola biasa tidak boleh menyatakan dirinya memvalidasi isi klinis tanpa kewenangan.
- Melihat agregat diagnosis anonim. Akses ke data identitas dan detail personal harus dibatasi pada kebutuhan yang sah dan diaudit.

> **Dua role aplikasi tidak berarti semua admin adalah dokter.** “Pakar” adalah tanggung jawab validasi pengetahuan medis yang harus dapat dibuktikan. Untuk MVP, pemeriksaan dan persetujuan klinis dapat dilakukan **di luar sistem** oleh tenaga medis, lalu bukti ditautkan oleh admin. Tidak perlu membuat role ketiga.

### 4.3 Matriks izin ringkas

| Aktivitas | USER | ADMIN_PAKAR |
|---|---|---|
| Registrasi publik | Ya | Tidak |
| Login | Ya | Ya |
| Diagnosis | Ya | Tidak wajib; admin tidak memakai akun user untuk menguji pasien |
| Melihat riwayat pribadi | Ya | Tidak |
| Melihat agregat hasil | Tidak | Ya, anonim |
| Melihat penyakit/gejala/rule | Ya, informasi yang dipublikasikan | Ya |
| Mengedit baseline jurnal | Tidak | Tidak — hanya salinan versi baru |
| Mengelola draf penanganan | Tidak | Ya |
| Menyetujui konten medis tanpa bukti verifikasi | Tidak | Tidak |

## 5. Ruang lingkup

### Termasuk (MVP)

- 4 halaman publik: Beranda, Informasi Penyakit, Registrasi, Login.
- 3 halaman pengguna: Diagnosis, Hasil Diagnosis, Riwayat Diagnosis.
- 6 halaman admin: Dashboard, Data Penyakit, Data Gejala, Basis Aturan, Data Diagnosis, Solusi Penanganan.
- 2 role, autentikasi dan proteksi route.
- 5 penyakit, 19 gejala, 5 rule dari jurnal.
- Engine Forward Chaining deterministik.
- Kondisi hasil satu cocok, beberapa cocok, tidak cocok.
- Penanganan awal yang diterbitkan berbasis sumber medis dan persetujuan pakar.
- Riwayat, audit perubahan, backup, proteksi input, dan pengujian otomatis.
- Responsive web dan aksesibilitas dasar.

### Di luar cakupan (bukan MVP)

- Pendeteksian penyakit dari foto, OCR, AI generatif, machine learning, Certainty Factor, Naive Bayes, atau persentase keyakinan.
- Konsultasi langsung dengan dokter, resep, dosis obat, pembelian obat, integrasi rekam medis rumah sakit.
- Penambahan jenis penyakit atau gejala yang mengubah penelitian dasar tanpa versi dan studi validasi terpisah.
- Aplikasi native Android/iOS, chatbot medis, pembayaran, atau rekam medis klinis.

## 6. Arsitektur informasi — 13 halaman

| No. | URL usulan | Halaman | Akses |
|---|---|---|---|
| 1 | `/` | Beranda | Publik |
| 2 | `/penyakit` | Informasi Penyakit | Publik |
| 3 | `/register` | Registrasi | Publik/guest |
| 4 | `/login` | Login | Publik/guest |
| 5 | `/diagnosis` | Diagnosis | USER |
| 6 | `/diagnosis/{id}/hasil` | Hasil Diagnosis | USER pemilik |
| 7 | `/riwayat` | Riwayat Diagnosis | USER |
| 8 | `/admin` | Dashboard Admin | ADMIN_PAKAR |
| 9 | `/admin/penyakit` | Data Penyakit | ADMIN_PAKAR |
| 10 | `/admin/gejala` | Data Gejala | ADMIN_PAKAR |
| 11 | `/admin/aturan` | Basis Aturan | ADMIN_PAKAR |
| 12 | `/admin/diagnosis` | Data Diagnosis | ADMIN_PAKAR |
| 13 | `/admin/penanganan` | Solusi Penanganan | ADMIN_PAKAR |

**Detail**, formulir CRUD, pengaturan profil, lupa sandi, konfirmasi penghapusan, dan dialog audit boleh menggunakan subroute atau modal; tidak dihitung sebagai halaman utama tambahan.

## 7. Spesifikasi halaman publik

### H01 — Beranda

**Tujuan:** Memperkenalkan sistem dan menjelaskan sifatnya sebagai alat identifikasi awal.

Komponen: navbar, logo/nama aplikasi, hero dengan judul ringkas, CTA “Mulai Diagnosis”, penjelasan “Cara Kerja” 3 langkah (login → pilih gejala → lihat hasil), informasi cakupan 5 penyakit, banner keterbatasan medis, FAQ singkat, footer, tautan sumber ilmiah.

Perilaku:
- Pengunjung belum login yang menekan CTA diarahkan ke login; setelah login kembali ke `/diagnosis`.
- Pengguna yang sudah login langsung ke `/diagnosis`.
- Admin yang login diarahkan ke `/admin` lewat tombol dashboard, tidak memakai alur diagnosis pengguna.

**Acceptance:** CTA, navigasi dan banner medis tampil di mobile/desktop; tidak ada klaim “diagnosis pasti”.

### H02 — Informasi Penyakit

Menampilkan 5 kartu “Cacar”, “Kudis”, “Panu”, “Kutu air”, “Bisul”. Tiap kartu menampilkan nama, informasi singkat yang sudah mendapat sumber dan validasi, serta gejala yang dipakai dalam rule jurnal. Informasi yang belum validasi klinis diberi keterangan “Belum tersedia”, bukan dibuat-buat. Ada pencarian/filter sederhana secara opsional.

**Acceptance:** Nama dan rule tetap sesuai jurnal, dan pengguna tidak dapat melihat draft penanganan.

### H03 — Registrasi

Field: nama lengkap, email unik, password, konfirmasi password, persetujuan kebijakan privasi (tautan bisa melalui dialog/modal), persetujuan bahwa hasil bukan diagnosis medis. Validasi server dan client; password kuat, hash aman, anti-bot/rate-limit, respons error yang tidak membocorkan akun lain. Akun baru selalu `USER`.

**Acceptance:** Email duplikat ditolak secara aman, password dikonfirmasi, tidak dapat memilih role admin dari form/API.

### H04 — Login

Field: email, password; toggle tampilkan password, pesan kesalahan netral, opsi lupa sandi apabila layanan email telah dikonfigurasi, link registrasi, tombol masuk. Redirect sesuai role, session regen saat login, rate limiting untuk percobaan berulang.

**Acceptance:** USER diarahkan ke diagnosis/halaman semula; ADMIN_PAKAR ke dashboard; pengguna nonlogin tidak dapat mengakses halaman diagnosis.

## 8. Spesifikasi halaman pengguna

### H05 — Form Diagnosis

- Header dan petunjuk singkat; banner “pilih gejala yang benar-benar dialami”.
- 19 gejala kode G20–G38 disajikan sebagai checkbox yang bisa dicari berdasarkan teks dan dikelompokkan hanya untuk **tampilan** (tidak mengubah rule).
- Tombol “Proses Diagnosis” nonaktif jika belum memilih gejala.
- Indikator jumlah gejala terpilih dan tombol “Bersihkan Pilihan”.
- Validasi pada server: hanya kode G20–G38 aktif yang sah, tidak kosong, tanpa duplikasi.
- Ketika submit, satu transaksi membuat record `diagnoses`, gejala terpilih, hasil rule, dan snapshot versi basis pengetahuan.
- Gunakan idempotency token/debounce agar klik ganda tidak menyimpan riwayat duplikat.
- Tidak meminta upload foto kulit, tanggal lahir, alamat, atau data medis lain di luar kebutuhan MVP.

**Acceptance:** Seleksi tersimpan benar, engine mengembalikan hasil deterministik, seluruh user membutuhkan login.

### H06 — Hasil Diagnosis

Terdiri dari:
1. Status hasil: `MATCH_SINGLE`, `MATCH_MULTIPLE`, atau `NO_MATCH`.
2. Jika cocok: nama **indikasi penyakit** dan nomor rule yang cocok.
3. Gejala dipilih, gejala yang memenuhi rule, serta penjelasan “seluruh kondisi rule ini terpenuhi”.
4. Panduan penanganan awal dari `care_guides` yang **published/approved** dan terikat ke penyakit terkait; sertakan tindakan yang dianjurkan, dihindari, kapan menghubungi dokter, sumber, dan tanggal review.
5. Jika panduan belum diterbitkan, tampilkan “Panduan penanganan untuk kondisi ini belum tersedia/tervalidasi. Konsultasikan dengan tenaga kesehatan.”
6. Peringatan global tentang hasil bukan diagnosis pasti dan tanda bahaya yang membutuhkan bantuan medis.
7. Tautan “Diagnosis Ulang”, “Lihat Riwayat”, dan “Kembali ke Beranda”.

**Aturan tampilan:**
- Tidak menampilkan persentase keakuratan/keyakinan.
- Jika beberapa rule terpenuhi, tampilkan seluruh indikasi secara setara, tidak menebak “penyakit utama”.
- Jika `NO_MATCH`, tidak memilih penyakit terdekat dan tidak memberi solusi penyakit spesifik.
- Halaman dengan ID hasil hanya dapat diakses pemilik, tidak boleh diindeks mesin pencari.

### H07 — Riwayat Diagnosis

Daftar dengan tanggal/waktu, jumlah gejala dipilih, status hasil, indikasi bila ada, tombol buka detail, dan hapus riwayat (dengan konfirmasi). Pagination, sort terbaru, empty state, dan filter tanggal sederhana. Hasil historis mempertahankan snapshot data dan versi knowledge base saat diperiksa agar perubahan data tidak mengubah hasil lama. Retensi data ditentukan dan ditampilkan pada kebijakan privasi.

**Acceptance:** USER tidak dapat mengakses riwayat milik pengguna lain meskipun mengubah ID di URL.

## 9. Spesifikasi dashboard admin

### H08 — Dashboard

Kartu statistik jumlah penyakit=5, gejala=19, rule=5 untuk baseline, jumlah total diagnosis dan diagnosis dalam periode terpilih, proporsi status `MATCH_SINGLE/MATCH_MULTIPLE/NO_MATCH`, tren penggunaan, konten solusi menunggu validasi, dan tautan cepat ke modul. Statistik diagnosis ditampilkan agregat; jangan menampilkan nama pasien di dashboard awal.

### H09 — Data Penyakit

Tabel kode P01–P05, nama penyakit, status versi, jumlah relasi gejala, status panduan, aksi lihat. Baseline dikunci. Admin boleh mengusulkan perubahan di *draft knowledge version* terpisah, namun tidak mengubah produksi tanpa proses validasi/perubahan cakupan penelitian. Detail penyakit menampilkan rule terkait dan referensi.

### H10 — Data Gejala

Tabel kode G20–G38, deskripsi, jumlah rule terkait, status baseline, pencarian dan filter. Validasi duplikasi dan integritas relasi. Admin dapat mengekspor baseline (CSV/JSON) untuk verifikasi, tetapi tidak boleh langsung menghapus gejala yang sedang digunakan rule aktif.

### H11 — Basis Aturan

Tabel R01–R05 dengan nama penyakit tujuan, daftar syarat AND, indikator status aktif, versi. Fitur detail rule memperlihatkan semua kondisi dan contoh cara rule bekerja. Jika ada usulan aturan baru, simpan sebagai draft versi baru; memerlukan sign-off penelitian dan klinis sebelum aktivasi. Jangan menyediakan operator OR/NOT pada baseline ini.

### H12 — Data Diagnosis

Dashboard agregat anonim, pagination dan filter tanggal/status. Admin melihat tren penggunaan dan error, bukan bebas membaca riwayat detail pengguna. Jika perlu akses per kasus untuk debug, wajib ada dasar yang sah, penyamaran identitas sejauh mungkin, dan pencatatan tujuan akses. Tidak ada ekspor data identitas massal pada MVP.

### H13 — Solusi Penanganan

Admin membuat/mengedit konten per penyakit: ringkasan, langkah penanganan awal, tindakan yang dihindari, kapan perlu layanan medis, sumber referensi URL, versi, penulis, tanggal pembaruan, status workflow. Workflow: `DRAFT` → `REVIEW_PENDING` → `APPROVED` → `PUBLISHED` (atau `REJECTED/ARCHIVED`). `APPROVED` wajib memiliki nama dan kualifikasi tenaga medis, tanggal peninjauan, serta bukti persetujuan. Hanya `PUBLISHED` yang muncul kepada pengguna. Saat sumber direvisi atau ada perubahan material, konten kembali memerlukan peninjauan.

## 10. Dataset tetap — 19 gejala jurnal

**Kode G20–G38 adalah representasi implementasi**; nomor asal pada jurnal adalah 20–38. Penulisan dibakukan untuk UI tanpa mengubah makna.

| Kode | Deskripsi gejala |
|---|---|
| G20 | Muncul bentol besar dan keras |
| G21 | Terasa sangat gatal di malam hari |
| G22 | Terasa demam dan pusing |
| G23 | Muncul bercak putih di area kulit |
| G24 | Adanya kerak tebal pada kulit |
| G25 | Terasa sakit saat tersenggol |
| G26 | Terjadi perubahan pada tekstur kulit |
| G27 | Muncul bentol kecil berisi cairan |
| G28 | Terasa sangat gatal dan perih |
| G29 | Terasa sangat gatal di sela-sela kaki |
| G30 | Terbentuk titik putih di bagian puncak benjolan |
| G31 | Adanya luka akibat tergaruk |
| G32 | Terasa nyeri |
| G33 | Muncul bercak dengan garis tepi yang tegas |
| G34 | Kulit kering, pecah-pecah dan terasa gatal |
| G35 | Berwarna kemerahan dan hangat saat tersentuh |
| G36 | Terjadi perubahan warna kulit (menjadi gelap/terang) |
| G37 | Nafsu makan berkurang |
| G38 | Kuku kaki berubah warna, tebal, dan rapuh |

## 11. Dataset tetap — 5 penyakit dan aturan

**Kode P01–P05 dan R01–R05 adalah kode aplikasi**; nomor asli penyakit/aturan dalam jurnal adalah 1–5.

| Kode | Penyakit (label jurnal) | Aturan IF–AND–THEN |
|---|---|---|
| P01 / R01 | Cacar | G22 AND G27 AND G32 AND G37 |
| P02 / R02 | Kudis | G21 AND G26 AND G24 AND G31 AND G36 |
| P03 / R03 | Panu | G23 AND G28 AND G33 |
| P04 / R04 | Kutu air | G29 AND G34 AND G38 |
| P05 / R05 | Bisul | G20 AND G25 AND G30 AND G35 |

Urutan kondisi disimpan agar pelacakan mengikuti tabel jurnal; secara logika AND urutan tidak memengaruhi hasil.

**Seeder:** aplikasi harus menyediakan satu command `seed:journal-baseline` atau seeder framework setara yang bersifat idempotent. Hasilnya tepat **5 penyakit, 19 gejala, 5 rule dan 19 relasi rule–gejala**. Jumlah relasi adalah 4 + 5 + 3 + 3 + 4 = 19; ini bukan jumlah kasus pasien. Kode unik, relasi valid, dan hash/versi baseline dicatat.

## 12. Spesifikasi mesin inferensi Forward Chaining

### 12.1 Input

`selected_symptom_codes`: array unik dari G20–G38 yang dipilih pengguna.

### 12.2 Prosedur

1. Validasi login dan daftar gejala.
2. Muat seluruh rule aktif dari versi baseline jurnal.
3. Untuk setiap rule, cek apakah **semua** kondisi gejalanya ada di gejala yang dipilih.
4. Jika ya, tambahkan kesimpulan penyakit rule tersebut ke hasil.
5. Setelah semua rule diperiksa, kembalikan seluruh kesimpulan yang cocok.
6. Simpan snapshot rule, gejala terpilih, hasil, dan versi pengetahuan.
7. Ambil panduan penanganan **hanya dari konten published** untuk masing-masing kesimpulan.

### 12.3 Pseudocode wajib

```text
facts = SET(validated_selected_symptoms)
matched_rules = []

FOR each active_rule IN baseline_rules:
    required = SET(active_rule.symptom_codes)
    IF required IS_SUBSET_OF facts:
        matched_rules.APPEND(active_rule)

IF LENGTH(matched_rules) == 0:
    status = NO_MATCH
ELSE IF LENGTH(matched_rules) == 1:
    status = MATCH_SINGLE
ELSE:
    status = MATCH_MULTIPLE

RETURN {
    status,
    selected_symptoms: facts,
    matched_rules,
    matched_diseases: UNIQUE(disease_of(each matched_rule))
}
```

### 12.4 Aturan tepi (edge cases)

- **Extra symptom:** Jika keempat gejala R01 dipilih ditambah G23, R01 **tetap cocok**. Jangan mewajibkan input sama persis dengan empat gejala.
- **Partial match:** Jika G22, G27 dan G32 dipilih tetapi G37 tidak, R01 **tidak cocok**; jangan tampilkan “75% cacar”.
- **Multiple matches:** Jika semua gejala R01 dan R05 dipilih, hasil menampilkan **Cacar dan Bisul** sebagai dua indikasi.
- **No match:** Pilihan yang tidak melengkapi aturan mana pun menghasilkan `NO_MATCH`.
- **Unrecognized/duplicate/empty code:** Tolak di server dengan pesan validasi yang jelas.
- **Knowledge version:** Proses yang sudah selesai tidak dihitung ulang otomatis ketika ada pengembangan data di masa depan.

### 12.5 Larangan desain

Jangan mengganti operasi AND dengan OR, jangan menerapkan threshold “minimal 3 dari 4 gejala”, jangan menambahkan skor probabilitas, jangan menggunakan rekomendasi berdasarkan *closest match*. Semua ini akan mengubah metode penelitian dasar.

## 13. Penanganan awal — sumber dan tata kelola

### 13.1 Prinsip utama

Penanganan awal adalah **konten edukasi tambahan**, bukan bagian dari rule inferensi jurnal. Per penyakit boleh memiliki satu panduan published terbaru dengan catatan sumber dan reviewer medis. Tidak memberi rekomendasi dosis obat atau obat resep secara otomatis. Halaman menampilkan nama rujukan dan tautan sumber yang bisa diklik.

### 13.2 Draft ruang lingkup konten per penyakit — wajib review sebelum tayang

| Penyakit | Bahan draf penanganan awal yang perlu divalidasi | Referensi awal |
|---|---|---|
| **Cacar (P01)** | **Tahan publikasi penanganan penyakit-spesifik** sampai pakar mengonfirmasi jenis “cacar” yang dimaksud dalam jurnal. Jika benar varisela, dapat ditinjau sumber CDC terkait menjaga kuku pendek, menghindari garukan dan konsultasi pada kelompok berisiko. | CDC Chickenpox: https://www.cdc.gov/chickenpox/treatment/ |
| **Kudis (P02)** | Anjurkan menghindari kontak kulit dekat dan berbagi linen saat diduga tertular, kebersihan pakaian/seprai, dan konsultasi tenaga kesehatan karena memerlukan penanganan khusus. | CDC Scabies: https://www.cdc.gov/scabies/prevention/index.html ; https://www.cdc.gov/scabies/treatment/ |
| **Panu (P03)** | Jelaskan bercak warna kulit bisa memiliki penyebab lain; sarankan pemeriksaan apoteker/dokter untuk memastikan dan memilih perawatan yang sesuai. Hindari menyiratkan bahwa panu pasti terjadi karena kebersihan buruk. | NHS Pityriasis versicolor: https://www.nhs.uk/conditions/pityriasis-versicolor/ |
| **Kutu air (P04)** | Jaga kaki bersih-kering, keringkan sela jari, kaus kaki bersih, hindari berbagi handuk/sepatu. Temui tenaga kesehatan bila tidak membaik, memburuk, atau berisiko tinggi. | NHS Athlete's foot: https://www.nhs.uk/conditions/athletes-foot/ |
| **Bisul (P05)** | Kompres hangat dengan kain bersih; jangan memencet/menusuk; jaga kebersihan. Minta bantuan medis bila muncul demam, pembengkakan meluas, atau berada di wajah. | NHS Boils: https://www.nhs.uk/conditions/boils/ |

**Status seluruh draft di atas:** `DRAFT — NOT CLINICALLY APPROVED`. Keberadaan referensi web tidak menggantikan persetujuan pakar medis lokal. Konten perlu diperiksa kembali kesesuaiannya dengan diagnosis yang memakai rule jurnal.

### 13.3 Struktur konten `care_guides`

- `disease_id` (FK), `title`, `summary`, `first_aid_steps` (daftar), `avoid_steps` (daftar), `seek_care_guidance` (teks), `emergency_notice` (teks), `status`, `version`, `authored_by`, `reviewer_name`, `reviewer_credentials`, `reviewed_at`, `approval_evidence_path`, `published_at`, `updated_at`.
- Referensi di `medical_sources`: judul, organisasi, URL valid HTTPS, tanggal akses, bahasa, catatan, dan versi dokumen bila tersedia.
- Satu panduan boleh memiliki banyak referensi; gunakan join `care_guide_sources`.
- Konten diedit dengan sanitizer HTML/Markdown, preview aman, dan log perubahan.

### 13.4 Banner pengaman global

Setiap hasil wajib menampilkan: “Hasil ini adalah indikasi awal berdasarkan aturan gejala dan bukan diagnosis medis. Apabila mengalami gejala berat atau memburuk, segera cari bantuan tenaga kesehatan.” Sertakan contoh tanda bahaya yang layak ditinjau pakar seperti sulit bernapas, penurunan kesadaran, demam tinggi dengan kondisi memburuk, atau infeksi yang menyebar. Banner ini **bukan aturan diagnosis tambahan**, hanya informasi keselamatan umum.

## 14. Model data dan integritas

### 14.1 Tabel inti

| Tabel | Kolom penting | Relasi/constraint |
|---|---|---|
| `users` | `id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at` | `email` UNIQUE; role enum USER/ADMIN_PAKAR |
| `knowledge_versions` | `id`, `label`, `source_reference`, `status`, `checksum`, `created_at` | Seed baseline jurnal immutable |
| `diseases` | `id`, `code`, `original_number`, `name`, `knowledge_version_id` | `code` UNIQUE per versi; P01–P05 |
| `symptoms` | `id`, `code`, `original_number`, `description`, `knowledge_version_id` | `code` UNIQUE per versi; G20–G38 |
| `rules` | `id`, `code`, `disease_id`, `knowledge_version_id`, `is_active` | R01–R05; satu kesimpulan penyakit per rule |
| `rule_conditions` | `id`, `rule_id`, `symptom_id`, `operator` | `operator='AND'` baseline; UNIQUE(rule_id,symptom_id) |
| `diagnoses` | `id`, `user_id`, `knowledge_version_id`, `status`, `input_snapshot_json`, `result_snapshot_json`, `created_at`, `deleted_at` | FK USER; status enum; soft delete |
| `diagnosis_symptoms` | `diagnosis_id`, `symptom_code` | UNIQUE(diagnosis_id,symptom_code) |
| `diagnosis_matches` | `diagnosis_id`, `rule_code`, `disease_code` | Mendukung hasil ganda; unique per diagnosis+rule |
| `care_guides` | `id`, `disease_id`, `version`, `status`, isi panduan, data reviewer, `published_at` | Hanya approved→published |
| `medical_sources` | `id`, `title`, `organization`, `url`, `accessed_at` | URL HTTPS; data referensi |
| `care_guide_sources` | `care_guide_id`, `medical_source_id` | Relasi many-to-many |
| `audit_logs` | `id`, `actor_id`, `action`, `entity`, `entity_id`, `before_json`, `after_json`, `reason`, `created_at` | Tidak dapat dihapus lewat UI admin |

**Catatan**: Tentukan kebijakan retensi dan penghapusan yang tepat sebelum produksi. Snapshot hasil boleh menggunakan kode/teks sesuai versi untuk menjaga interpretasi riwayat, tetapi jangan menyimpan data lebih banyak daripada yang dibutuhkan.

### 14.2 Aturan integritas

- Admin tidak boleh menghapus penyakit yang dipakai rule baseline.
- Relasi rule wajib menunjuk gejala dan penyakit dari **knowledge version yang sama**.
- Hasil diagnosis selalu menyimpan `knowledge_version_id` untuk audit.
- Perubahan referensi medis tidak mengubah hasil perhitungan inferensi.
- Unikkan publikasi satu panduan aktif per penyakit/versi bahasa pada satu waktu; draf boleh lebih dari satu.

## 15. Rancangan UI/UX dan design system

### Arah visual: Modern Medical Clean

- Warna primary `#176B87`, accent `#36A69A`, background `#F5FAFC`, teks `#233748`, putih `#FFFFFF`.
- Gunakan font sans-serif modern yang tersedia secara legal (contoh: Inter atau system sans-serif), grid 8px, jarak lapang, kontras teks jelas, radius moderat, bayangan ringan.
- Jangan membuat tampilan berlebihan, efek neon, animasi besar, atau visual yang mengklaim keakuratan medis.
- Komponen reusable: `Navbar`, `Footer`, `Button`, `Card`, `StatusMessage`, `FormField`, `SymptomCheckbox`, `RuleDetails`, `CareGuide`, `SourceLink`, `MedicalNotice`, `Pagination`, `ConfirmDialog`, `AdminSidebar`, `DataTable`.

### Desktop dan mobile

- Desktop: navbar horizontal; dashboard admin sidebar tetap; form gejala dua kolom; hasil terdiri dari ringkasan, penjelasan rule, dan penanganan.
- Mobile: menu collapse, gejala satu kolom, tap target minimal sekitar 44×44 CSS px, tombol “Proses Diagnosis” jelas terlihat, tabel admin bisa scroll horizontal di dalam container **tanpa** membuat seluruh halaman overflow.
- Responsif mulai lebar sekitar 360px, tablet 768px, desktop 1280px dan lebih besar; uji semua rentang, bukan hanya tiga screenshot.
- Loading state pada proses diagnosis, empty state, error state yang dapat dipahami, dan petunjuk bagaimana memperbaiki input.
- Usahakan WCAG 2.2 AA: label pada input, focus visible, kontrol keyboard, kontras, aria sesuai kebutuhan; tidak bergantung hanya pada warna.

### Contoh susunan Hasil Diagnosis

1. Header “Hasil Identifikasi Awal” dan tanggal.
2. Card status dengan “Indikasi: Cacar” atau status tidak ditemukan.
3. Panel “Mengapa hasil ini muncul?” yang menampilkan semua gejala pada R01 yang terpenuhi.
4. Panel “Panduan penanganan awal” bila `PUBLISHED`; jika tidak, placeholder validasi.
5. Panel “Sumber dan tanggal peninjauan” serta “Kapan perlu ke dokter”.
6. Banner peringatan bahwa sistem bukan diagnosis medis.
7. CTA “Diagnosis Ulang” dan “Riwayat Saya”.

## 16. Alur utama

### Alur pengguna baru

Beranda → Registrasi → Login → Diagnosis → Pilih gejala → Kirim → Engine evaluasi → Hasil + panduan disetujui → Tersimpan ke Riwayat → Diagnosis Ulang/Logout.

### Alur pengguna lama

Login → (opsional Riwayat) → Diagnosis → Hasil → Logout.

### Alur Admin/Pakar

Login → Dashboard → Data Penyakit/Gejala/Aturan (baseline dikunci) → Kelola Draf Penanganan → Lampirkan referensi → Minta review medis → Catat bukti persetujuan → Publikasikan → Lihat statistik anonim.

### Alur ketika tidak ada diagnosis cocok

Pilihan gejala → Evaluasi rule → `NO_MATCH` → Tampilkan “Tidak ditemukan aturan yang sepenuhnya cocok”, tampilkan gejala yang dipilih, tombol ulangi, dan anjuran ke tenaga kesehatan bila perlu. **Jangan otomatis menyarankan penyakit berdasarkan persentase kecocokan.**

## 17. Route & kontrak interaksi — **Laravel Blade + Livewire 4 (server-rendered)**

**Keputusan final:** aplikasi menggunakan route web Laravel dan sesi browser, bukan REST API publik, SPA React, atau Inertia. Tindakan Livewire ditangani oleh komponen Livewire di server. Jika suatu endpoint JSON internal benar-benar diperlukan kemudian, buat secara eksplisit dengan CSRF/auth/authorization dan pengujian, tanpa mengubah arsitektur utama.

### 17.1 Daftar route halaman

| Route | Method | Middleware | Halaman / perilaku |
|---|---|---|---|
| `/` | GET | publik | Beranda |
| `/penyakit` | GET | publik | Informasi 5 penyakit |
| `/register` | GET, POST | `guest`, throttling | Registrasi hanya role `USER` |
| `/login` | GET, POST | `guest`, throttling | Login berdasarkan akun |
| `/logout` | POST | `auth`, CSRF | Logout dan invalidasi sesi |
| `/diagnosis` | GET | `auth`, role `USER` | Livewire form gejala |
| `/diagnosis/{diagnosis}/hasil` | GET | `auth`, role `USER`, Policy owner | Hasil tersimpan |
| `/riwayat` | GET | `auth`, role `USER` | Riwayat pengguna |
| `/admin` | GET | `auth`, role `ADMIN_PAKAR` | Dashboard |
| `/admin/penyakit` | GET | `auth`, role `ADMIN_PAKAR` | Data penyakit |
| `/admin/gejala` | GET | `auth`, role `ADMIN_PAKAR` | Data gejala |
| `/admin/aturan` | GET | `auth`, role `ADMIN_PAKAR` | Basis aturan |
| `/admin/diagnosis` | GET | `auth`, role `ADMIN_PAKAR` | Statistik anonim |
| `/admin/penanganan` | GET | `auth`, role `ADMIN_PAKAR` | Editor & workflow panduan |

Tindakan simpan pilihan gejala dan pengelolaan panduan boleh menggunakan **Livewire actions**; seluruh perubahan wajib divalidasi dan diotorisasi di backend. Form reset sandi, profil, modal CRUD dan halaman detail bersifat pendukung, sehingga jumlah **halaman utama tetap 13**.

### 17.2 Kontrak pemrosesan diagnosis (internal service, bukan endpoint API publik)

Input dari komponen `DiagnosisForm`:

```php
// Contoh data yang lolos validasi server, bukan kode final aplikasi
$selectedCodes = ['G22', 'G27', 'G32', 'G37'];
$result = $engine->diagnose($selectedCodes, $baselineKnowledgeVersion);
```

Bentuk hasil service yang harus dapat diuji:

```json
{
  "status": "MATCH_SINGLE",
  "knowledge_version": "journal-2025-v1",
  "matched": [
    {
      "rule_code": "R01",
      "disease_code": "P01",
      "disease_name": "Cacar",
      "required_symptoms": ["G22", "G27", "G32", "G37"]
    }
  ],
  "medical_disclaimer": "Indikasi awal berbasis aturan; bukan diagnosis medis."
}
```

Jangan mengembalikan `confidence`, `certainty_percentage` atau probabilitas, karena basis penelitian tidak menyediakannya. Setelah hasil dievaluasi, service aplikasi menyimpan snapshot, memastikan operasi idempotent, dan mengarahkan ke halaman hasil milik pengguna.

### 17.3 Komponen Livewire yang dibutuhkan

- `User/DiagnosisForm`: checklist 19 gejala, validasi, submit dan loading state.
- `User/DiagnosisHistory`: pagination/filter riwayat milik sendiri.
- `Admin/DiseaseTable`, `Admin/SymptomTable`, `Admin/RuleTable`: tampilkan baseline read-only dan metadata sumber.
- `Admin/DiagnosisStatistics`: ringkasan anonim sesuai filter waktu.
- `Admin/CareGuideEditor`: draf, sumber, validasi reviewer dan proses publikasi.

Controller Laravel dapat menangani route dan autentikasi jika proyek existing telah memilikinya. Blade digunakan untuk layout dan tampilan statis; Livewire hanya pada interaksi yang memang membutuhkan state.

## 18. Keamanan, privasi, dan keselamatan

- Password di-hash dengan algoritma password modern bawaan framework (Argon2id atau setara) — tidak plaintext.
- HTTPS dalam produksi, cookie Secure/HttpOnly/SameSite sesuai arsitektur, proteksi CSRF untuk session-based auth, validasi server-side dan sanitasi konten.
- Periksa otorisasi per objek (owner check) di setiap endpoint riwayat dan hasil.
- Rate limit login dan pendaftaran, log percobaan akses ilegal, pesan error yang tidak membocorkan credential.
- Minimalkan data pribadi; pengguna cukup nama, email, dan password. Jangan kumpulkan NIK/alamat/nomor telepon/foto kulit pada MVP.
- Tampilkan kebijakan privasi dan persetujuan yang relevan untuk pemrosesan informasi kesehatan; verifikasi kewajiban peraturan yang berlaku sebelum go-live.
- Audit semua perubahan basis pengetahuan, konten medis, dan status publikasi.
- Backup terenkripsi dan prosedur pemulihan, pengelolaan secret di environment, tidak commit credential.
- Tidak menggunakan data pengguna untuk melatih AI/analitik eksternal tanpa dasar persetujuan yang tepat.
- Hasil diagnosis tidak boleh memuat instruksi pengobatan berisiko, resep, maupun kepastian yang menyesatkan.

## 19. Non-functional requirements

| Kode | Persyaratan | Kriteria penerimaan |
|---|---|---|
| NFR-01 | Responsif | Tidak ada overflow utama pada viewport ponsel 360px ke atas |
| NFR-02 | Kinerja | Target p95 proses inferensi server < 1 detik pada data baseline dan beban pengujian yang ditetapkan; ukur, jangan diasumsikan |
| NFR-03 | Keamanan | Seluruh endpoint privat ditutup untuk guest; semua ID memiliki object-level authorization |
| NFR-04 | Aksesibilitas | Keyboard operable, label form, focus jelas, kontras warna dapat diuji |
| NFR-05 | Auditabilitas | Semua hasil menyimpan knowledge version dan seluruh perubahan penting tercatat |
| NFR-06 | Reliabilitas | Submit ganda tidak membuat dua diagnosis dari satu tindakan yang sama |
| NFR-07 | Portabilitas | Setup lewat `.env`, migrations, seeders, README untuk dev/staging/production |
| NFR-08 | Keterlacakan | Pada setiap rule aktif diketahui sumber penelitian dan komponen gejala |
| NFR-09 | Konten medis | Hanya `PUBLISHED` + approval sah tampil di publik |

## 20. Pengujian dan penerimaan

### 20.1 Unit test mesin inferensi

| ID | Input | Ekspektasi |
|---|---|---|
| FC-01 | G22,G27,G32,G37 | MATCH_SINGLE: P01/R01 |
| FC-02 | G21,G24,G26,G31,G36 | MATCH_SINGLE: P02/R02 |
| FC-03 | G23,G28,G33 | MATCH_SINGLE: P03/R03 |
| FC-04 | G29,G34,G38 | MATCH_SINGLE: P04/R04 |
| FC-05 | G20,G25,G30,G35 | MATCH_SINGLE: P05/R05 |
| FC-06 | G22,G27,G32 | NO_MATCH (R01 belum penuh) |
| FC-07 | G22,G27,G32,G37,G23 | MATCH_SINGLE: P01 (extra input tidak membatalkan) |
| FC-08 | G22,G27,G32,G37,G20,G25,G30,G35 | MATCH_MULTIPLE: P01+P05 |
| FC-09 | G22,G23 | NO_MATCH |
| FC-10 | [] | 422 validasi, tidak membuat diagnosis |
| FC-11 | G99 | 422 validasi |
| FC-12 | G22,G22,G27,G32,G37 | Input dinormalisasi atau ditolak secara konsisten; tidak menciptakan rule palsu |

### 20.2 Functional/security test

| ID | Skenario | Ekspektasi |
|---|---|---|
| AUTH-01 | Pengunjung membuka `/diagnosis` | Redirect login |
| AUTH-02 | Registrasi memakai role admin di payload | Ditolak/diabaikan; tetap USER |
| AUTH-03 | USER membuka `/admin` | 403/redirect sesuai kebijakan |
| AUTH-04 | USER membuka diagnosis milik akun lain | 403/404 tanpa kebocoran data |
| AUTH-05 | Password salah berulang | Rate limit diterapkan |
| RES-01 | Hasil tersimpan dan dibuka lagi | Snapshot konsisten dengan saat diagnosis |
| RES-02 | Diagnosis NO_MATCH | Tidak ada penyakit atau panduan spesifik palsu |
| CARE-01 | Panduan status DRAFT | Tidak tampil untuk USER |
| CARE-02 | Panduan APPROVED tanpa published | Tidak tampil untuk USER |
| CARE-03 | Publish tanpa bukti reviewer medis | Ditolak |
| CARE-04 | Panduan PUBLISHED | Tampil dengan sumber dan tanggal review |
| ADMIN-01 | Ubah baseline langsung | Ditolak; harus melalui versi usulan |
| UI-01 | Navigasi mobile + form 19 gejala | Dapat dioperasikan tanpa horizontal page overflow |

### 20.3 Evaluasi penelitian (terpisah dari uji fungsi)

Uji Black Box memastikan aplikasi berfungsi, **bukan** ketepatan diagnosis. Jika di kemudian hari ingin mengklaim akurasi klinis, perlu dataset kasus pasien yang sudah diberi label diagnosis oleh tenaga medis, protokol uji, persetujuan etik bila relevan, dan pelaporan metrik yang sesuai. Jurnal asal tidak menyediakan dataset kasus berlabel yang cukup untuk klaim ini.

## 21. Stack final Laravel 13.43.0 dan struktur implementasi

### 21.1 Status lingkungan pengembangan

Pengguna **sudah mengunduh dan menyiapkan proyek Laravel secara manual**. Folder proyek memiliki `artisan` dan `composer.json`, dan versi Laravel yang dilaporkan pengguna adalah **13.43.0**. **Tidak ada tugas membuat ulang proyek Laravel.** Codex bekerja di direktori proyek yang sedang dibuka pengguna dan wajib melakukan audit read-only terlebih dahulu.

**Pilihan teknologi tanpa alternatif:**

- **Laravel Framework 13.43.0** (gunakan versi saat ini; jangan upgrade/downgrade sendiri).
- **PHP 8.3 atau lebih baru yang kompatibel dengan dependency lock**.
- **Laravel Blade** untuk HTML server-rendered dan layout halaman.
- **Livewire 4.x** untuk UI interaktif; Alpine yang ikut Livewire boleh dipakai seperlunya, tanpa menduplikasi Alpine global.
- **Tailwind CSS 4.x + Vite** untuk styling dan kompilasi aset frontend.
- **MySQL** sebagai penyimpanan utama dan koneksi `DB_CONNECTION=mysql`.
- **Autentikasi session Laravel** memakai tabel users, role middleware, policy dan CSRF; bila autentikasi existing ada, adaptasi secara non-destruktif. Tidak wajib menambahkan starter kit.
- **PHPUnit + Laravel Feature/Unit Test** (ikuti konfigurasi runner existing tanpa mengganti framework test).

Jangan menggunakan React, Next.js, Vue, Inertia, Angular, Bootstrap sebagai stack kedua, SQLite sebagai database target, Python/TensorFlow untuk inferensi, maupun layanan AI eksternal.

### 21.2 Audit proyek yang wajib dilakukan Codex **sebelum memodifikasi file**

1. Pastikan working directory adalah proyek pengguna dan periksa keadaan Git/backup agar perubahan dapat diaudit.
2. Baca `composer.json`, `composer.lock`, `package.json`, `package-lock.json` (bila ada), `vite.config.*`, `routes/web.php`, `bootstrap/app.php`, `config/database.php`, dan isi `database/migrations`.
3. Jalankan versi yang tersedia: `php -v`, `php artisan --version`, `composer --version`, `node -v`, `npm -v`.
4. Cek ekstensi PHP yang dibutuhkan, `pdo_mysql`, MySQL service/credentials, versi Livewire, Tailwind, dan status instalasi dependensi.
5. Cek apakah login/register, Livewire, Tailwind, Vite, migration users, dan test runner sudah ada; **reuse** kode yang sesuai, jangan menimpa atau menginstal dua kali.
6. Catat temuan di README atau catatan implementasi. Bila ada konflik paket, jelaskan dan ambil solusi minimal yang menjaga Laravel 13.43.0.
7. Jangan menjalankan `migrate:fresh`, `db:wipe`, penghapusan tabel, seed paksa pada data nyata, atau perintah lain yang menghapus data.

### 21.3 Perintah instalasi **bersyarat**, bukan perintah wajib semua

Jalankan dari **folder proyek Laravel yang sudah ada**. Periksa versi terpasang lebih dulu.

```bash
php artisan --version
php -v
composer --version
node -v
npm -v

# Hanya jika folder vendor belum terpasang:
composer install

# Hanya jika Livewire belum terpasang:
composer require livewire/livewire:^4.0

# Hanya bila dependensi frontend belum terpasang:
npm install

# Hanya jika proyek belum memiliki Tailwind CSS v4 + plugin Vite:
npm install -D tailwindcss @tailwindcss/vite

# Setelah konfigurasi project sudah benar:
npm run build
php artisan test
```

**Catatan:** perintah `composer require` dapat mengubah lockfile; periksa proposal dan konflik dependensi sebelum menjalankannya. Jangan menimpa `.env` yang sudah ada. Jika `.env` belum tersedia, buat dari `.env.example`, lalu buat `APP_KEY` hanya untuk aplikasi yang belum memiliki key. Perintah `php artisan migrate` hanya boleh dilakukan setelah konfigurasi MySQL benar, migration direview dan ada backup jika database berisi data nyata. Saat development, jalankan `composer run dev` hanya jika script tersebut memang ada di `composer.json`; jika tidak, gunakan server Laravel dan Vite secara terpisah.

**Contoh `.env` untuk lingkungan development, tanpa kredensial asli:**

```dotenv
APP_NAME="Sistem Pakar Penyakit Kulit"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_pakar_kulit
DB_USERNAME=YOUR_LOCAL_DB_USER
DB_PASSWORD=YOUR_LOCAL_DB_PASSWORD
SESSION_DRIVER=database
```

Pastikan jika `SESSION_DRIVER=database`, tabel sessions tersedia melalui migration. Dalam produksi set `APP_DEBUG=false`, HTTPS, `SESSION_SECURE_COOKIE`, konfigurasi email dan kebijakan backup yang sesuai. Tidak ada nilai sandi tetap di PRD.

### 21.4 Arsitektur Laravel yang diwajibkan

- **HTTP/Route Layer:** `routes/web.php` untuk navigasi dan autentikasi session. Route model binding dan policy untuk hasil diagnosis.
- **UI Layer:** Layout **Blade** untuk publik, pengguna dan admin; komponen **Livewire 4** untuk formulir dan tabel interaktif.
- **Application/Service Layer:** `ForwardChainingEngine` pure PHP (tidak melakukan query langsung), `DiagnosisService` untuk orkestrasi simpan, `CareGuidePublicationService` untuk persetujuan.
- **Persistence Layer:** Eloquent models, migrations MySQL, seeder baseline immutable, foreign key/index, transaksi dan audit.
- **Security Layer:** Form Request/Livewire validation, role middleware, policies, session, rate limiting, CSRF, XSS-safe Blade output.
- **Quality Layer:** Unit + Feature tests; coding standard framework existing.

**Contoh struktur (sesuaikan dengan struktur folder yang benar-benar ada):**

```text
[existing-laravel-project]/   # Jangan ganti atau buat ulang root ini
├── app/
│   ├── Enums/Role.php
│   ├── Http/
│   │   ├── Controllers/Auth/...
│   │   ├── Middleware/EnsureRole.php
│   │   └── Requests/...
│   ├── Livewire/
│   │   ├── User/DiagnosisForm.php
│   │   ├── User/DiagnosisHistory.php
│   │   └── Admin/CareGuideEditor.php
│   ├── Models/...
│   ├── Policies/DiagnosisPolicy.php
│   └── Services/ExpertSystem/
│       ├── ForwardChainingEngine.php
│       ├── DiagnosisService.php
│       └── CareGuidePublicationService.php
├── bootstrap/app.php
├── database/
│   ├── migrations/...
│   └── seeders/JournalKnowledgeSeeder.php
├── resources/
│   ├── css/app.css
│   ├── js/app.js
│   └── views/
│       ├── layouts/{public,auth,app,admin}.blade.php
│       ├── components/...
│       ├── pages/...
│       └── livewire/...
├── routes/web.php
├── tests/
│   ├── Unit/ForwardChainingEngineTest.php
│   └── Feature/{DiagnosisFlow,Authorization,CareGuidePublishing}Test.php
├── docs/{PRD,DESIGN_GUIDELINES,SOURCE_TRACEABILITY}.md
├── composer.json
├── package.json
├── vite.config.js
├── .env.example
└── README.md
```

Ini adalah rancangan struktur, **bukan perintah untuk merombak file existing**. Gunakan konvensi Livewire 4 dan Laravel 13 dari dokumentasi versi yang sesuai; jangan paksa pola komponen versi lama jika tidak cocok.

### 21.5 Ketentuan autentikasi dan dua role

- Satu guard session web dan satu tabel users; role `USER` atau `ADMIN_PAKAR` diputuskan di server, **bukan input yang bisa disetel pengguna**.
- Registrasi publik selalu membuat `USER`. Akun admin diprovisi lewat command/console yang aman atau mekanisme terbatas, bukan form registrasi publik dan bukan password admin hardcoded di seeder.
- Setelah login: user menuju `/diagnosis`; admin menuju `/admin`; simpan intended redirect hanya bila aman dan sesuai role.
- Setiap route admin memerlukan role middleware, setiap diagnosis harus memiliki policy pemilik, dan setiap Livewire action tetap mengecek authorization.
- Password hash Laravel, regenerate session saat login, invalidate session & regenerate CSRF token pada logout, throttle login dan registrasi.

### 21.6 Integrasi Tailwind 4 / Vite / Livewire 4

- Gunakan konfigurasi `vite.config.*` yang ada. Jika belum tersedia, terapkan plugin Vite Laravel dan plugin `@tailwindcss/vite` secara minimal sesuai dokumentasi versi.
- CSS utama di `resources/css/app.css`; token tema (`#176B87`, `#36A69A`, `#F5FAFC`, `#233748`) didefinisikan konsisten dengan cara konfigurasi Tailwind **v4**, bukan memaksakan konfigurasi Tailwind v3.
- Gunakan `@vite(...)` dalam layout Blade. Manfaatkan mekanisme asset injection Livewire 4 yang sesuai; hindari memuat script Livewire/Alpine dua kali.
- Gunakan `wire:model`, action, pagination, dan loading/validation states sesuai API **Livewire 4**.
- Tidak perlu API eksternal untuk menjalankan diagnosis; request Livewire diproses Laravel di server.

### 21.7 Konvensi database MySQL

- Gunakan migrations dan Eloquent untuk semua tabel di §14; `utf8mb4`, foreign key, index pada `user_id`, `knowledge_version_id`, `created_at`, code + version.
- Sesuaikan model `users` dengan tabel users Laravel existing, umumnya kolom password bernama `password`, **bukan wajib mengubah menjadi `password`**. Hash disimpan melalui fitur hashing Laravel.
- Seeder `JournalKnowledgeSeeder` idempotent dengan data exact jurnal, tidak membuang akun atau riwayat.
- Pada environment test boleh memakai database test terpisah; untuk memverifikasi perilaku MySQL yang relevan, jalankan integration test terhadap **MySQL test database**, bukan menimpa database development/production.
- Siapkan factory, migrations, seeders, backup, dan rollback yang aman.

### 21.8 Definisi kompatibilitas yang bisa diverifikasi

1. `php artisan --version` melaporkan Laravel **13.43.0**, sesuai kondisi awal pengguna.
2. PHP runtime memenuhi minimum **8.3** dan Composer dependencies resolve tanpa konflik.
3. `composer show livewire/livewire` menunjukkan major **4.x** setelah instalasi yang diperlukan.
4. `npm ls tailwindcss @tailwindcss/vite` menunjukkan Tailwind **4.x** dan plugin yang sesuai.
5. Konfigurasi MySQL aktif; migrasi dan seeder dijalankan sukses pada DB development/test yang aman.
6. `npm run build`, `php artisan test`, dan fitur diagnosis serta dashboard berhasil tanpa console error atau kebocoran auth.

### 21.9 Referensi resmi teknis

- Laravel 13 server requirements: https://laravel.com/framework/docs/13.x/deployment
- Laravel 13 frontend & Vite: https://laravel.com/framework/docs/13.x/frontend dan https://laravel.com/framework/docs/13.x/vite
- Laravel 13 Livewire starter kit **sebagai referensi arsitektur, bukan installer wajib**: https://laravel.com/framework/docs/13.x/starter-kits
- Livewire 4 installation: https://livewire.laravel.com/docs/4.x/installation

## 22. Tahapan implementasi di proyek Laravel yang sudah ada

### Fase 0 — Audit awal & keselamatan perubahan (wajib sebelum coding)

Buka proyek Laravel existing, periksa versi, struktur, lockfile, dependensi, migrasi dan status Git. Verifikasi versi **Laravel 13.43.0**, PHP, Composer, Node, NPM, Livewire, Tailwind, dan MySQL. Buat rencana perubahan minimal dan hindari migrasi yang merusak data. **Dilarang membuat proyek Laravel baru.**

### Fase 1 — Pondasi & desain

Pastikan MySQL development dan `.env` sudah benar; pasang **hanya** dependensi belum ada yang kompatibel, siapkan Blade layout, Tailwind 4 theme, Livewire 4, auth session, role middleware dan policies; buat beranda, info penyakit, login, registrasi.

### Fase 2 — Basis pengetahuan jurnal

Buat Eloquent models/migrations serta seeder exact **5 penyakit, 19 gejala, 5 rule, 19 rule conditions**; simpan baseline immutable dan test checksum/versi. Jangan mengubah rule medis jurnal.

### Fase 3 — Mesin & halaman diagnosis

Bangun pure-PHP `ForwardChainingEngine`, service diagnosis, Livewire `DiagnosisForm`, hasil single/multiple/no-match, riwayat, snapshot, dan validasi. Jalankan unit test FC-01 sampai FC-12 dan feature test otorisasi.

### Fase 4 — Dashboard admin

Bangun enam halaman admin (dashboard, penyakit, gejala, aturan, data diagnosis, penanganan) dengan Blade + Livewire. Baseline default read-only, statistik anonim dan audit log perubahan. Jangan memberikan hak admin melalui registrasi umum.

### Fase 5 — Panduan penanganan & validasi medis

Buat workflow konten DRAFT → REVIEW_PENDING → APPROVED → PUBLISHED, sumber medis dan bukti reviewer. Isi dapat disimpan sebagai draf, tetapi **tidak boleh dipublikasikan sebelum validasi klinis yang dapat dibuktikan**. Istilah "Cacar" menunggu klarifikasi medis.

### Fase 6 — QA, hardening & dokumentasi

Jalankan `php artisan test`, `npm run build`, uji MySQL, akses role, pemilik diagnosis, duplicate submit, aksesibilitas mobile, privasi, dan backup. Sediakan README Windows/dev setup, `.env.example`, instruksi deployment, perubahan dan keterbatasan medis. `APP_DEBUG=false` di produksi.

## 23. Definisi selesai (Definition of Done)

Proyek dinyatakan siap rilis apabila:

1. Seluruh 13 halaman utama tersedia dan menampilkan state utama, kosong, loading, dan error yang benar.
2. Role dan akses berfungsi tanpa kebocoran data.
3. Seed reproduksibel: 5 penyakit, 19 gejala, 5 rule, 19 rule conditions.
4. Semua test engine dan alur pengguna lulus.
5. Tidak ada probabilitas/akurasi yang diada-adakan pada UI.
6. Riwayat pengguna aman dan snapshot tidak berubah setelah update konten.
7. Panduan yang tampil bersumber jelas, telah disetujui tenaga medis, dan memiliki tanggal review; bila tidak, fallback aman tampil.
8. Baseline data jurnal dilindungi dari perubahan tidak disengaja.
9. README menjelaskan instalasi, konfigurasi `.env`, migration, seeding, menjalankan aplikasi, dan menjalankan test.
10. Ada catatan bahwa proyek merupakan **implementasi/pengembangan sistem berdasarkan jurnal**, bukan validasi medis yang telah terbukti.

## 24. Instruksi untuk AI coding agent / Codex

1. Baca seluruh PRD sebelum menulis kode.
2. Terapkan **tepat** 2 role dan 13 halaman utama pada versi awal.
3. Gunakan data penyakit/gejala/rule pada bagian 10–11 sebagai satu-satunya baseline inferensi.
4. Jangan menambah penyakit, gejala, rule, probabilitas, AI model, atau obat resep yang tidak diminta.
5. Mulai dari migrations, seeders, autentikasi, lalu service Forward Chaining dengan unit tests.
6. Gunakan desain Modern Medical Clean dengan breakpoint responsif.
7. Sediakan fitur admin penanganan tetapi **jangan tampilkan draf** kepada pengguna.
8. Pastikan halaman hasil diagnosis memiliki `MATCH_SINGLE`, `MATCH_MULTIPLE`, `NO_MATCH` dengan copywriting aman.
9. Lindungi setiap endpoint sesuai role dan kepemilikan objek.
10. Buat README, `.env.example`, data seed jurnal, dan test yang bisa dijalankan ulang dengan Laravel 13.43.0, Livewire 4, Tailwind 4, dan MySQL.
11. Jika persyaratan medis belum memiliki data/sumber/approval, gunakan placeholder jelas — **jangan mengarang**.
12. Jangan menyatakan fitur siap produksi sebelum tes, privasi, dan persetujuan medis selesai.
13. Gunakan **proyek Laravel existing** (sudah ada `artisan` dan `composer.json`) dan **jangan membuat proyek Laravel baru**.
14. Tetapkan stack tanpa alternatif: **Laravel 13.43.0 + PHP 8.3+ + Blade + Livewire 4 + Tailwind CSS 4 + Vite + MySQL + Laravel session auth**.
15. Audit dependency dulu; instal hanya yang belum ada/kompatibel, pertahankan lockfiles, jangan gunakan `migrate:fresh` atau menimpa `.env`.
16. Bangun antarmuka server-rendered Blade + Livewire, **tanpa React, Inertia, Vue atau SPA/API publik**.

## 25. Referensi

### Sumber penelitian utama

Ni Wayan Priscila Yuni Praditya, Evi Purnamasari, Ricky Maulana Fajri (2025). “Perancangan Sistem Pakar Diagnosis Penyakit Kulit Dengan Menggunakan Algoritma Forward Chaining.” *Jurnal Ilmiah Informatika Global*, 16(1), 50–56. Sumber: PDF yang diunggah pengguna pada percakapan ini.

### Dokumentasi teknologi untuk keputusan stack final

- Laravel 13 deployment dan persyaratan PHP: https://laravel.com/framework/docs/13.x/deployment
- Laravel 13 frontend & Blade/Vite: https://laravel.com/framework/docs/13.x/frontend
- Laravel 13 starter kit Livewire 4: https://laravel.com/framework/docs/13.x/starter-kits
- Livewire 4 installation: https://livewire.laravel.com/docs/4.x/installation
- Versi Laravel 13.43.0: https://packagist.org/packages/laravel/framework

### Sumber tambahan untuk draf penanganan awal — di luar jurnal

- CDC, *How to Treat Chickenpox*: https://www.cdc.gov/chickenpox/treatment/ — hanya relevan jika kategori “cacar” kemudian dipastikan berarti varisela.
- CDC, *Preventing Scabies*: https://www.cdc.gov/scabies/prevention/index.html
- CDC, *Treatment of Scabies*: https://www.cdc.gov/scabies/treatment/
- NHS, *Pityriasis versicolor*: https://www.nhs.uk/conditions/pityriasis-versicolor/
- NHS, *Athlete's foot*: https://www.nhs.uk/conditions/athletes-foot/
- NHS, *Boils*: https://www.nhs.uk/conditions/boils/

**Catatan penutup:** Semua sumber eksternal untuk penanganan adalah referensi pengembangan dan harus diverifikasi kesesuaiannya dengan istilah penyakit, kondisi pengguna, dan konteks medis lokal. PRD ini tidak menggantikan review klinis.
