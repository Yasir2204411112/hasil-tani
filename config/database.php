<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'hasil_tani';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

function query($sql) {
    global $conn;
    return $conn->query($sql);
}

function getRow($sql) {
    global $conn;
    $result = $conn->query($sql);
    return $result ? $result->fetch_assoc() : null;
}

function getRows($sql) {
    global $conn;
    $result = $conn->query($sql);
    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

function escape($str) {
    global $conn;
    return $conn->real_escape_string($str);
}

function base_url($path = '') {
    $base_dir = str_replace('\\', '/', dirname(__DIR__));
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $base_path = str_ireplace($doc_root, '', $base_dir);
    return rtrim($base_path, '/') . '/' . ltrim($path, '/');
}
