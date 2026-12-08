# SIM-RT — Sistem Informasi Manajemen Rumah Tangga RS

Aplikasi web responsif untuk **Bagian Rumah Tangga (RT) Rumah Sakit** guna menggantikan alur pencatatan manual (*foto barang → Google Drive → Spreadsheet*) dan pengajuan ruangan berbasis chat/kertas menjadi **satu sistem terpadu** yang ringkas, aman, nyaman dipakai lewat HP maupun komputer, dan tanpa panduan panjang.

Dibangun menggunakan **Laravel 13 (kompatibel PHP 8.3)**, **MySQL**, **Bootstrap 5**, **DataTables**, **Chart.js**, dan **SweetAlert2**.

---

## Arsitektur Peran (3-Level RBAC)

| Peran | Hak Akses Utama |
| :--- | :--- |
| **Super Admin (Owner)** | Kendali penuh sistem, eksklusif **Ganti Logo, Nama Instansi & Wallpaper Login tanpa koding**, manajemen seluruh akun (Admin & Petugas), serta **tersembunyi penuh dari akun Admin**. |
| **Admin Bagian RT** | **Dashboard Command Center** (grafik Chart.js, filter Tahun/Triwulan/Bulan, Mode TV, monitoring per ruangan, 5 pengajuan terbaru menunggu tindakan), **Approval Pengajuan Masuk** dengan otomatisasi stok & kondisi inventaris, **CRUD Master Inventaris & Kategori**, **Kelola Pengguna** (tambah/edit/reset password `12345`, tambah Jabatan & Role dinamis), serta **Ekspor Excel (`.xlsx`), CSV & Cetak A4**. |
| **Petugas Ruangan** | Fokus operasional ruangan: **Beranda Saya** (notifikasi otomatis pembaruan status dari Admin RT), **Buat Pengajuan** (*Permintaan Barang Baru* / *Aduan Barang Rusak* dengan foto kamera HP), **Riwayat & Status Pengajuan Saya** (edit/hapus saat masih `Menunggu`, baca Catatan Admin, tombol **Konfirmasi Diterima** saat `Disetujui`), dan **Ganti Password Mandiri**. *(Tidak dapat mengubah Master Inventaris maupun membuka menu Admin.)* |

---

## Fitur Utama

1. **Alur Pengajuan Barang & Aduan Kerusakan (End-to-End):**
   - **Petugas Ruangan:** Pilih jenis pengajuan (*Permintaan Barang Baru* atau *Aduan Barang Rusak*), pilih barang dari katalog inventaris **atau** ketik manual, isi jumlah, ruangan/unit, keterangan, dan ambil foto bukti langsung dari kamera HP (`accept="image/*" capture="environment"`).
   - **Edit & Hapus Mandiri:** Petugas dapat mengedit atau membatalkan pengajuan miliknya selama status masih `Menunggu`.
   - **Approval Admin RT & Otomatisasi Inventaris (Transaksi Atomik):**
     - **Setujui (`Disetujui`):** Admin mengisi *Jumlah Disetujui* & *Catatan Admin*. Untuk *Permintaan Barang Baru* yang terhubung ke inventaris, **stok otomatis berkurang** dengan validasi ketat agar **stok tidak boleh minus**. Untuk *Aduan Barang Rusak* yang terhubung ke inventaris, **kondisi barang otomatis berubah menjadi `Perlu Perbaikan`**.
     - **Tolak (`Ditolak`):** Admin wajib mengisi alasan penolakan pada *Catatan Admin*.
     - **Selesai (`Selesai`):** Melalui konfirmasi penerimaan oleh Petugas (**Konfirmasi Diterima**) maupun penyelesaian langsung oleh Admin RT. Untuk *Aduan Barang Rusak*, kondisi barang di inventaris otomatis diperbarui kembali menjadi `Baik` (atau sesuai pilihan hasil perbaikan Admin RT).
   - **Proteksi Arsip Tiket:** Tiket yang sudah `Disetujui` atau `Selesai` dilindungi dari penghapusan oleh Admin biasa agar histori laporan & pemotongan stok tetap akurat.
   - **Notifikasi Otomatis:** Badge jumlah pengajuan `Menunggu` di Sidebar Admin RT, dan alert notifikasi otomatis di Beranda Petugas saat ada pembaruan status yang belum dibaca.
2. **Dashboard Command Center & Master Inventaris:**
   - 4 KPI bergaris atas warna + Kartu Tiket Pengajuan + Tabel **5 Pengajuan Terbaru Menunggu Tindakan** lengkap tombol cepat **Tinjau**.
   - 3 Grafik Chart.js interaktif (Donut Kondisi, Bar Kategori, Tren 6 Bulan), Filter Tahun Acuan / Triwulan I–IV / Januari–Desember, **Mode TV (Fullscreen)**, dan Grid Monitoring Kondisi per Ruangan.
   - Form 1 halaman Catat & Edit Barang dengan kode otomatis sesuai kategori dinamis, kamera HP + live preview, Modal Detail foto penuh, **Cetak Label Aset ber-QR Code**, serta **Pindai QR Kamera HP / Cari Kode Barang** langsung dari bar atas.
   - Filter **Tahun Acuan otomatis** (menyesuaikan dari tahun data pertama hingga tahun berjalan, sehingga tahun baru seperti 2027 muncul otomatis).
