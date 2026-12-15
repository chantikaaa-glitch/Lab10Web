<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$baseUrl = ($scriptDir === '' || $scriptDir === '.') ? '' : $scriptDir;

if (!empty($_SERVER["PATH_INFO"])) {
    $path = $_SERVER["PATH_INFO"];
} else {
    $requestUri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    if ($baseUrl !== '' && strpos($requestUri, $baseUrl) === 0) {
        $path = substr($requestUri, strlen($baseUrl));
    } else {
        $path = $requestUri;
    }
    if (strpos($path, '/index.php') === 0) {
        $path = substr($path, strlen('/index.php'));
    }
}

$path = trim((string)$path, "/");
if ($path === "") {
    $path = "artikel/index";
}

$segments = array_values(array_filter(explode("/", $path)));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey]) && file_exists($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="alert alert-danger">';
    echo '<h2>404 - Modul atau Halaman Tidak Ditemukan</h2>';
    echo '<p>Route <code>' . htmlspecialchars($routeKey, ENT_QUOTES, "UTF-8") . '</code> tidak terdaftar pada sistem.</p>';
    echo '<a href="' . htmlspecialchars($baseUrl . '/artikel/index', ENT_QUOTES, 'UTF-8') . '" class="btn">Kembali ke Daftar Artikel</a>';
    echo '</div>';
}

include __DIR__ . "/template/footer.php";
?>

