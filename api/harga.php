<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$id_komoditas = isset($_GET['id_komoditas']) ? (int)$_GET['id_komoditas'] : 0;

if (!$id_komoditas) {
    echo json_encode(['success' => false, 'message' => 'ID Komoditas tidak valid']);
    exit;
}

$harga = getRow("SELECT harga_min, harga_max, harga_rekomendasi, toleransi FROM harga_pasar WHERE id_komoditas = $id_komoditas ORDER BY tanggal_berlaku DESC LIMIT 1");

if ($harga) {
    echo json_encode([
        'success' => true,
        'harga' => [
            'harga_min' => (int)$harga['harga_min'],
            'harga_max' => (int)$harga['harga_max'],
            'harga_rekomendasi' => (int)$harga['harga_rekomendasi'],
            'toleransi' => (int)$harga['toleransi']
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Admin belum menetapkan harga pasar untuk komoditas ini']);
}