3. **Laporan & Ekspor Terpadu:**
   - **Master Inventaris:** Ekspor **Excel `.xlsx`** (fit-to-1-page-wide Landscape, header warna, border, warna kondisi), **CSV** (UTF-8 BOM, pemisah `;`), dan **Cetak Laporan A4**.
   - **Rekap Riwayat Pengajuan:** Ekspor **Excel `.xlsx`** dan **CSV** terfilter berdasarkan status, jenis pengajuan, dan rentang tanggal.
4. **Kustomisasi, Profil & UI Modern:**
   - **Profil & Foto Pengguna Mandiri:** Semua pengguna (Petugas, Admin, Super Admin) dapat mengganti foto profil (kamera/galeri + live preview), nama, nomor HP, serta kata sandi pribadi secara mandiri.
   - **Pengalaman Tanpa Panduan Panjang & Mudah Didemo:** Halaman login bergaya RSUD Cengkareng dilengkapi **Akses Cepat Demo (1 Klik)** untuk Super Admin, Admin RT, dan Petugas (otomatis tersembunyi di mode produksi), serta **Panduan Cepat 30 Detik** yang tampil otomatis sekali saat login pertama sesuai peran.
   - Sidebar kiri modern bernuansa biru langit yang dapat disembunyikan (collapsible) di desktop, jam WIB live, **Mode Terang & Mode Langit**, DataTables (`10/25/50/100/Semua`), popup **SweetAlert2**, Master Kategori/Jabatan/Role dinamis, serta Ganti Logo & Wallpaper Login tanpa koding.
5. **Keamanan Ketat:**
   - Anti SQL Injection (100% Eloquent ORM terparameter) & Anti XSS.
   - **Auto-Logout 30 Menit Idle** (server-side middleware + client-side idle watcher + `SESSION_LIFETIME=30`).
   - **Anti Brute-Force Login** (`RateLimiter` maks. 5x gagal/menit).
   - **Anti Path Probing:** URL halaman asing seperti `/admin` atau `/wp-admin` otomatis memutus sesi dan melempar ke `/login`.
   - **Anti IDOR & Race Condition:** Validasi kepemilikan tiket, proteksi stok atomik (`lockForUpdate`), dan HTTP Security Headers.

---

## Prasyarat Sistem

- **PHP 8.3+** (ekstensi `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `zip`)
- **Composer 2.x**
- **MySQL 8.0+ / MariaDB** (Laragon / XAMPP)

---

## Panduan Instalasi Cepat

```bash
# 1. Clone repository
git clone https://github.com/wesahandika/sim-rt.git
cd sim-rt

# 2. Install dependensi Laravel
composer install

# 3. Salin konfigurasi environment
cp .env.example .env
# (Windows PowerShell/CMD: copy .env.example .env)

# 4. Buat database MySQL bernama `sim_rt`
# Sesuaikan DB_USERNAME & DB_PASSWORD di .env bila berbeda dari default Laragon (root / kosong)

# 5. Generate application key
php artisan key:generate

# 6. Jalankan migrasi & seeder data awal (akun demo, kategori, jabatan, role, 10 barang + gambar, 5 tiket pengajuan)
php artisan migrate --seed

# 7. Hubungkan public storage symlink agar foto tampil
php artisan storage:link

# 8. Jalankan aplikasi (atau akses langsung via Apache VirtualHost Laragon, mis. http://localhost:8080)
php artisan serve
```

---

## Akun Demo Siap Uji (Password default: `password123`)

| Nama | Role | Email | Password |
| :--- | :--- | :--- | :--- |
| **Hendra Kusuma, S.E.** | Super Admin (Owner) | `admin@simrt.rsud.id` | `password123` |
| **Budi Santoso** | Admin Bagian RT | `budi.rt@simrt.rsud.id` | `password123` |
| **Rina Wulandari** | Petugas Ruangan | `petugas@simrt.rsud.id` | `password123` |

---

## Pengujian Otomatis

```bash
php artisan test
```

Dokumentasi sistematis tahapan SDLC dan peran tools AI tersedia di [`proses_pengerjaan_ai.txt`](proses_pengerjaan_ai.txt).

---

## Identitas Pengembang

- **Nama:** Wesa Handika
- **Email:** wesa.handika59@gmail.com
- **No. HP / WhatsApp:** 087766562197
- **GitHub:** https://github.com/wesahandika
