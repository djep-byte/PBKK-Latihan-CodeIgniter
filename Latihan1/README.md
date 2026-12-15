# Latihan 1 PBKK — Manajemen Produk
Overlay untuk CodeIgniter 3.1.13 dan SB Admin 2 v4.1.4 yang sudah terpasang.
1. Backup folder latihan1. Salin folder application dan uploads ke C:\xampp\htdocs\latihan1, gabungkan dan replace file yang sama.
2. Import database.sql melalui phpMyAdmin. SQL tidak menghapus data lama.
3. Pertahankan database.php, autoload.php dan base_url yang sudah bekerja. Default controller home.
4. Di application/config/config.php set $config['csrf_protection'] = TRUE; dan $config['encryption_key'] ke string acak panjang. Untuk localhost gunakan cookie_secure FALSE. Session default files harus bisa ditulis.
5. Buka http://localhost/latihan1/ dan login admin / Admin123! (akun demo lokal, jangan deploy dengan password ini).
6. Tes tambah, edit, hapus, upload, logout, dan akses produk setelah logout.
PHP syntax diperiksa; belum diuji langsung dengan XAMPP/MySQL pengguna. CI3/PHP 8.2 dapat menghasilkan warning deprecated. Jangan gunakan untuk produksi tanpa pembaruan dan pengujian keamanan.
