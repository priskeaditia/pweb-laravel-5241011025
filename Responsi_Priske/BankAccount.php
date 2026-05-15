<?php
abstract class BankAccount {
    protected $namaPemilik; // Protected: hanya bisa diakses kelas ini & turunannya
    protected $saldo;
    public static $totalTransaksiSistem = 0; // Static: menyimpan total transaksi global

    public function __construct($nama, $saldoAwal) {
        $this->namaPemilik = $nama;
        // Validasi awal agar saldo tidak minus saat pembuatan akun
        if ($saldoAwal < 0) {
            throw new Exception("Saldo awal tidak boleh minus!");
        }
        $this->saldo = $saldoAwal;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function deposit($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            self::$totalTransaksiSistem++; // Menambah hitungan transaksi global
            return true;
        }
        return false;
    }

    // Method : Wajib dibuat ulang di class anak 
    abstract public function withdraw($jumlah);

    // Interaction : Mengirim data antar objek di memori
    public function transfer(BankAccount $akunTujuan, $jumlah) {
        $saldoSebelum = $this->saldo;
        $this->withdraw($jumlah); // Mencoba menarik uang dari pengirim

        // Jika saldo berkurang, berarti withdraw sukses, lalu tambahkan ke penerima
        if ($this->saldo < $saldoSebelum) {
            $akunTujuan->deposit($jumlah);
            return true;
        }
        return false;
    }
}