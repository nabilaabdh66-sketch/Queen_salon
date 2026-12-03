<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
function out(array $a, int $code = 200): void {
    http_response_code($code);
    echo json_encode($a, JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['ok' => false, 'msg' => 'Metode tidak diizinkan.'], 405);
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
    out(['ok' => false, 'msg' => 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'], 400);
}
$now = time();
$_SESSION['rl'] = array_values(array_filter($_SESSION['rl'] ?? [], fn($t) => $t > $now - 3600));
if (count($_SESSION['rl']) >= 6) {
    out(['ok' => false, 'msg' => 'Terlalu banyak pesanan dalam waktu singkat. Silakan hubungi kami via WhatsApp.'], 429);
}

$err = [];
$idl  = (int)($_POST['id_layanan'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$hp   = normalize_hp($_POST['hp'] ?? '');
$tgl  = trim($_POST['tanggal'] ?? '');
$jam  = trim($_POST['jam'] ?? '');
$cat  = trim($_POST['catatan'] ?? '');

$lay = null;
if ($idl > 0) {
    $q = db()->prepare('SELECT * FROM layanan WHERE id = ? AND aktif = 1');
    $q->execute([$idl]);
    $lay = $q->fetch();
}
if (!$lay) $err['jam'] = 'Layanan tidak ditemukan. Muat ulang halaman.';
if (mb_strlen($nama) < 2 || mb_strlen($nama) > 60) $err['nama'] = 'Nama harus 2-60 karakter.';
if (!valid_hp($hp)) $err['hp'] = 'Nomor WhatsApp tidak valid (contoh: 081234567890).';
if (!tanggal_valid($tgl)) $err['tanggal'] = 'Pilih tanggal mulai hari ini sampai 90 hari ke depan.';
if (!in_array($jam, slot_list(), true)) {
    $err['jam'] = 'Pilih jam yang tersedia.';
} elseif (!isset($err['tanggal']) && $tgl === date('Y-m-d') && (int)substr($jam, 0, 2) <= (int)date('G')) {
    $err['jam'] = 'Jam tersebut sudah lewat.';
}
if (mb_strlen($cat) > 200) $err['catatan'] = 'Catatan maksimal 200 karakter.';
if ($err) out(['ok' => false, 'errors' => $err, 'msg' => 'Periksa kembali isian Anda.'], 422);

$pdo = db();
$kode = null;
try {
    $pdo->beginTransaction();
    $q = $pdo->prepare("SELECT COUNT(*) FROM pesanan WHERE tanggal = ? AND jam = ? AND status <> 'dibatalkan' FOR UPDATE");
    $q->execute([$tgl, $jam . ':00']);
    if ((int)$q->fetchColumn() >= kapasitas()) {
        $pdo->rollBack();
        out(['ok' => false, 'errors' => ['jam' => 'Jam tersebut sudah penuh. Pilih jam lain.'], 'msg' => 'Jadwal penuh.'], 409);
    }
    $ins = $pdo->prepare("INSERT INTO pesanan (kode, nama, hp, id_layanan, harga, tanggal, jam, catatan, status) VALUES (?,?,?,?,?,?,?,?, 'menunggu')");
    for ($i = 0; $i < 5 && $kode === null; $i++) {
        $k = 'QS' . strtoupper(bin2hex(random_bytes(3)));
        try {
            $ins->execute([$k, $nama, $hp, $idl, $lay['harga'], $tgl, $jam . ':00', $cat]);
            $kode = $k;
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
        }
    }
    if ($kode === null) {
        $pdo->rollBack();
        out(['ok' => false, 'msg' => 'Gagal membuat kode pesanan, silakan coba lagi.'], 500);
    }
    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    out(['ok' => false, 'msg' => 'Terjadi kesalahan pada server. Silakan coba lagi.'], 500);
}

$_SESSION['rl'][] = $now;
$salon = st('nama_salon', 'Queen Salon');
$teks = "Halo $salon, saya $nama. Saya sudah memesan:\nKode: $kode\nLayanan: {$lay['nama']}\nTanggal: " . hari_indo($tgl) . ', ' . tgl_indo($tgl) . "\nJam: $jam WIB\nMohon konfirmasinya. Terima kasih.";
out([
    'ok' => true,
    'kode' => $kode,
    'ringkas' => [
        'layanan' => $lay['nama'],
        'tanggal' => hari_indo($tgl) . ', ' . tgl_indo($tgl),
        'jam' => $jam . ' WIB',
        'harga' => rupiah($lay['harga']),
    ],
    'wa' => st('whatsapp', '') !== '' ? wa_link(st('whatsapp'), $teks) : '',
]);
