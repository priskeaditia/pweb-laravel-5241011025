<?php
require_once 'BankAccount.php';

class TabunganPendidikan extends BankAccount {
    // Perhitungan 25 sesuai npm saya: 50.000 + (25 * 1.000) = 75.000
    private $minSaldo = 75000;

    // Overriding: Mengganti logika withdraw khusus untuk akun pendidikan
    public function withdraw($jumlah) {
        // Validasi: Sisa saldo setelah ditarik tidak boleh < batas minimal
        if (($this->saldo - $jumlah) < $this->minSaldo) {
            return false;
        }
        $this->saldo -= $jumlah;
        self::$totalTransaksiSistem++;
        return true;
    }
}