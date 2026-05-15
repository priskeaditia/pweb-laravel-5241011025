<?php
abstract class TenagaMedis {
    protected $nama; //encapsulation:mengunakan protected agar bisa di akses anak class
    protected $gajiPokok;
    private static $totalStaf = 0; //variabel milik class bukan milik objek
    //constructor:otomatis ji dajlankan setiap kali objek baru di buat 
    public function __construct($nama){
        $this->nama = $nama;
        $this->gajiPokok = 2875000; //npm 25:2.500.000+(25*15.000)=2.875.000
        self::$totalStaf++;//menghitung setiap kali ada instance baru
    }
    public function getNama(){return $this->nama; } //mengambil data nama
    public function getGajiPokok(){return $this->gajiPokok; } //mengambil data gaji pokok
    abstract public function hitungTunjangan();//method yang wajib diimplemetasikan setiap class anak
    public static function getTotalStaf(){ //static method mengakses data static total staf
        return self::$totalStaf;
        }
    }