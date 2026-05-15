<?php
$short = "localhost";
$user  = "root";
$pass  = "";
$db    = "tkdpp9";

$koneksi = mysqli_connect(hostname: $short,username: $user,password: $pass,database: $db);

if (!$koneksi) {
    die ("Koneksi Gagal:" .mysqli_connect_error());
}
?>