<?php
require 'config/database.php';

$queries = [
    // Beras (1) - Harga sedikit fluktuatif
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (1, 9500, 13500, 11500, '2026-05-01', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (1, 9700, 13700, 11700, '2026-05-04', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (1, 9800, 13800, 11800, '2026-05-07', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (1, 10000, 14000, 12000, '2026-05-10', 1)",

    // Kangkung (2)
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (2, 2000, 4000, 3000, '2026-05-02', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (2, 2200, 4200, 3200, '2026-05-06', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (2, 2400, 4400, 3400, '2026-05-09', 1)",

    // Cabai Rawit (6) - Sangat fluktuatif
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (6, 15000, 30000, 20000, '2026-05-01', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (6, 18000, 35000, 25000, '2026-05-03', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (6, 22000, 40000, 30000, '2026-05-06', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (6, 26000, 48000, 38000, '2026-05-09', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (6, 25000, 45000, 35000, '2026-05-11', 1)",

    // Tomat Segar (5)
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (5, 6000, 12000, 9000, '2026-05-02', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (5, 7000, 14000, 10500, '2026-05-06', 1)",
    "INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, tanggal_berlaku, updated_by) VALUES (5, 7500, 14500, 11000, '2026-05-09', 1)"
];

foreach ($queries as $q) {
    if (query($q)) {
        echo "Inserted\n";
    } else {
        global $conn;
        echo "Error: " . $conn->error . "\n";
    }
}
echo "Done seeding.\n";
