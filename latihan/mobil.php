<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

require __DIR__ . "/_layout_top.php";
latihan_head("Class Mobil");
echo "<h3>Mobil pertama</h3>";
$mobilA->tampilkanInfo();
$mobilA->gantiWarna("Merah");
echo "<h3>Mobil pertama setelah ganti warna</h3>";
$mobilA->tampilkanInfo();
echo "<h3>Mobil kedua</h3>";
$mobilB->tampilkanInfo();
echo "<p><i>\$mobilA dan \$mobilB adalah dua object berbeda; perubahan pada satu object tidak mengubah yang lain.</i></p>";
