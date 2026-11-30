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

// Tiga object dengan data berbeda
$mhs1 = new Mahasiswa("312510001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510002", "Siti Aisyah", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510003", "Budi Santoso", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class Mahasiswa</title></head>
<body>
<h2>Latihan 1 - Class dan Object Mahasiswa</h2>

<h3>Data awal</h3>
<h4>Mahasiswa 1</h4>
<?php $mhs1->tampilkanData(); ?>
<h4>Mahasiswa 2</h4>
<?php $mhs2->tampilkanData(); ?>
<h4>Mahasiswa 3</h4>
<?php $mhs3->tampilkanData(); ?>

<?php $mhs1->ubahProgramStudi("Sistem Informasi"); ?>

<h3>Setelah program studi Mahasiswa 1 diubah</h3>
<h4>Mahasiswa 1 (berubah)</h4>
<?php $mhs1->tampilkanData(); ?>
<h4>Mahasiswa 2 (tidak berubah)</h4>
<?php $mhs2->tampilkanData(); ?>
<h4>Mahasiswa 3 (tidak berubah)</h4>
<?php $mhs3->tampilkanData(); ?>

<p><em>Perubahan pada $mhs1 tidak memengaruhi $mhs2 dan $mhs3, sehingga terbukti ketiga object bersifat independen.</em></p>
</body>
</html>
