# Koperasi Merah Putih

Sistem manajemen digital untuk **Koperasi Merah Putih** — sebuah koperasi RW yang mengelola simpanan, pinjaman, produk UMKM warga, transaksi kas, rapat, dan estimasi SHU (Sisa Hasil Usaha). Dibangun dengan Laravel 12, Blade, Tailwind CSS, dan SQLite.

---

## Fitur Utama

### Modul Admin (Backend Lengkap)

| Modul | Status | Deskripsi |
|-------|--------|-----------|
| **Dashboard** | ✅ | Statistik real-time: anggota aktif, total simpanan, pinjaman berjalan, produk UMKM, arus kas bulanan |
| **Manajemen Anggota** | ✅ | CRUD anggota dengan nomor unik otomatis, filter status, pencarian |
| **Simpanan** | ✅ | Catat simpanan pokok, wajib, dan sukarela per anggota dengan summary card |
| **Pinjaman** | ✅ | Pengajuan pinjaman dengan bunga & tenor, auto-generate jadwal angsuran, pembayaran inline |
| **Produk UMKM** | ✅ | Katalog produk dengan kategori, stok, stok minimum, filter stok rendah |
| **Transaksi Kas** | ✅ | Pencatatan kas masuk & keluar dengan kategori, saldo otomatis |
| **Laporan** | ✅ | Laporan anggota, simpanan, pinjaman, transaksi kas, dan estimasi SHU |
| **Rapat & Keputusan** | ✅ | Jadwal rapat, notulen, dan tindak lanjut keputusan |
| **Pengaturan (Tabbed UI)** | ✅ | Konfigurasi parameter koperasi dengan 3 kategori tab modern |

### Fitur Premium & Visual Baru

Sistem kini dilengkapi serangkaian modul premium dengan estetika premium yang memperluas fungsionalitas koperasi RW:

- **Visual Arus Kas Terintegrasi (Dashboard)** — Grafik area ganda interaktif berbasis ApexCharts yang menyajikan tren kas masuk & kas keluar 15 hari terakhir dengan data pengisi otomatis (*backfilling*).
- **Simulator Finansial Interaktif (Welcome Screen)** — Fitur simpanan terproyeksi SHU bunga 8.2% & simulasi angsuran pinjaman dilengkapi **Tabel Amortisasi Cicilan** responsif (Vanilla JS).
- **Profil Anggota 360 Derajat** — Panel ringkasan data pribadi anggota, akumulasi total simpanan (pokok/wajib/sukarela), sisa tagihan aktif (*outstanding loan*), dan kartu riwayat transaksi keuangan.
- **Kalkulator Simulasi Pinjaman Admin** — Panel khusus pengurus untuk memproyeksikan jadwal tagihan bulanan langsung sebelum pengajuan disetujui.
- **Distribusi SHU Otomatis & Proporsional** — Modul pembagian hasil usaha koperasi RW yang dibagi secara proporsional ke *Simpanan Sukarela* setiap anggota aktif, dilengkapi auto-debit kas pengeluaran koperasi.
- **Dasbor Jatuh Tempo & WhatsApp Reminder** — Panel pemantau tunggakan dan tagihan 7 hari ke depan dengan tombol integrasi **WhatsApp Web** untuk mengirim pesan tagihan terformat otomatis.
- **Sistem Notifikasi Toast Global** — Notifikasi pop-up cantik global dengan micro-animation menggantikan alert standar peramban.

### Fitur Teknis Utama

- **Auto-generate angsuran** — saat pinjaman disetujui, sistem otomatis membuat jadwal angsuran per bulan
- **Auto-catat transaksi kas** — pembayaran angsuran otomatis mencatat ke kas masuk
- **Estimasi SHU** — perhitungan otomatis berdasarkan pendapatan + bunga pinjaman - pengeluaran
- **Stok warning** — indikator visual saat stok produk di bawah minimum
- **Validasi Bahasa Indonesia** — semua pesan error dan form dalam Bahasa Indonesia
- **Export PDF & Excel** — laporan anggota, simpanan, pinjaman, transaksi kas, dan SHU bisa diunduh via tombol PDF/Excel
- **Data demo** — `php artisan db:seed --class=DemoDataSeeder` mengisi 20 anggota, simpanan, pinjaman+angsuran, produk, transaksi, dan rapat

---

