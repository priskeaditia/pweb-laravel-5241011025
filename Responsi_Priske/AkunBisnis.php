<?php
require_once 'BankAccount.php';

class AkunBisnis extends BankAccount {
    // Perhitungan npm 25 sesuai nmp saya: 2.500 + (25 * 10) = 2.750
    private $biayaAdmin = 2750;

    // Overriding: Setiap penarikan otomatis ditambah biaya admin
    public function withdraw($jumlah) {
        $totalDebet = $jumlah + $this->biayaAdmin;
        
        // Validasi: Cek apakah saldo cukup untuk (Jumlah + Admin)
        if ($this->saldo < $totalDebet) {
            return false;
        }
        $this->saldo -= $totalDebet;
        self::$totalTransaksiSistem++;
        return true;
    }
}