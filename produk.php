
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
        if ($hargaBaru > 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";

        echo "Harga: Rp " .
            number_format($this->harga, 0, ',', '.') . "<br>";

        echo "Stok: " . $this->stok . "<br>";
    }
}

// Membuat object
$produk1 = new Produk("P001", "Laptop", 7500000, 10);

echo "<h3>Informasi Produk</h3>";
$produk1->tampilkanInfo();

echo "<h3>Setelah Perubahan</h3>";

$produk1->ubahHarga(8000000);
$produk1->tambahStok(5);

$produk1->tampilkanInfo();

?>
