<?php
// konfigurasi koneksi database
$host     = 'localhost';      // server database
$user     = 'root';           // user default XAMPP
$password = '';                // password default XAMPP kosong
$database = 'projekpriske';        // nama database sesuai yang ada di phpMyAdmin

// buat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// cek koneksi
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}