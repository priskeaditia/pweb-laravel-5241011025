<?php
// Menghubungkan file-file class yang dipisah
require_once 'TabunganPendidikan.php';
require_once 'AkunBisnis.php';

$logs = []; // Untuk mencatat riwayat simulasi

try {
    // 1. Instansiasi Objek (Membuat akun baru)
    $akunA = new TabunganPendidikan("Priske Adittia", 200000);
    $akunB = new AkunBisnis("PT Aditia Sejahtera", 500000);

    // 2. Jalankan Skenario
    $akunB->deposit(100000);
    $logs[] = "Deposit Rp 100.000 ke Akun B berhasil.";

    // Skenario Transfer Gagal (Bakal melanggar saldo minimal 75rb)
    if (!$akunA->transfer($akunB, 160000)) {
        $logs[] = "Transfer A ke B Rp 160.000 GAGAL (Saldo minimal Rp 75.000 tidak terpenuhi).";
    }

    // Skenario Transfer Berhasil
    if ($akunA->transfer($akunB, 10000)) {
        $logs[] = "Transfer A ke B Rp 10.000 BERHASIL.";
    }

} catch (Exception $e) {
    $logs[] = "Sistem Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Responsi OOP PHP - Priske Adittia</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; margin: 40px; }
        .container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
        h1 { color: #1a73e8; border-bottom: 2px solid #e8eaed; padding-bottom: 10px; }
        .log-box { background: #fffbe6; border: 1px solid #ffe58f; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #430216f1; color: white; }
        .total { font-size: 1.2em; font-weight: bold; color: #fc8880; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h1>Sistem Perbankan Digital</h1>
    <p><strong>Nama:</strong> Priske Adittia 
    <strong>NPM:</strong> 5241011025</p>

    <h3>Riwayat Operasi:</h3>
    <div class="log-box">
        <?php foreach ($logs as $l) echo "• $l <br>"; ?>
    </div>

    <h3>Status Saldo Terakhir:</h3>
    <table>
        <thead>
            <tr>
                <th>Tipe Akun</th>
                <th>Pemilik</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Pendidikan</td>
                <td>Priske Adittia</td>
                <td>Rp <?php echo number_format($akunA->getSaldo(), 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Bisnis</td>
                <td>PT Makmur</td>
                <td>Rp <?php echo number_format($akunB->getSaldo(), 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        Total Seluruh Transaksi Sah di Jaringan: 
        <?php echo BankAccount::$totalTransaksiSistem; ?> Transaksi
    </div>
</div>

</body>
</html>