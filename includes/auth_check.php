<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isRole($role) {
    return isLoggedIn() && $_SESSION['user']['role'] == $role;
}

function cekLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit;
    }
}

function cekRole($role) {
    cekLogin();
    if (!isRole($role)) {
        header('Location: ../index.php');
        exit;
    }
}

function getRoleBadge($role) {
    $badges = [
        'admin' => 'bg-red-100 text-red-700',
        'petani' => 'bg-blue-100 text-blue-700',
        'pembeli' => 'bg-green-100 text-green-700'
    ];
    return $badges[$role] ?? 'bg-gray-100 text-gray-700';
}
