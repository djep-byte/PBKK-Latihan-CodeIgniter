# PBKK — Latihan Framework CodeIgniter

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1.13-EF4223?logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-Framework-7952B3?logo=bootstrap&logoColor=white)

Repository tugas mata kuliah Pemrograman Berbasis Kerangka Kerja (PBKK), Departemen Teknik Informatika, Institut Teknologi Sepuluh Nopember.

Repository ini berisi implementasi framework CodeIgniter dalam pengembangan tiga aplikasi berbasis web menggunakan arsitektur Model-View-Controller (MVC).

## Struktur Repository

```text
PBKK-Latihan-CodeIgniter/
├── Latihan1/
├── Latihan2/
│   ├── SistemAkademik/
│   └── OnlineShop/
├── .gitignore
└── README.md
```

## Latihan 1 — Sistem Manajemen Produk

Aplikasi berbasis web untuk mengelola data produk menggunakan framework CodeIgniter.

### Fitur

- Implementasi arsitektur MVC.
- Routing dan Controller.
- Integrasi Bootstrap dan SB Admin 2.
- Create, Read, Update, Delete (CRUD).
- Upload gambar produk.
- Autentikasi pengguna.
- Dashboard administrator.

**Database:** `db_produk`

---

## Latihan 2A — Sistem Akademik (SIAKAD)

Sistem informasi akademik yang mendukung pengelolaan kegiatan akademik dengan tiga role pengguna, yaitu administrator, dosen, dan mahasiswa.

### Administrator

- Manajemen data mahasiswa.
- Manajemen data dosen.
- Manajemen data mata kuliah.

### Dosen

- Melihat data mahasiswa.
- Pengelolaan nilai mahasiswa.

### Mahasiswa

- Pengisian Kartu Rencana Studi (KRS).
- Validasi maksimal 24 SKS.
- Validasi bentrok jadwal.
- Melihat Kartu Hasil Studi (KHS).
- Melihat Indeks Prestasi Semester.

**Database:** `db_akademik`

---

## Latihan 2B — tokOnline

Aplikasi e-commerce berbasis web dengan antarmuka bertema oranye yang mendukung proses transaksi antara pelanggan dan administrator.

### Pelanggan

- Registrasi dan autentikasi.
- Katalog produk.
- Pencarian produk.
- Keranjang belanja.
- Checkout pesanan.
- Upload bukti pembayaran.
- Riwayat pesanan.

### Administrator

- Dashboard penjualan.
- Manajemen data produk.
- Upload gambar produk.
- Manajemen stok.
- Manajemen pesanan.
- Verifikasi pembayaran.
- Pembaruan status pengiriman.

**Database:** `db_tokonline`

Sistem pembayaran menggunakan simulasi transfer bank untuk keperluan praktikum.

---

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| CodeIgniter 3.1.13 | Backend Framework |
| PHP 8.2 | Programming Language |
| MySQL / MariaDB | Database |
| Bootstrap | Frontend Framework |
| SB Admin 2 | Admin Dashboard Template |
| HTML | Web Structure |
| CSS | Web Styling |
| JavaScript | Web Interactivity |
| XAMPP | Local Development Environment |

## Panduan Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/djep-byte/PBKK-Latihan-CodeIgniter.git
```

### 2. Pindahkan Project

Salin folder aplikasi yang ingin dijalankan ke direktori XAMPP.

```text
C:\xampp\htdocs\
```

### 3. Jalankan XAMPP

Aktifkan layanan Apache dan MySQL melalui XAMPP Control Panel.

### 4. Import Database

Buka phpMyAdmin.

```text
http://localhost/phpmyadmin/
```

Import file `database.sql` dari masing-masing aplikasi ke database yang sesuai.

| Aplikasi | Database |
|---|---|
| Latihan 1 | db_produk |
| Sistem Akademik | db_akademik |
| tokOnline | db_tokonline |

### 5. Konfigurasi Aplikasi

Buka direktori konfigurasi pada masing-masing aplikasi.

```text
application/config/
```

Salin file konfigurasi berikut.

```text
config.example.php   -> config.php
database.example.php -> database.php
```

Sesuaikan konfigurasi dengan lingkungan lokal, meliputi:

- Base URL.
- Encryption Key.
- Database Hostname.
- Database Username.
- Database Password.
- Database Name.

### 6. Jalankan Aplikasi

Apabila folder aplikasi diberi nama `latihan1`, `akademik`, dan `tokOnline`, akses aplikasi melalui browser menggunakan URL berikut.

| Aplikasi | URL |
|---|---|
| Latihan 1 | http://localhost/latihan1/ |
| Sistem Akademik | http://localhost/akademik/ |
| tokOnline | http://localhost/tokOnline/ |

## Akun Demo

| Aplikasi | Role | Username | Password |
|---|---|---|---|
| Latihan 1 | Admin | admin | Admin123! |
| SIAKAD | Admin | admin | Akademik123! |
| SIAKAD | Dosen | dosen | Akademik123! |
| SIAKAD | Mahasiswa | mahasiswa | Akademik123! |
| tokOnline | Admin | admin | Toko123! |
| tokOnline | Pelanggan | pelanggan | Toko123! |

Seluruh akun demo disediakan untuk keperluan demonstrasi dan pengujian lokal.

## Dokumentasi
<img width="1280" height="579" alt="image" src="https://github.com/user-attachments/assets/aa99cb24-ed30-438a-a4fd-c9fedb9e8b0d" />
latihan 1
<img width="1280" height="714" alt="image" src="https://github.com/user-attachments/assets/9b085c17-5817-45d7-af9f-534df959af5c" />
latihan 2 - SIAKAD
<img width="1280" height="621" alt="image" src="https://github.com/user-attachments/assets/fb2ad0d1-5e9f-4371-9ee3-43f58e71eb95" />
latihan 2 - tokOnline
