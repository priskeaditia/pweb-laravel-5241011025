<?php
class RumahSakit{
    private $daftarStaf = []; //menyimpan objek tenaga medis di dalam array
    public function tambahStaf (TenagaMedis $staf){  //memakukan objek staf ke dalam daftar
        $this->daftarStaf[] = $staf;
    }
    public function renderSlipGaji() { //mengubah data menjadi tampilan
        $html = "<table border='2' style='width:100%; border-collapse:collapse; text-align:left;'>
                    <tr style='background-color: pink;'>
                        <th>Nama Staf</th>
                        <th>Kategori</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Total</th>
                    </tr>";

        // Looping untuk memproses setiap objek staf di dalam array
        foreach ($this->daftarStaf as $s) {
            $tunjangan = $s->hitungTunjangan();
            $total = $s->getGajiPokok() + $tunjangan;

            $html .= "<tr>
                        <td>{$s->getNama()}</td>
                        <td>" . get_class($s) . "</td>
                        <td>Rp " . number_format($s->getGajiPokok(), 0, ',', '.') . "</td>
                        <td>Rp " . number_format($tunjangan, 0, ',', '.') . "</td>
                        <td><strong>Rp " . number_format($total, 0, ',', '.') . "</strong></td>
                      </tr>";
        }   
        $html .= "</table";
        return $html;
    }
}