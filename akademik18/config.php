<?php
require_once __DIR__ . "/helpers/response.php";

mysqli_report(MYSQLI_REPORT_OFF);

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "db_akademik18";
$port = 3306;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    sendResponse(
        false,
        "Koneksi database gagal: " . mysqli_connect_error(),
        null,
        500
    );
}