
<?php
// Memanggil file konfigurasi dan class Database
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Database.php';

// Membuat objek Database
$db = new Database();

// Mengambil alamat halaman yang diminta
$route = isset($_SERVER['PATH_INFO'])
    ? trim($_SERVER['PATH_INFO'], '/')
    : 'user/index';

// Daftar halaman yang boleh diakses
$routes = [
    // Routing User
    'user/index'   => 'module/user/index.php',
    'user/tambah'  => 'module/user/tambah.php',
    'user/ubah'    => 'module/user/ubah.php',
    'user/hapus'   => 'module/user/hapus.php',

    // Routing Kategori
    'kategori/index'  => 'module/kategori/index.php',
    'kategori/tambah' => 'module/kategori/tambah.php',
    'kategori/ubah'   => 'module/kategori/ubah.php'
];

// Memanggil header
require_once __DIR__ . '/template/header.php';

// Memeriksa apakah halaman tersedia
if (isset($routes[$route])) {
    require __DIR__ . '/' . $routes[$route];
} else {
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Halaman yang kamu cari tidak tersedia.</p>";
}

// Memanggil footer
require_once __DIR__ . '/template/footer.php';
?>
