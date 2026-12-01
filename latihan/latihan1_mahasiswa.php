<?php
// Latihan 1: Class dan Object Mahasiswa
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

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312510093", "Cantika Fitri Hania Nasution", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510094", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510095", "Siti Aminah", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Data Setelah Perubahan pada Mahasiswa 2</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>
