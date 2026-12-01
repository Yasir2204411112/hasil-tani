<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$id_komoditas = isset($_GET['id_komoditas']) ? (int)$_GET['id_komoditas'] : 0;

if (!$id_komoditas) {
    echo json_encode(['success' => false, 'message' => 'ID Komoditas tidak valid']);
    exit;
}

// Fetch historical data ordered by date ASC (oldest to newest for charting)
$history = getRows("
    SELECT harga_min, harga_max, harga_rekomendasi, tanggal_berlaku 
    FROM harga_pasar 
    WHERE id_komoditas = $id_komoditas 
    ORDER BY tanggal_berlaku ASC
");

if ($history) {
    echo json_encode([
        'success' => true,
        'data' => $history
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Data riwayat tidak ditemukan']);
}
