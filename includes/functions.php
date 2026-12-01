<?php
/**
 * Fungsi-fungsi umum untuk HasilTani
 * Dipisah dari api/sentiment.php agar bisa di-include tanpa menjalankan top-level code
 */

function calculatePriceAdjustment($sentimen_avg_score, $harga_min, $harga_max, $harga_rekomendasi) {
    if ($sentimen_avg_score === null) {
        return [
            'harga_baru' => $harga_rekomendasi,
            'harga_rekomendasi' => $harga_rekomendasi,
            'adjustment_amount' => 0,
            'persentase' => 0,
            'sentimen_avg_score' => 0,
            'note' => 'Belum ada data sentimen'
        ];
    }

    if ($sentimen_avg_score > 0.05) {
        $range_up = $harga_max - $harga_rekomendasi;
        $adjustment = (int)($range_up * min($sentimen_avg_score, 1.0));
        $harga_baru = $harga_rekomendasi + $adjustment;
    } elseif ($sentimen_avg_score < -0.05) {
        $range_down = $harga_rekomendasi - $harga_min;
        $adjustment = -(int)($range_down * min(abs($sentimen_avg_score), 1.0));
        $harga_baru = $harga_rekomendasi + $adjustment;
    } else {
        $harga_baru = $harga_rekomendasi;
        $adjustment = 0;
    }

    $harga_baru = max($harga_min, min($harga_max, $harga_baru));
    $persentase = $harga_rekomendasi > 0 ? round(($harga_baru - $harga_rekomendasi) / $harga_rekomendasi * 100, 2) : 0;

    return [
        'harga_baru' => $harga_baru,
        'harga_rekomendasi' => $harga_rekomendasi,
        'adjustment_amount' => $adjustment,
        'persentase' => $persentase,
        'sentimen_avg_score' => $sentimen_avg_score,
        'note' => 'Harga ' . ($adjustment > 0 ? 'naik' : ($adjustment < 0 ? 'turun' : 'tetap')) . " $persentase% berdasarkan sentimen"
    ];
}

/**
 * Menentukan harga yang ditetapkan admin dari rentang pasar dan sentimen ulasan.
 * Harga acuan awal adalah titik tengah rentang, lalu disesuaikan secara dinamis.
 */
function calculateDynamicCommodityPrice($harga_min, $harga_max, $sentimen_avg_score = null) {
    $harga_min = (float)$harga_min;
    $harga_max = (float)$harga_max;
    $harga_acuan = (int)round(($harga_min + $harga_max) / 2);

    return calculatePriceAdjustment(
        $sentimen_avg_score === null ? null : (float)$sentimen_avg_score,
        $harga_min,
        $harga_max,
        $harga_acuan
    );
}