## Stack Teknologi

| Komponen | Versi |
|----------|-------|
| Laravel | 12.x |
| PHP | 8.2+ |
| Database | SQLite (default) / MySQL (opsional) |
| Frontend | Blade + Tailwind CSS 4 + Vite |
| Export | barryvdh/laravel-dompdf + maatwebsite/excel |

---

## Skema Database

```
members              → Data anggota koperasi
savings              → Simpanan pokok, wajib, sukarela
loans                → Pengajuan & data pinjaman
loan_installments    → Jadwal angsuran per bulan
product_categories   → Kategori produk UMKM
products             → Katalog produk warga
transactions         → Kas masuk & keluar
meetings             → Jadwal & notulen rapat
meeting_decisions    → Keputusan & tindak lanjut
cooperative_settings → Konfigurasi parameter koperasi
users                → Admin koperasi
```

---

## Instalasi

### Prasyarat

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (sudah built-in di PHP)

### Langkah Instalasi

```bash
# 1. Clone & masuk ke direktori
cd koperasi

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node.js
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Jalankan migrasi database
php artisan migrate

# 7. Jalankan seeder (membuat admin default + pengaturan koperasi)
php artisan db:seed

# 8. Build asset frontend
npm run build

# 9. Jalankan server
php artisan serve --port=8080
```

### Akses Aplikasi

| URL | Keterangan |
|-----|------------|
| `http://localhost:8080` | Landing page Koperasi Merah Putih |
| `http://localhost:8080/admin/login` | Login admin |

### Kredensial Admin Default

```
Email:    admin@koperasimerahputih.test
Password: password
```

---

## Struktur Direktori Penting

```
app/
├── Http/
│   ├── Controllers/Admin/    # 11 controller modul admin
│   └── Requests/Admin/       # 15 form request validasi
├── Models/                   # 10 Eloquent model dengan relasi

database/
├── migrations/               # 10 file migration
└── seeders/                  # AdminSeeder + SettingSeeder

resources/
├── views/
│   ├── admin/                # Views modul admin
│   │   ├── dashboard.blade.php
│   │   ├── members/
│   │   ├── savings/
│   │   ├── loans/
│   │   ├── transactions/
│   │   ├── products/
│   │   ├── meetings/
│   │   ├── reports/
│   │   └── settings/
│   ├── components/
│   │   └── admin/layouts/app.blade.php   # Layout sidebar
│   └── welcome.blade.php     # Landing page
├── css/app.css
└── js/app.js

routes/web.php                # Semua route aplikasi
```

---

## Route Reference

### Admin Routes

```
GET  /admin/login              → Login form
POST /admin/login              → Proses login
POST /admin/logout             → Logout

GET  /admin/dashboard          → Dashboard utama & Grafik Arus Kas

GET  /admin/members            → Daftar anggota
GET  /admin/members/create     → Form tambah anggota
POST /admin/members            → Simpan anggota baru
GET  /admin/members/{id}       → Detail profil 360 & riwayat keuangan anggota [NEW]
GET  /admin/members/{id}/edit  → Form edit anggota
PUT  /admin/members/{id}       → Update anggota
DELETE /admin/members/{id}     → Hapus anggota

GET  /admin/savings            → Daftar simpanan
GET  /admin/savings/create     → Form catat simpanan
POST /admin/savings            → Simpan simpanan
GET  /admin/savings/{id}/edit  → Form edit simpanan (Fixed bug) [NEW]
PUT  /admin/savings/{id}       → Update simpanan [NEW]
DELETE /admin/savings/{id}     → Hapus simpanan [NEW]

GET  /admin/loans/simulator    → Kalkulator Simulasi Pinjaman Admin [NEW]
GET  /admin/loans              → Daftar pinjaman
GET  /admin/loans/create       → Form ajukan pinjaman
POST /admin/loans              → Simpan pinjaman
GET  /admin/loans/{id}         → Detail pinjaman + angsuran
GET  /admin/loans/{id}/edit    → Form edit pinjaman
PUT  /admin/loans/{id}         → Update pinjaman
DELETE /admin/loans/{id}       → Hapus pinjaman

POST /admin/loans/{id}/installments/{inst}/pay
                               → Bayar angsuran

GET  /admin/transactions       → Daftar transaksi kas
GET  /admin/transactions/create → Form catat transaksi
POST /admin/transactions       → Simpan transaksi
GET  /admin/transactions/{id}/edit → Form edit transaksi
PUT  /admin/transactions/{id}  → Update transaksi
DELETE /admin/transactions/{id} → Hapus transaksi

GET  /admin/products           → Daftar produk UMKM
GET  /admin/products/create    → Form tambah produk
POST /admin/products           → Simpan produk
GET  /admin/products/{id}/edit → Form edit produk
PUT  /admin/products/{id}      → Update produk
DELETE /admin/products/{id}    → Hapus produk

GET  /admin/meetings           → Daftar rapat
GET  /admin/meetings/create    → Form jadwalkan rapat
POST /admin/meetings           → Simpan rapat
GET  /admin/meetings/{id}      → Detail rapat + keputusan
GET  /admin/meetings/{id}/edit → Form edit rapat
PUT  /admin/meetings/{id}      → Update rapat
DELETE /admin/meetings/{id}    → Hapus rapat

POST /admin/meetings/{id}/decisions
                               → Tambah keputusan rapat
PUT  /admin/decisions/{id}     → Update keputusan
DELETE /admin/decisions/{id}   → Hapus keputusan

GET  /admin/reports/members    → Laporan anggota
GET  /admin/reports/savings    → Laporan simpanan
GET  /admin/reports/loans      → Laporan pinjaman
GET  /admin/reports/transactions → Laporan transaksi kas
GET  /admin/reports/shu        → Estimasi & Distribusi SHU
POST /admin/reports/shu/distribute → Proses Distribusi SHU Otomatis [NEW]

GET  /admin/settings           → Pengaturan koperasi (Tabbed UI)
PUT  /admin/settings           → Update pengaturan
```

