<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

require __DIR__ . "/_layout_top.php";
latihan_head("Class Produk");
echo "<h2>Latihan Pengayaan A - Class Produk</h2>";
$p = new Produk("P001", "Keripik Singkong", 15000, 20);
echo "<h3>Awal</h3>"; $p->tampilkanInfo();
$p->ubahHarga(17500);
$p->tambahStok(10);
echo "<h3>Setelah ubahHarga(17500) dan tambahStok(10)</h3>"; $p->tampilkanInfo();
echo "</body></html>";
