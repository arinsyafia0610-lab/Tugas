<?php
class Karyawan {
    public $gajiPokok = 4000000;

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class Manager extends Karyawan {
    // Overriding: Manager punya tambahan tunjangan jabatan
    public function hitungGaji() {
        $tunjangan = 2000000;
        return $this->gajiPokok + $tunjangan;
    }
}

class Sales extends Karyawan {
    // Overriding: Sales punya tambahan bonus komisi
    public function hitungGaji() {
        $komisi = 500000;
        return $this->gajiPokok + $komisi;
    }
}

$staff1 = new Manager();
echo "Gaji Manager: " . $staff1->hitungGaji(); // Output: 6000000
?>