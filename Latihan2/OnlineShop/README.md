# tokOnline — Latihan 2B PBKK
CodeIgniter 3.1.13, MySQL, SB Admin 2 CSS dengan tema oranye. Data dan pembayaran simulasi.

## Instalasi
Gunakan salinan bersih CodeIgniter 3.1.13 (atau salin latihan1, lalu hapus controller Home, Auth, Produk dan model/view lama). Salin assets dari latihan1. Overlay isi ZIP. Pastikan config.php base_url http://localhost/tokOnline/, sess_cookie_name tokonline_session, csrf_cookie_name tokonline_csrf, csrf_protection TRUE, encryption_key unik. database.php: db_tokonline, root, password sesuai XAMPP. Import database.sql dari halaman utama phpMyAdmin. Pastikan uploads dapat ditulis. Untuk PHP 8.2 gunakan pengaturan warning deprecated seperti latihan1.

Demo: admin / Toko123! atau pelanggan / Toko123!. Jangan gunakan data pembayaran asli; bukti demo tersimpan di folder uploads publik. Tidak untuk produksi. Produk dihapus secara logis agar riwayat pesanan tetap utuh. Tidak ada pembatalan atau pengembalian stok otomatis. Foto awal menggunakan placeholder. Uji login, katalog, keranjang, checkout, unggah bukti, verifikasi, status, CRUD sebelum dikumpulkan.
