<?php
class Kalkulator {
    // Simulasi overloading dengan memberikan nilai default (null/0) pada parameter
    public function tambah($a, $b, $c = 0) {
        return $a + $b + $c;
    }
}

$hitung = new Kalkulator();

// Memanggil dengan 2 parameter
echo "Hasil 2 angka: " . $hitung->tambah(5, 10); // Hasil: 15
echo "<br>";

// Memanggil dengan 3 parameter (Method yang sama, perilaku beda)
echo "Hasil 3 angka: " . $hitung->tambah(5, 10, 20); // Hasil: 35
?>