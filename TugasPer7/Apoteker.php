<?php
// Menghubungkan ke file induk (TenagaMedis)
require_once 'TenagaMedis.php';

// Inheritance: Apoteker adalah turunan dari TenagaMedis
class Apoteker extends TenagaMedis {
    
    // Method Overriding: Menentukan tunjangan khusus Apoteker (15%)
    public function hitungTunjangan() {
        return $this->gajiPokok * 0.15;
    }
}