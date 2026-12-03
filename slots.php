<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
$t = $_GET['tanggal'] ?? '';
if (!tanggal_valid($t)) {
    echo json_encode(['ok' => false, 'msg' => 'Tanggal tidak valid.']);
    exit;
}
$used = slot_terpakai($t);
$kap = kapasitas();
$out = [];
foreach (slot_list() as $j) {
    $sisa = max(0, $kap - (int)($used[$j] ?? 0));
    $lewat = ($t === date('Y-m-d')) && ((int)substr($j, 0, 2) <= (int)date('G'));
    $out[] = ['jam' => $j, 'sisa' => $sisa, 'ok' => (!$lewat && $sisa > 0)];
}
echo json_encode(['ok' => true, 'slots' => $out]);
