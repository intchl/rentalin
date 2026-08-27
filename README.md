# Rentalin - Sistem Manajemen & Rental Mobil Berbasis Web

Aplikasi ini mencakup alur operasional rental mobil dari sisi Pelanggan (katalog, validasi jadwal sewa, pengembalian unit mandiri, dan cetak invoice) hingga sisi Administrator (kelola armada, pemantauan sewa aktif & overdue, rekapitulasi pengembalian & pendapatan, serta manajemen data pelanggan).

---

## Tools, Framework, & Library yang Digunakan

- Backend Framework: Laravel 10 (PHP 8.2)
- Database Engine: MySQL
- Frontend Architecture: Laravel Blade & Bootstrap 5
- UI Icons: Bootstrap Icons

---

## Fitur Utama Sistem

### 1. Sisi Pengguna (Pelanggan / Customer)

- Autentikasi & Registrasi: Form pendaftaran pelanggan dilengkapi data Nomor Telepon, Alamat, dan Nomor SIM.
- Katalog Unit & Validasi Jadwal Real-time: Pengecekan otomatis ketersediaan armada agar tidak terjadi bentrok jadwal peminjaman (schedule overlapping).
- Riwayat Sewa Saya: Pemantauan status unit yang sedang disewa.
- Pengembalian Unit Mandiri: Verifikasi nomor plat fisik kendaraan secara tepat sebelum menyelesaikan transaksi sewa.
- Sistem Perhitungan Biaya & Denda:
    - Tarif sewa dasar dihitung per 24 jam (1 hari penuh).
    - Kelebihan waktu dihitung otomatis sebesar 5% per jam dari tarif harian unit mobil.
    - Terdapat batas plafon pembulatan otomatis ke 1 hari sewa jika kelebihan jam mencapai >= 20 jam (100%).
- Invoice Digital: Bukti rincian pembayaran yang dilengkapi fitur cetak struk langsung.

### 2. Sisi Administrator

- Dashboard Ringkasan: Statistik ketersediaan armada, total transaksi aktif, dan akumulasi pendapatan.
- Kelola Mobil (CRUD): Tambah, edit tarif sewa, kelola plat nomor, dan hapus unit armada dilengkapi filter status (Tersedia / Sedang Disewa).
- Data Sewa Aktif: Pemantauan jadwal peminjaman berjalan serta deteksi otomatis status Overdue (melewati batas waktu).
- Rekapitulasi Pengembalian: Laporan transaksi selesai beserta akumulasi total omset sewa yang diterima.
- Data Pelanggan: Rekapitulasi informasi pengguna terdaftar beserta kontak telepon/WhatsApp, nomor SIM, alamat, dan total pemesanan.

---

## Panduan Instalasi & Menjalankan Project

1. Clone Repository:
2. Install Dependency PHP
3. Konfigurasi Environment (.env). Sesuaikan pengaturan koneksi database pada file .env

4. Setup Database:

- Buat database baru bernama 'rentalin' di MySQL / phpMyAdmin.
- Import file 'rentalin.sql' yang telah disediakan di dalam direktori utama project ke database 'rentalin'.

5. Jalankan Server Lokal:
   php artisan serve

Akses aplikasi melalui browser pada tautan: http://127.0.0.1:8000

---

## Kredensial Akun Pengujian (Demo Login)

Untuk memudahkan evaluasi dan pengujian sistem, silakan gunakan akun demo yang sudah tersedia di database:

- Administrator
    - Email: admin@rentalin.id
    - Password: password
    - Keterangan: Akses penuh panel admin, kelola armada, & rekapitulasi

- User
    - Email: budi@gmail.com
    - Password: password

- User
    - Email: siti@gmail.com
    - Password: rahma123

- User
    - Email: asep@gmail.com
    - Password: asep123
