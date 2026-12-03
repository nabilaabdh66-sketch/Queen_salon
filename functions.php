<?php
require_once __DIR__ . '/../config.php';
date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const STATUS = [
    'menunggu'     => 'Menunggu konfirmasi',
    'dikonfirmasi' => 'Dikonfirmasi',
    'selesai'      => 'Selesai',
    'dibatalkan'   => 'Dibatalkan',
];

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $ex) {
            http_response_code(500);
            exit('Database belum siap. Pastikan MySQL menyala, lalu buka install.php satu kali untuk menyiapkan database.');
        }
    }
    return $pdo;
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): void { header('Location: ' . $url); exit; }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Permintaan tidak valid (token keamanan). Muat ulang halaman lalu coba lagi.');
    }
}

function flash(string $t, string $m): void { $_SESSION['flash'] = ['t' => $t, 'm' => $m]; }
function get_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

function require_admin(): void {
    if (empty($_SESSION['admin_id'])) redirect('login.php');
}

// ---- Pengaturan salon (disimpan di tabel pengaturan) ----
function settings(): array {
    static $c = null;
    if ($c === null) {
        $c = [];
        try { foreach (db()->query('SELECT kunci, nilai FROM pengaturan') as $r) $c[$r['kunci']] = $r['nilai']; }
        catch (Throwable $t) { $c = []; }
    }
    return $c;
}
function st(string $k, string $d = ''): string {
    $s = settings();
    return (isset($s[$k]) && $s[$k] !== '') ? $s[$k] : $d;
}

// ---- Format ----
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl_indo(string $d): string {
    $b = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $b[(int)date('n', $t)] . ' ' . date('Y', $t);
}
function hari_indo(string $d): string {
    $h = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return $h[(int)date('w', strtotime($d))];
}
function normalize_hp(string $hp): string {
    $d = preg_replace('/\D/', '', $hp);
    if ($d === '') return '';
    if (strpos($d, '0') === 0) return '62' . substr($d, 1);
    if (strpos($d, '62') === 0) return $d;
    if (strpos($d, '8') === 0) return '62' . $d;
    return $d;
}
function valid_hp(string $hp): bool { return (bool)preg_match('/^628[0-9]{7,12}$/', $hp); }
function wa_link(string $num, string $text = ''): string {
    $n = preg_replace('/\D/', '', $num);
    return 'https://wa.me/' . $n . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

// ---- Jadwal ----
function slot_list(): array {
    $b = (int)substr(st('jam_buka', '09:00'), 0, 2);
    $t = (int)substr(st('jam_tutup', '18:00'), 0, 2);
    $out = [];
    for ($h = $b; $h < $t; $h++) $out[] = sprintf('%02d:00', $h);
    return $out;
}
function kapasitas(): int { return max(1, min(20, (int)st('kapasitas', '2'))); }
function slot_terpakai(string $tgl): array {
    $q = db()->prepare("SELECT DATE_FORMAT(jam, '%H:%i') j, COUNT(*) n FROM pesanan WHERE tanggal = ? AND status <> 'dibatalkan' GROUP BY jam");
    $q->execute([$tgl]);
    return array_column($q->fetchAll(), 'n', 'j');
}
function tanggal_valid(string $t): bool {
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t && $t >= date('Y-m-d') && $t <= date('Y-m-d', strtotime('+90 days'));
}

// ---- Tampilan ----
function crown(int $size = 28): string {
    return '<svg class="crown" width="' . $size . '" height="' . $size . '" viewBox="0 0 64 64" aria-hidden="true">'
        . '<path d="M7 46 3 17l15 13L32 8l14 22 15-13-4 29z" fill="url(#goldGrad)"/>'
        . '<rect x="8" y="49" width="48" height="8" rx="3" fill="url(#goldGrad)"/>'
        . '<circle cx="3" cy="16" r="3" fill="url(#goldGrad)"/><circle cx="32" cy="7" r="3.5" fill="url(#goldGrad)"/><circle cx="61" cy="16" r="3" fill="url(#goldGrad)"/></svg>';
}
function kat_icon(string $k): string {
    $map = ['bridal' => '👰', 'make' => '💄', 'hair' => '💇‍♀️', 'rambut' => '💇‍♀️', 'nail' => '💅', 'kuku' => '💅', 'rawat' => '🌸', 'spa' => '🌸', 'facial' => '🌸'];
    foreach ($map as $key => $ic) if (stripos($k, $key) !== false) return $ic;
    return '✨';
}
