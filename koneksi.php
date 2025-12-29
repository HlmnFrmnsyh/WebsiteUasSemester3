<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_futsal";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

function hitungHargaShift($jam, $harga_dasar) {
    $jam_int = intval(substr($jam, 0, 2));
    if ($jam_int >= 8 && $jam_int < 14) {
        return ['shift' => 'Pagi', 'harga' => $harga_dasar];
    } elseif ($jam_int >= 14 && $jam_int < 18) {
        return ['shift' => 'Siang', 'harga' => $harga_dasar + 20000]; 
    } else {
        return ['shift' => 'Malam', 'harga' => $harga_dasar + 50000]; 
    }
}
?>