<?php
require_once 'TenagaMedis.php'; // Menghubungkan ke file induk

// Inheritance: DokterSpesialis turunan dari TenagaMedis
class DokterSpesialis extends TenagaMedis {
    
    // Method Overriding: Mengimplementasikan rumus tunjangan khusus dokter (40%)
    public function hitungTunjangan() {
        return $this->gajiPokok * 0.4;
    }
}