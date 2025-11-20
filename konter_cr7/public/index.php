<?php
session_start();
require_once "../config/database.php"; // koneksi database

$controller = $_GET['c'] ?? 'dashboard';
$method     = $_GET['m'] ?? 'index';

$db = new Database(); // pastikan class Database ada di config/database.php

switch($controller) {

    case 'auth':
        require_once "../app/Controllers/AuthController.php";
        $obj = new AuthController();
        break;

    case 'dashboard':
        require_once "../app/Controllers/DashboardController.php";
        $obj = new DashboardController($db->connect());
        break;

    case 'produk':
        require_once "../app/Controllers/ProdukController.php";
        $obj = new ProdukController($db->connect());
        break;

    case 'stok':
        require_once "../app/Controllers/StokController.php";
        $obj = new StokController($db->connect());
        break;

    case 'transaksi':
        require_once "../app/Controllers/TransaksiController.php";
        $obj = new TransaksiController($db->connect());
        break;

    case 'laporan':
        require_once "../app/Controllers/LaporanController.php";
        $obj = new LaporanController($db->connect());
        break;

    default:
        echo "Controller '$controller' tidak ditemukan!";
        exit;
}

// panggil method
if(method_exists($obj, $method)) {
    $obj->$method();
} else {
    echo "Method '$method' tidak ditemukan di controller '$controller'";
}
