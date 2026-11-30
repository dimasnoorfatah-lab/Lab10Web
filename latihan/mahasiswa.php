<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

require __DIR__ . "/_layout_top.php";
latihan_head("Latihan 1 - Mahasiswa");
echo "<h2>Latihan 1 - Class Mahasiswa</h2>";

$m1 = new Mahasiswa("312510001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("312510002", "Bella Safira", "Sistem Informasi");
$m3 = new Mahasiswa("312510003", "Citra Dewi", "Teknik Industri");

echo "<h3>Sebelum perubahan</h3>";
foreach ([$m1, $m2, $m3] as $m) { $m->tampilkanData(); echo "<hr>"; }

$m2->ubahProgramStudi("Teknik Informatika");
echo "<h3>Setelah \$m2->ubahProgramStudi('Teknik Informatika')</h3>";
echo "<p>Hanya object kedua yang berubah (object bersifat independen):</p>";
foreach ([$m1, $m2, $m3] as $m) { $m->tampilkanData(); echo "<hr>"; }
echo "</body></html>";