---

## Development

Tersedia beberapa perintah instan berbasis Composer untuk mempermudah alur kerja pengembangan dan pengujian:

### Perintah Utama

| Perintah | Deskripsi |
|----------|-----------|
| `composer setup` | Melakukan instalasi penuh (composer install, copy .env, key:generate, migrasi database, npm install, & build) |
| `composer dev` | Menjalankan 4 proses paralel sekaligus dalam satu terminal: `artisan serve` + `queue:listen` + `pail` + `npm run dev` |
| `composer test` | Membersihkan cache konfigurasi lalu menjalankan seluruh suite pengujian PHPUnit |
| `npm run build` | Melakukan build aset produksi frontend (Vite) |

### Development Server Manual

Jika ingin menjalankan server secara manual di terminal terpisah:

```bash
# Terminal 1 - Laravel server
php artisan serve --port=8080

# Terminal 2 - Vite dev server (untuk hot reload CSS/JS)
npm run dev
```

### Build Production

```bash
npm run build
```

### Testing

```bash
# Menjalankan seluruh test suite
composer test

# Menjalankan kelas pengujian tertentu
php artisan test --filter=AdminAuthTest
```

---

## Konfigurasi Database

Secara default menggunakan SQLite. Untuk MySQL, ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=koperasi
DB_USERNAME=root
DB_PASSWORD=
```

---

## Pengaturan Koperasi (dinamis)

Parameter berikut dapat diubah melalui menu **Pengaturan** di dashboard admin:

| Parameter | Key | Default |
|-----------|-----|---------|
| Nama Koperasi | `cooperative_name` | Koperasi Merah Putih |
| Alamat | `cooperative_address` | — |
| Telepon | `cooperative_phone` | — |
| Simpanan Pokok | `saving_pokok_amount` | 50000 |
| Simpanan Wajib | `saving_wajib_amount` | 25000 |
| Max Tenor Pinjaman | `loan_max_tenor` | 36 |
| Max Bunga Pinjaman | `loan_max_interest` | 24 |
| Estimasi SHU | `shu_rate` | 5% |

---

## Catatan

- Data demo tersedia via `php artisan db:seed --class=DemoDataSeeder` — mengisi anggota, simpanan, pinjaman+angsuran, produk, transaksi, dan rapat (sudah otomatis terpanggil dari `DatabaseSeeder`).
- Export PDF & Excel sudah aktif untuk semua laporan via tombol di halaman masing-masing.
- Aplikasi ini dirancang untuk **single admin** tanpa role-based access control.

---

## Lisensi

Proyek ini untuk keperluan internal Koperasi Merah Putih.
