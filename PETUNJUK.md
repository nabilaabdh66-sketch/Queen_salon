# Queen Salon (pink - putih - emas)

Website salon dinamis: halaman depan (info salon, layanan & harga, pesan langsung), cek status pesanan, dan panel admin.
Teknologi: PHP + MySQL (XAMPP). Tidak perlu import SQL, database dibuat otomatis oleh install.php.

## Cara memasang (XAMPP)
1. **Extract** zip (klik kanan -> Extract All). Jangan buka dari dalam zip.
2. Salin folder `queen_salon` ke `C:\xampp\htdocs\` (hasilnya `C:\xampp\htdocs\queen_salon\index.php`).
3. Di XAMPP Control Panel, **Start** Apache dan MySQL.
4. Buka `http://localhost/queen_salon/install.php`, isi username dan password admin, klik **Instal Sekarang**.
5. Setelah berhasil, **hapus file `install.php`**.
6. Website: `http://localhost/queen_salon/`  |  Admin: `http://localhost/queen_salon/admin/login.php`

Jika MySQL Anda memakai password, ubah `config.php`.

## Fitur
- Beranda bertema pink-putih-emas, responsif, dengan animasi halus.
- Informasi salon (alamat, jam buka, kontak, Instagram) dari database.
- Layanan & harga per kategori, filter kategori, tombol **Pesan** langsung membuka formulir.
- Jam pemesanan dinamis: hanya jam yang masih tersedia, jadwal penuh otomatis dikunci.
- Setelah memesan, pelanggan mendapat **kode pesanan** dan tombol konfirmasi WhatsApp.
- Halaman **Cek Pesanan** (kode + nomor WhatsApp).
- Admin: dashboard & grafik 7 hari, kelola pesanan (ubah status, WhatsApp pelanggan, hapus),
  kelola layanan & harga (tambah/ubah/hapus/nonaktifkan/tandai terlaris), edit info salon,
  atur jam buka-tutup dan kapasitas per jam, ganti password.
- Keamanan: password_hash, prepared statement, token CSRF, batas percobaan login dan pemesanan, escape output.

## Yang perlu Anda ubah
Data awal hanya contoh. Setelah login admin, buka **Info Salon** dan isi alamat, nomor WhatsApp
(format 62xxxxxxxxxx), Instagram, dan teks tentang salon. Buka **Layanan & Harga** untuk menyesuaikan layanan dan harga.
