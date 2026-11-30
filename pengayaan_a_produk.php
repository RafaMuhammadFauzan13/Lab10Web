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
        if (!is_numeric($hargaBaru) || $hargaBaru < 0) {
            return false;
        }
        $this->harga = $hargaBaru;
        return true;
    }

    public function tambahStok($jumlah)
    {
        if (!is_numeric($jumlah) || $jumlah <= 0) {
            return false;
        }
        $this->stok += (int)$jumlah;
        return true;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

$produk1 = new Produk("P001", "Keyboard Mekanik", 450000, 10);
$produk2 = new Produk("P002", "Mouse Wireless", 150000, 25);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengayaan A - Class Produk</title></head>
<body>
<h2>Pengayaan A - Class Produk</h2>

<h3>Data awal</h3>
<h4>Produk 1</h4>
<?php $produk1->tampilkanInfo(); ?>
<h4>Produk 2</h4>
<?php $produk2->tampilkanInfo(); ?>

<?php
$produk1->ubahHarga(475000);
$produk1->tambahStok(5);
?>
<h3>Produk 1 setelah ubahHarga(475000) dan tambahStok(5)</h3>
<?php $produk1->tampilkanInfo(); ?>

<h3>Uji input tidak valid</h3>
<p>ubahHarga(-1000): <?= $produk1->ubahHarga(-1000) ? "berhasil" : "ditolak" ?></p>
<p>tambahStok(0): <?= $produk1->tambahStok(0) ? "berhasil" : "ditolak" ?></p>

<h3>Uji visibility (akses langsung ke property)</h3>
<?php
try {
    $produk1->harga = 1;
    echo "<p>Property berhasil diubah langsung (seharusnya tidak terjadi).</p>";
} catch (Error $e) {
    echo "<p>Akses langsung ditolak: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
<h4>Produk 1 (tidak berubah oleh akses langsung)</h4>
<?php $produk1->tampilkanInfo(); ?>
</body>
</html>
