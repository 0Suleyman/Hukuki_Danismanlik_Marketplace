<?php
$host = "localhost";
$user = "root";
$pass = "291105";
$db   = "hukuk_danismanlik";

$baglanti = mysqli_connect($host, $user, $pass, $db);

if (!$baglanti) {
    die("Bağlantı hatası: " . mysqli_connect_error());
}

mysqli_set_charset($baglanti, "utf8");
?>