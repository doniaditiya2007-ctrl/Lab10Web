<?php
ob_start(); // Menampung output agar redirect dari modul tetap dapat mengirim header.
session_start();
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Database.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus" => __DIR__ . "/module/kategori/hapus.php",
];
$routeKey = $module . "/" . $page;
$pageTitle = "Aplikasi Modular PHP";
include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<section class="panel"><h2>404 - Halaman tidak ditemukan</h2><p>Route yang diminta tidak terdaftar.</p><a href="artikel/index">Kembali ke Beranda</a></section>';
}
include __DIR__ . "/template/footer.php";
