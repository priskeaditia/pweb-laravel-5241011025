<?php
// Menghubungkan ke file induk (TenagaMedis)
require_once 'TenagaMedis.php';

// Inheritance: PerawatIGD adalah turunan dari TenagaMedis
class PerawatIGD extends TenagaMedis {
    
    // Method Overriding: Menentukan tunjangan khusus Perawat (20%)
    public function hitungTunjangan() {
        return $this->gajiPokok * 0.2;
    }
}