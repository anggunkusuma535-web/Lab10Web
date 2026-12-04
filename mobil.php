<?php

class Mahasiswa
{
    // Property
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    // Method tampilkanData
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


$mahasiswa1 = new Mahasiswa("312510045", "Anggun", "Informatika");
$mahasiswa2 = new Mahasiswa("312510011", "Marisa", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510461", "Kensha", "Informatika");

echo "<h3>Data Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Data Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Data Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

echo "<hr>";

echo "<h3>Setelah Program Studi Mahasiswa 1 Diubah</h3>";
$mahasiswa1->ubahProgramStudi("Sistem Informasi");
$mahasiswa1->tampilkanData();

echo "<h3>Data Mahasiswa 2 Setelah Perubahan</h3>";
$mahasiswa2->tampilkanData();
