<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$baseUrl = Auth::baseUrl();

$defaultPath = Auth::check() ? "/dashboard/index" : "/auth/login";
$path = $_SERVER["PATH_INFO"] ?? $defaultPath;
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module = $segments[0] ?? (Auth::check() ? "dashboard" : "auth");
$page = $segments[1] ?? (Auth::check() ? "index" : "login");
$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
];

$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "admin/kelola",
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<div class='card'><h2>404 Modul atau halaman tidak ditemukan</h2><p>Route <strong>" . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . "</strong> tidak terdaftar dalam whitelist.</p></div>";
}

include __DIR__ . "/template/footer.php";
?>
