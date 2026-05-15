<?php
// memasukan semua class yang dibutuhkan
require_once 'TenagaMedis.php';
require_once 'DokterSpesialis.php';
require_once 'PerawatIGD.php';
require_once 'Apoteker.php';
require_once 'RumahSakit.php';

// Instansiasi Class Master (RumahSakit)
$myRS = new RumahSakit();

// Membuat objek staf medis dan memasukkannya ke sistem (Composition)
$myRS->tambahStaf(new DokterSpesialis("Dr. Priske Adittia"));
$myRS->tambahStaf(new PerawatIGD("Suster Amanda Manopo"));
$myRS->tambahStaf(new Apoteker("Apt. Surya"));

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen RS - NIM 25</title>
</head>
<body>
    <h1>Laporan Keuangan Rumah Sakit Permata</h1>
    
    <p>Total Staf Saat Ini: <strong><?php echo TenagaMedis::getTotalStaf(); ?> orang</strong></p>
    
    <hr>
    
    <?php echo $myRS->renderSlipGaji(); ?>
    
    <p><small></small></p>
</body>
</html>