<?php
// Penginstal sekali pakai: membuat database queen_salon, tabel, data contoh, dan akun admin.
require_once __DIR__ . '/config.php';
$lock = __DIR__ . '/installed.lock';
$msg = '';
$done = false;

if (file_exists($lock)) {
    $msg = 'Instalasi sudah pernah dilakukan. Hapus file install.php (dan installed.lock jika ingin menginstal ulang).';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? 'admin');
    $pass = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $user)) $msg = 'Username 3-30 karakter (huruf, angka, underscore).';
    elseif (strlen($pass) < 6) $msg = 'Password admin minimal 6 karakter.';
    else {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . DB_NAME . '`');

            $pdo->exec("CREATE TABLE IF NOT EXISTS admin_user (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS layanan (
                id INT AUTO_INCREMENT PRIMARY KEY,
                kategori VARCHAR(60) NOT NULL,
                nama VARCHAR(120) NOT NULL,
                deskripsi TEXT,
                harga INT NOT NULL DEFAULT 0,
                durasi INT NOT NULL DEFAULT 60,
                populer TINYINT(1) NOT NULL DEFAULT 0,
                aktif TINYINT(1) NOT NULL DEFAULT 1
            ) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS pesanan (
                id INT AUTO_INCREMENT PRIMARY KEY,
                kode CHAR(8) NOT NULL UNIQUE,
                nama VARCHAR(80) NOT NULL,
                hp VARCHAR(20) NOT NULL,
                id_layanan INT NOT NULL,
                harga INT NOT NULL DEFAULT 0,
                tanggal DATE NOT NULL,
                jam TIME NOT NULL,
                catatan VARCHAR(255) NOT NULL DEFAULT '',
                status ENUM('menunggu','dikonfirmasi','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
                dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_slot (tanggal, jam),
                FOREIGN KEY (id_layanan) REFERENCES layanan(id)
            ) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS pengaturan (
                kunci VARCHAR(50) PRIMARY KEY,
                nilai TEXT
            ) ENGINE=InnoDB");

            $st = $pdo->prepare('INSERT INTO admin_user (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)');
            $st->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);

            if ((int)$pdo->query('SELECT COUNT(*) FROM layanan')->fetchColumn() === 0) {
                $data = [
                    ['Make Up', 'Make Up Natural', 'Tampilan segar dan natural untuk aktivitas harian atau foto.', 150000, 60, 0],
                    ['Make Up', 'Make Up Pesta', 'Make up glam tahan lama untuk acara pesta dan undangan.', 250000, 90, 1],
                    ['Make Up', 'Make Up Wisuda', 'Make up flawless dan nyaman untuk hari wisuda.', 250000, 90, 0],
                    ['Make Up', 'Make Up Lamaran', 'Make up lembut dan elegan untuk acara lamaran.', 400000, 120, 0],
                    ['Bridal', 'Make Up Wedding', 'Make up pengantin lengkap dengan touch up saat acara.', 1500000, 180, 1],
                    ['Bridal', 'Paket Bridal Lengkap', 'Make up, hairdo, dan perawatan pra-pernikahan dalam satu paket.', 3000000, 300, 0],
                    ['Hair', 'Hairdo / Sanggul Modern', 'Penataan rambut elegan sesuai tema acara Anda.', 150000, 60, 0],
                    ['Hair', 'Creambath', 'Perawatan akar dan kulit kepala agar rambut sehat berkilau.', 100000, 60, 0],
                    ['Hair', 'Hair Spa', 'Perawatan intensif untuk rambut kering dan rusak.', 180000, 75, 1],
                    ['Perawatan', 'Facial Glow', 'Pembersihan dan perawatan wajah untuk kulit cerah dan segar.', 200000, 60, 0],
                    ['Perawatan', 'Lulur & Spa Badan', 'Perawatan tubuh yang menenangkan dan menghaluskan kulit.', 250000, 90, 0],
                    ['Nail', 'Manicure & Pedicure', 'Perawatan kuku tangan dan kaki yang rapi dan bersih.', 150000, 75, 0],
                    ['Nail', 'Nail Art', 'Desain kuku cantik sesuai selera Anda.', 150000, 60, 0],
                ];
                $ins = $pdo->prepare('INSERT INTO layanan (kategori, nama, deskripsi, harga, durasi, populer) VALUES (?,?,?,?,?,?)');
                foreach ($data as $d) $ins->execute($d);
            }

            $defaults = [
                'nama_salon' => 'Queen Salon',
                'tagline' => 'Tampil Cantik Bak Ratu',
                'tentang' => "Queen Salon hadir untuk membuat setiap pelanggan merasa istimewa. Kami menggabungkan keahlian make up artist dan penata rambut berpengalaman dengan suasana yang nyaman dan higienis.\nUbah teks ini di Admin > Info Salon.",
                'alamat' => 'Jl. Contoh No. 1, Kota Anda (ubah di Admin > Info Salon)',
                'telepon' => '0812-3456-7890',
                'whatsapp' => '6281234567890',
                'instagram' => 'queensalon',
                'hari_buka' => 'Setiap hari',
                'jam_buka' => '09:00',
                'jam_tutup' => '18:00',
                'kapasitas' => '2',
            ];
            $kv = $pdo->prepare('INSERT IGNORE INTO pengaturan (kunci, nilai) VALUES (?, ?)');
            foreach ($defaults as $k => $v) $kv->execute([$k, $v]);

            file_put_contents($lock, date('c'));
            $done = true;
        } catch (PDOException $ex) {
            $msg = 'Gagal: ' . $ex->getMessage() . ' — Pastikan MySQL di XAMPP menyala dan pengaturan di config.php benar.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalasi Queen Salon</title>
<style>
body{font-family:Segoe UI,Arial,sans-serif;background:linear-gradient(135deg,#fde8f1,#fff8ee);min-height:100vh;margin:0;display:grid;place-items:center;color:#3b2230}
.box{background:#fff;border:2px solid #e6c36a;border-radius:18px;padding:2rem;max-width:440px;width:92%;box-shadow:0 20px 50px rgba(125,33,80,.15)}
h1{margin:.2rem 0 1rem;color:#b83a6b;font-size:1.5rem}label{display:block;margin:.8rem 0 .2rem;font-weight:600}
input{width:100%;padding:.65rem;border:1px solid #f0cfdc;border-radius:10px;font:inherit}
button,a.b{display:inline-block;margin-top:1.2rem;background:linear-gradient(135deg,#b8862b,#f1d98a,#c9a13b);border:0;border-radius:999px;padding:.7rem 1.4rem;font-weight:700;color:#3b2230;cursor:pointer;text-decoration:none}
.err{background:#fde8e8;color:#9b1c2c;padding:.7rem 1rem;border-radius:10px;margin:.8rem 0}.ok{background:#e6f6ea;color:#1d6a35;padding:.7rem 1rem;border-radius:10px}
</style></head><body><div class="box">
<h1>&#128081; Instalasi Queen Salon</h1>
<?php if ($done): ?>
  <div class="ok">Instalasi berhasil! Database, tabel, dan data contoh sudah dibuat.</div>
  <p>Untuk keamanan, <b>hapus file <code>install.php</code></b> dari folder proyek.</p>
  <a class="b" href="index.php">Buka Website</a> <a class="b" href="admin/login.php">Buka Admin</a>
<?php elseif ($msg && file_exists($lock)): ?>
  <div class="err"><?= htmlspecialchars($msg) ?></div>
<?php else: ?>
  <?php if ($msg): ?><div class="err"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <p>Buat akun admin untuk mengelola website. Database dan tabel akan dibuat otomatis.</p>
  <form method="post">
    <label>Username admin</label><input name="username" value="admin" required>
    <label>Password admin (min. 6 karakter)</label><input name="password" type="password" required>
    <button type="submit">Instal Sekarang</button>
  </form>
<?php endif; ?>
</div></body></html>
