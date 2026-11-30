# LAPORAN PRAKTIKUM 10

## PHP OOP DAN FRAMEWORK MODULAR

### Identitas Mahasiswa

| | |
|---|---|
| **Nama** | *Rafa Muhammad Fauzan* |
| **NIM** | *312510277* |
| **Kelas** | *I251C* |
| **Program Studi** | *Teknik Informatika* |
| **Mata Kuliah** | Pemrograman Web |
| **Tugas** | Praktikum 10 — PHP OOP dan Framework Modular |
| **Link Repository** | *https://github.com/RafaMuhammadFauzan13/Lab10Web.git* |

---

## Pengertian Praktikum

Praktikum 10 membahas *Object-Oriented Programming* (OOP) pada PHP dan penerapannya untuk membangun kerangka aplikasi modular. Materi dimulai dari konsep dasar *class*, *object*, *property*, *method*, *constructor*, dan *visibility*, dilanjutkan dengan pembuatan *class library* yang dapat dipakai ulang, yaitu `Form` untuk membangun form secara dinamis dan `Database` untuk mengelola koneksi serta operasi data dengan *prepared statement*. Class library tersebut kemudian dipakai pada aplikasi modular yang memiliki *front controller* (`index.php`), *routing* dengan *whitelist*, halaman 404, struktur direktori `class`, `module`, dan `template`, serta *URL rewrite* melalui `.htaccess`. Aplikasi CRUD data barang dari Praktikum 8 diintegrasikan ke struktur tersebut, lalu dikembangkan dengan modul artikel dan kategori pada latihan pengayaan.

## Tujuan Praktikum

1. Memahami konsep dasar OOP pada PHP serta hubungan class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator `new` serta menerapkan method.
3. Membuat class library yang dapat digunakan kembali, khususnya `Form` dan `Database`.
4. Menggunakan class `Form` untuk menghasilkan field text, password, textarea, select, radio, dan checkbox.
5. Mengelola koneksi dan operasi database melalui class `Database`.
6. Menyusun aplikasi dengan direktori `class`, `module`, `template`, dan konfigurasi.
7. Menerapkan *front controller*, routing, halaman 404, dan URL rewrite melalui `.htaccess`.

## Perangkat

Laptop/PC, web browser, Visual Studio Code, PHP, dan server lokal XAMPP (Apache dan MySQL/MariaDB).

## Cara Menjalankan Server Lokal

1. Buka XAMPP Control Panel lalu klik **Start** pada modul **Apache** dan **MySQL**.
2. Salin folder `lab10_php_oop` dari repository ke `htdocs` sehingga lokasinya menjadi `C:\xampp\htdocs\lab10_php_oop`. Folder **harus langsung berada di `htdocs`** karena tautan antarhalaman dan `RewriteBase` pada `.htaccess` memakai alamat `/lab10_php_oop/`.
3. Siapkan database melalui phpMyAdmin (`http://localhost/phpmyadmin/`):
   - Database `latihan1` dengan tabel `data_barang` dari Praktikum 8 (dipakai tugas utama dan pengayaan).
   - Jalankan `pengayaan.sql` pada tab **SQL** untuk membuat tabel `kategori` dan `artikel` di database `latihan1`.
   - Jalankan `latihan3/database.sql` untuk membuat database `latihan_oop` beserta tabel `users` (dipakai Latihan 3).
4. Buka browser dan akses alamat berikut.

| Bagian | Alamat |
|---|---|
| Class Mobil | `http://localhost/lab10_php_oop/mobil.php` |
| Latihan 1 | `http://localhost/lab10_php_oop/latihan1_mahasiswa.php` |
| Penggunaan class Form | `http://localhost/lab10_php_oop/form_input.php` |
| Latihan 2 | `http://localhost/lab10_php_oop/latihan2/latihan2_form.php` |
| Latihan 3 | `http://localhost/lab10_php_oop/latihan3/latihan3_users.php` |
| Tes koneksi database | `http://localhost/lab10_php_oop/test_koneksi.php` |
| Tugas utama (CRUD barang) | `http://localhost/lab10_php_oop/barang/index` |
| Pengayaan A (class Produk) | `http://localhost/lab10_php_oop/pengayaan_a_produk.php` |
| Pengayaan D (kategori) | `http://localhost/lab10_php_oop/kategori/index` |
| Pengayaan B dan C (artikel) | `http://localhost/lab10_php_oop/artikel/index` |

5. Fitur URL ringkas (`/barang/index`) membutuhkan `mod_rewrite` aktif dan `AllowOverride All` pada Apache. Jika URL ringkas tidak terbaca, alamat `http://localhost/lab10_php_oop/index.php/barang/index` dapat dipakai untuk memeriksa apakah masalahnya ada pada konfigurasi Apache.

File PHP tidak boleh dibuka dengan klik ganda (`file://`) karena tidak diproses oleh PHP.

## Struktur File

```text
Lab10Web/
├── lab10_php_oop/
│   ├── .htaccess                 (URL rewrite)
│   ├── config.php                (konfigurasi koneksi, database latihan1)
│   ├── index.php                 (front controller / router)
│   ├── style.css
│   ├── mobil.php                 (praktik class Mobil)
│   ├── latihan1_mahasiswa.php    (Latihan 1)
│   ├── form_input.php            (penggunaan class Form)
│   ├── test_koneksi.php          (uji koneksi database)
│   ├── tambah_user.php           (contoh integrasi dari modul Bagian 6, tidak dipakai pada pengujian)
│   ├── database.sql              (database latihan_oop dan tabel users)
│   ├── pengayaan.sql             (tabel kategori dan artikel)
│   ├── pengayaan_a_produk.php    (Pengayaan A)
│   ├── class/
│   │   ├── Form.php
│   │   └── Database.php
│   ├── module/
│   │   ├── barang/    (index, tambah, ubah, hapus, helper)
│   │   ├── artikel/   (index, tambah, ubah, hapus, helper)
│   │   └── kategori/  (index, tambah, ubah, hapus)
│   ├── template/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   └── footer.php
│   ├── gambar/                   (gambar barang)
│   ├── latihan2/                 (Latihan 2)
│   │   ├── class/Form.php
│   │   ├── latihan2_form.php
│   │   └── latihan2_proses.php
│   └── latihan3/                 (Latihan 3)
│       ├── class/Database.php
│       ├── config.php
│       ├── database.sql
│       ├── latihan3_koneksi.php
│       └── latihan3_users.php
├── images/                       (screenshot untuk README)
└── README.md
```

---

## Langkah-Langkah Pengerjaan

### 1. Persiapan — Menjalankan Apache dan MySQL

**Tujuan:** Memastikan server lokal dan database siap sebelum program diuji.

**Pembahasan:** Apache berfungsi sebagai web server yang memproses PHP, sedangkan MySQL dibutuhkan oleh class `Database`. Keduanya dijalankan lewat XAMPP Control Panel dengan tombol **Start**. Folder `lab10_php_oop` diletakkan langsung di `htdocs` agar dapat diakses lewat `http://localhost/lab10_php_oop/`.

**Hasil Browser:**

![XAMPP Control Panel](images/xampp.png)

**Keterangan:**

Apache dan MySQL berstatus *running* (ditandai warna hijau).

---

### 2. Class dan Object — Class Mobil

**Tujuan:** Memahami pembuatan class, object, property, method, constructor, dan visibility.

**Pembahasan:** Dibuat file `mobil.php` berisi class `Mobil` dengan tiga property `private` (`$warna`, `$merk`, `$harga`), sebuah constructor yang memiliki nilai default, serta method `gantiWarna()` dan `tampilkanInfo()`. Dua object dibuat dengan operator `new`: `$mobilA` memakai nilai default, sedangkan `$mobilB` diberi argumen berbeda. Property dibuat `private` sehingga perubahan hanya dilakukan lewat method yang disediakan class.

**CODING (`mobil.php`):**

```php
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

echo "<h3>Mobil pertama</h3>";
$mobilA->tampilkanInfo();

$mobilA->gantiWarna("Merah");
echo "<h3>Mobil pertama setelah ganti warna</h3>";
$mobilA->tampilkanInfo();

echo "<h3>Mobil kedua</h3>";
$mobilB->tampilkanInfo();
?>
```

**Hasil Browser:**

![Class Mobil](images/class_mobil.png)

**Keterangan:**

`$mobilA` tampil dengan nilai default (BMW, Biru, Rp 10.000.000), lalu warnanya berubah menjadi Merah setelah `gantiWarna("Merah")` dipanggil. `$mobilB` (Toyota, Hijau, Rp 250.000.000) tidak ikut berubah, sehingga terbukti bahwa kedua object bersifat independen.

---

### 3. Latihan 1 — Class dan Object Mahasiswa

**Tujuan:** Membuat class `Mahasiswa` dengan constructor dan method, lalu membuktikan bahwa object bersifat independen.

**Pembahasan:** Class `Mahasiswa` memiliki property `nim`, `nama`, dan `programStudi` (semuanya `private`), constructor yang mengisi ketiganya, method `tampilkanData()`, dan method `ubahProgramStudi()`. Dibuat tiga object dengan data berbeda. Program studi `$mhs1` kemudian diubah, lalu ketiga object ditampilkan lagi. Data mahasiswa pada latihan ini adalah data contoh.

**CODING (`latihan1_mahasiswa.php`):**

```php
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
<head>
<meta charset="UTF-8">
<title>Latihan 1 - Class Mahasiswa</title>
<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 8px 14px; text-align: left; vertical-align: top; }
    th { background: #eef1f6; }
</style>
</head>
<body>
<h2>Latihan 1 - Class dan Object Mahasiswa</h2>

<table>
    <tr>
        <th></th>
        <th>Mahasiswa 1</th>
        <th>Mahasiswa 2</th>
        <th>Mahasiswa 3</th>
    </tr>
    <tr>
        <th>Data awal</th>
        <td><?php $mhs1->tampilkanData(); ?></td>
        <td><?php $mhs2->tampilkanData(); ?></td>
        <td><?php $mhs3->tampilkanData(); ?></td>
    </tr>
    <?php $mhs1->ubahProgramStudi("Manajemen Informatika"); ?>
    <tr>
        <th>Setelah Mahasiswa 1 diubah</th>
        <td><?php $mhs1->tampilkanData(); ?></td>
        <td><?php $mhs2->tampilkanData(); ?></td>
        <td><?php $mhs3->tampilkanData(); ?></td>
    </tr>
</table>

<p>Program studi <code>$mhs1</code> diubah dari Teknik Informatika menjadi Sistem Informasi.
Data <code>$mhs2</code> dan <code>$mhs3</code> tidak ikut berubah, sehingga terbukti ketiga object bersifat independen.</p>
</body>
</html>
```

**Hasil Browser:**

![Latihan 1](images/latihan1.png)

**Keterangan:**

Pada bagian "Data awal", ketiga mahasiswa tampil dengan data masing-masing. Setelah `ubahProgramStudi()` dipanggil pada `$mhs1`, hanya Mahasiswa 1 yang berubah, sedangkan Mahasiswa 2 dan Mahasiswa 3 tetap. Dengan demikian terbukti bahwa setiap object menyimpan datanya sendiri.

---

### 4. Class Library — Class Form

**Tujuan:** Membuat class `Form` yang dapat dipakai ulang untuk menghasilkan form dengan berbagai jenis field.

**Pembahasan:** File class diletakkan pada direktori `class/` dan hanya berisi deklarasi class sehingga tidak menampilkan apa pun ketika dimuat. Untuk memakainya, file dimuat dengan `require_once` dan `__DIR__`, lalu object dibuat dengan `new Form(...)`. Method `addField()` menyimpan definisi field (tipe `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, dan `file`), sedangkan `displayForm()` mencetak form. Nilai yang dicetak di-*escape* dengan `htmlspecialchars()` melalui method privat `e()`. Pada versi yang dipakai aplikasi, `addField()` memiliki parameter `$value` untuk mengisi nilai awal field dan constructor memiliki parameter `$multipart` untuk form dengan upload file.

**CODING (`class/Form.php`):**

```php
<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $multipart;

    public function __construct($action = "", $submit = "Submit Form", $multipart = false)
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->multipart = $multipart;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "file"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST"'
            . ($this->multipart ? ' enctype="multipart/form-data"' : '') . '>';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $field["value"];
            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4">'
                        . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '">';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checked = array_map('strval', (array)$value);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '">';
                    break;
                case "file":
                    echo '<input type="file" name="' . $name . '">';
                    break;
                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($value) . '">';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
```

**CODING (`form_input.php`):**

```php
<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
```

**Hasil Browser:**

![Penggunaan class Form](images/form_input.png)

**Keterangan:**

Form menampilkan field nama, email, password, radio jenis kelamin, select agama, checkbox hobi, dan textarea alamat. Semua form dibuat dari satu class tanpa menulis tag HTML form secara manual.

---

### 5. Latihan 2 — Pengembangan Form

**Tujuan:** Mengembangkan class `Form` dengan field tanggal lahir, atribut `required`, nilai default, dan halaman penerima data POST.

**Pembahasan:** Latihan dikerjakan pada folder `latihan2` yang memiliki salinan `class/Form.php` sendiri. Pengembangan yang dilakukan: (1) tipe `date` ditambahkan pada daftar tipe yang diizinkan; (2) `addField()` mendapat parameter ke-6 `$required` yang mencetak atribut `required`; (3) nilai default diberikan lewat parameter `$value` (Program Studi bernilai "Teknik Informatika" dan Alamat bernilai "Jl. Contoh No. 1"); (4) halaman `latihan2_proses.php` menerima data POST, memvalidasinya di sisi server, dan menampilkannya dengan *escaping* HTML; (5) seluruh jenis input diuji, termasuk checkbox yang dapat mengirim beberapa nilai sekaligus. Atribut `required` hanya pengecekan di browser sehingga validasi di server tetap dilakukan. Password tidak ditampilkan kembali.

**CODING (`latihan2/class/Form.php`):**

```php
<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $multipart;

    public function __construct($action = "", $submit = "Submit Form", $multipart = false)
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->multipart = $multipart;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "", $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "file", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "value" => $value, "required" => (bool)$required
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST"'
            . ($this->multipart ? ' enctype="multipart/form-data"' : '') . '>';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $field["value"];
            $req = $field["required"] ? ' required' : '';
            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checked = array_map('strval', (array)$value);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "file":
                    echo '<input type="file" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
```

**CODING (`latihan2/latihan2_form.php`):**

```php
<?php
require_once __DIR__ . '/class/Form.php';

// Parameter ke-6 pada addField() = atribut required
// Parameter ke-5 pada addField() = nilai default
$form = new Form("latihan2_proses.php", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], "", true);
$form->addField("email", "Email", "text", [], "", true);
$form->addField("pass", "Password", "password", [], "", true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], "", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], "", true);
$form->addField("program_studi", "Program Studi", "select", [
    "Sistem Informasi" => "Sistem Informasi",
    "Teknik Informatika" => "Teknik Informatika",
    "Teknik Industri" => "Teknik Industri"
], "Teknik Informatika", true);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Jl. Contoh No. 1", true);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 - Pengembangan Form</title></head>
<body>
<h2>Latihan 2 - Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
```

**CODING (`latihan2/latihan2_proses.php`):**

```php
<?php
// Halaman penerima POST untuk latihan2_form.php
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$diterima = ($_SERVER["REQUEST_METHOD"] === "POST");
$errors = [];

if ($diterima) {
    $nama          = trim($_POST["nama"] ?? "");
    $email         = trim($_POST["email"] ?? "");
    $pass          = $_POST["pass"] ?? "";
    $tanggal_lahir = trim($_POST["tanggal_lahir"] ?? "");
    $jk            = $_POST["jenis_kelamin"] ?? "";
    $prodi         = $_POST["program_studi"] ?? "";
    $hobi          = $_POST["hobi"] ?? [];
    $alamat        = trim($_POST["alamat"] ?? "");

    if (!is_array($hobi)) $hobi = [];

    // Validasi sisi server (atribut required di HTML hanya pengecekan di browser)
    if ($nama === "") $errors[] = "Nama wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
    if ($pass === "") $errors[] = "Password wajib diisi.";
    if ($tanggal_lahir === "") $errors[] = "Tanggal lahir wajib diisi.";
    if ($jk === "") $errors[] = "Jenis kelamin wajib dipilih.";
    if ($alamat === "") $errors[] = "Alamat wajib diisi.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 - Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>

<?php if (!$diterima): ?>
    <p>Tidak ada data yang dikirim. <a href="latihan2_form.php">Kembali ke form</a></p>

<?php elseif ($errors): ?>
    <ul>
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="latihan2_form.php">Kembali ke form</a></p>

<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><td>Nama Lengkap</td><td><?= e($nama) ?></td></tr>
        <tr><td>Email</td><td><?= e($email) ?></td></tr>
        <tr><td>Password</td><td>(tidak ditampilkan)</td></tr>
        <tr><td>Tanggal Lahir</td><td><?= e($tanggal_lahir) ?></td></tr>
        <tr><td>Jenis Kelamin</td><td><?= e($jk === "L" ? "Laki-laki" : ($jk === "P" ? "Perempuan" : $jk)) ?></td></tr>
        <tr><td>Program Studi</td><td><?= e($prodi) ?></td></tr>
        <tr><td>Hobi</td><td><?= $hobi ? e(implode(", ", $hobi)) : "-" ?></td></tr>
        <tr><td>Alamat Lengkap</td><td><?= nl2br(e($alamat)) ?></td></tr>
    </table>
    <p><a href="latihan2_form.php">Kembali ke form</a></p>
<?php endif; ?>
</body>
</html>
```

**Hasil Browser:**

Tampilan awal (field tanggal lahir dan nilai default):

![Latihan 2 form awal](images/l2_form_awal.png)

Pengujian `required` dengan form kosong:

![Latihan 2 required](images/l2_required.png)

Seluruh input terisi, termasuk tiga hobi:

![Latihan 2 form terisi](images/l2_form_terisi.png)

Halaman penerima data:

![Latihan 2 hasil](images/l2_hasil.png)

Pengujian *escaping* dengan nama `<b>Andi</b>`:

![Latihan 2 escaping](images/l2_escaping.png)

**Keterangan:**

Form menampilkan field tanggal lahir bertipe `date` dan nilai default pada select serta textarea. Saat form dikirim kosong, browser menolak dengan pesan "Harap isi bidang ini." karena atribut `required`. Pada pengujian lengkap, tiga hobi yang dicentang tampil sebagai satu baris (Membaca, Coding, Traveling) karena field checkbox dikirim sebagai array. Pada pengujian *escaping*, nama `<b>Andi</b>` tampil apa adanya sebagai teks dan tidak dicetak tebal, sehingga `htmlspecialchars()` bekerja dengan benar.

---

### 6. Latihan 3 — Class Database

**Tujuan:** Membuat class `Database` untuk mengelola koneksi dan operasi data (baca, tambah, hapus) dengan *prepared statement*.

**Pembahasan:** Latihan dikerjakan pada folder `latihan3` yang memiliki `config.php` dan `class/Database.php` sendiri, dengan database `latihan_oop` dan tabel `users` (`id`, `nama`, `email` yang bersifat unik). Konfigurasi koneksi dipisahkan dari class pada `config.php`. Class `Database` memiliki method `query()`, `getAllUsers()`, `insertUser()`, `deleteUser()`, dan `close()`. Method yang menerima input memakai `prepare()` dan `bind_param()` sehingga nilai input tidak digabungkan langsung ke string SQL. Halaman `latihan3_users.php` memakai class ini untuk menampilkan, menambah, dan menghapus data, dengan pesan "Berhasil" atau "Gagal" yang disimpan di sesi dan ditampilkan setelah *redirect*.

**CODING (`latihan3/database.sql`):**

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);
```

**CODING (`latihan3/config.php`):**

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
?>
```

**CODING (`latihan3/class/Database.php`):**

```php
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
```

**CODING (`latihan3/latihan3_koneksi.php`):**

```php
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Koneksi database gagal.";
}
?>
```

**CODING (`latihan3/latihan3_users.php`):**

```php
<?php
require_once __DIR__ . '/class/Database.php';
session_start();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$pesan = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

try {
    $db = new Database();
} catch (Throwable $e) {
    error_log($e->getMessage());
    die("Koneksi database gagal.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi === "tambah") {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION["pesan"] = "Gagal: nama wajib diisi dan email harus valid.";
        } else {
            try {
                $_SESSION["pesan"] = $db->insertUser($nama, $email)
                    ? "Berhasil: data user disimpan."
                    : "Gagal: data user tidak dapat disimpan.";
            } catch (mysqli_sql_exception $ex) {
                if ($ex->getCode() === 1062) {
                    $_SESSION["pesan"] = "Gagal: email sudah terdaftar.";
                } else {
                    error_log($ex->getMessage());
                    $_SESSION["pesan"] = "Gagal: terjadi kesalahan saat menyimpan data.";
                }
            }
        }
    } elseif ($aksi === "hapus") {
        $id = (int)($_POST["id"] ?? 0);
        $_SESSION["pesan"] = $db->deleteUser($id)
            ? "Berhasil: data user dihapus."
            : "Gagal: data user tidak dapat dihapus.";
    }

    header("Location: latihan3_users.php");
    exit;
}

$users = $db->getAllUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Class Database</title></head>
<body>
<h2>Latihan 3 - Data Users (class Database)</h2>

<?php if ($pesan !== ""): ?>
    <p><strong><?= e($pesan) ?></strong></p>
<?php endif; ?>

<h3>Tambah User</h3>
<form method="post" action="latihan3_users.php">
    <input type="hidden" name="aksi" value="tambah">
    <table>
        <tr><td>Nama</td><td><input type="text" name="nama"></td></tr>
        <tr><td>Email</td><td><input type="text" name="email"></td></tr>
        <tr><td colspan="2"><button type="submit">Simpan</button></td></tr>
    </table>
</form>

<h3>Daftar User</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if ($users): ?>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= e($u["id"]) ?></td>
            <td><?= e($u["nama"]) ?></td>
            <td><?= e($u["email"]) ?></td>
            <td>
                <form method="post" action="latihan3_users.php"
                      onsubmit="return confirm('Hapus user ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4">Belum ada data</td></tr>
    <?php endif; ?>
</table>
</body>
</html>
```

**Hasil Browser:**

Database `latihan_oop` dan tabel `users` di phpMyAdmin:

![Database latihan_oop](images/l3_database.png)

Struktur tabel `users`:

![Struktur tabel users](images/l3_struktur_tabel.png)

Uji koneksi:

![Uji koneksi](images/l3_koneksi.png)

Membaca data (tabel masih kosong):

![Latihan 3 baca](images/l3_baca.png)

Insert gagal karena validasi (nama kosong):

![Latihan 3 insert gagal](images/l3_insert_gagal.png)

Insert berhasil:

![Latihan 3 insert berhasil](images/l3_insert_berhasil.png)

Insert gagal karena email sudah terdaftar:

![Latihan 3 email duplikat](images/l3_email_duplikat.png)

Delete (konfirmasi dan hasil):

![Latihan 3 konfirmasi hapus](images/l3_hapus_konfirmasi.png)

![Latihan 3 hasil hapus](images/l3_hapus_hasil.png)

**Keterangan:**

Koneksi berhasil dan menampilkan "Koneksi database berhasil." Operasi baca menampilkan "Belum ada data" saat tabel kosong. Insert dengan nama kosong menghasilkan "Gagal: nama wajib diisi dan email harus valid.", insert normal menghasilkan "Berhasil: data user disimpan.", dan insert dengan email yang sama menghasilkan "Gagal: email sudah terdaftar." karena kolom `email` bersifat `UNIQUE`. Delete memunculkan dialog konfirmasi lalu pesan "Berhasil: data user dihapus."

**Mengapa input tidak boleh langsung digabungkan ke string SQL?** Pengguna dapat menyisipkan potongan perintah SQL lewat input sehingga struktur query berubah. Serangan ini disebut *SQL injection*. Misalnya `... WHERE email = '$email'` dengan input `' OR '1'='1` menjadi kondisi yang selalu benar sehingga data dapat bocor atau terhapus. Prepared statement memisahkan perintah SQL dari datanya: query dikirim dahulu dengan tanda `?`, lalu nilai dikirim terpisah lewat `bind_param()`, sehingga database memperlakukan input hanya sebagai data.

---

### 7. Tugas Utama (1) — Struktur Modular, Template, dan Routing

**Tujuan:** Menyusun kerangka aplikasi modular dari project CRUD Praktikum 8: direktori `class`, `module`, dan `template`, konfigurasi terpisah, *front controller* dengan routing *whitelist*, dan `.htaccess`.

**Pembahasan:** Project `lab8_php_database` disalin terlebih dahulu ke `lab10_php_oop` (langkah 1 tugas), lalu dipecah menurut tanggung jawabnya, dan salinan lama dihapus setelah seluruh isinya dipindahkan. Pemindahan file adalah sebagai berikut.

| File Praktikum 8 | Lokasi baru |
|---|---|
| `koneksi.php` | `config.php` (konfigurasi) dan `class/Database.php` (koneksi dan operasi data) |
| `index.php` (daftar barang) | `module/barang/index.php` |
| `tambah.php` | `module/barang/tambah.php` (form dibuat dengan class `Form`) |
| `ubah.php` | `module/barang/ubah.php` (form dibuat dengan class `Form`) |
| `hapus.php` | `module/barang/hapus.php` |
| `style.css` | `style.css` |
| (baru) | `index.php` (router), `template/header.php`, `template/sidebar.php`, `template/footer.php`, `class/Form.php`, `module/barang/helper.php` |

Pembagian tanggung jawab: `config.php` hanya berisi pengaturan koneksi; `class/` berisi class library yang dipakai ulang; `module/` berisi halaman fitur yang dikelompokkan per modul; `template/` berisi komponen layout bersama; `index.php` menjadi pintu masuk dan pengelola routing; `.htaccess` meneruskan URL ke `index.php`. Router membaca `PATH_INFO`, memecahnya menjadi segmen modul dan halaman, lalu mencocokkannya dengan daftar `$routes`. Path file yang dimuat selalu berasal dari daftar tersebut, bukan dari input URL, dan rute yang tidak terdaftar menghasilkan status HTTP 404. Fungsi `ob_start()` dipakai karena template dimuat sebelum modul, sehingga `header("Location: ...")` pada modul tetap dapat dijalankan. Kode `index.php` dan `sidebar.php` di bawah adalah versi akhir yang sudah memuat rute artikel dan kategori dari latihan pengayaan; pada tahap tugas utama hanya rute `barang` dan dua menu barang yang ada.

**CODING (`config.php`):**

```php
<?php
// Database CRUD Praktikum 8 (tabel data_barang)
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan1"
];
?>
```

**CODING (`test_koneksi.php`):**

```php
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
```

**CODING (`template/header.php`):**

```php
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="/lab10_php_oop/style.css" rel="stylesheet" type="text/css">
<title>Aplikasi Modular</title>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
```

**CODING (`template/sidebar.php`):**

```php
<nav>
    <a href="/lab10_php_oop/barang/index">Data Barang</a>
    <a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>
    <a href="/lab10_php_oop/artikel/index">Data Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <a href="/lab10_php_oop/kategori/index">Data Kategori</a>
    <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
</nav>
```

**CODING (`template/footer.php`):**

```php
</main>
</div>
<footer><p>Praktikum Pemrograman Web</p></footer>
</body>
</html>
```

**CODING (`.htaccess`):**

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab10_php_oop/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

**CODING (`index.php` — front controller):**

```php
<?php
// Output di-buffer agar header("Location: ...") di modul tetap bisa dipakai
// meskipun template/header.php sudah dimuat lebih dulu.
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

// Whitelist route
$routes = [
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",

    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",

    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        echo "<p class=\"error\">Terjadi kesalahan pada database.</p>";
    } catch (RuntimeException $e) {
        echo "<p class=\"error\">" . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
```

**Hasil Browser:**

Struktur direktori:

![Struktur direktori](images/struktur_direktori.png)

Koneksi database dari project modular:

![Koneksi database](images/koneksi_root.png)

Template, routing, dan `.htaccess` di VS Code:

![Kode template](images/kode_template.png)

![Kode router](images/kode_router.png)

![Kode .htaccess](images/kode_htaccess.png)

**Keterangan:**

Struktur direktori sesuai rancangan: `class`, `module`, `template`, serta berkas `config.php`, `index.php`, dan `.htaccess` di direktori utama. Koneksi database berhasil lewat class `Database` dengan konfigurasi dari `config.php`. Template header, sidebar, dan footer dipakai bersama oleh semua halaman sehingga perubahan menu cukup dilakukan pada `sidebar.php`.

---

### 8. Tugas Utama (2) — CRUD Modul Barang dan Pengujian

**Tujuan:** Memakai class `Form` dan `Database` pada CRUD data barang, mengelompokkannya ke `module/barang/`, lalu menguji seluruh operasi CRUD, navigasi, dan penanganan halaman tidak ditemukan.

**Pembahasan:** Class `Database` dilengkapi method `getAllBarang()`, `getBarang()`, `insertBarang()`, `updateBarang()`, dan `deleteBarang()` yang seluruhnya memakai *prepared statement*. Class `Form` mendapat tipe `file`, parameter `$value`, dan opsi `enctype` agar dapat dipakai untuk form tambah dan ubah barang yang mengunggah gambar. Fungsi validasi dan upload dikumpulkan di `module/barang/helper.php`: nama wajib diisi, kategori harus terdaftar, harga dan stok harus angka, serta format gambar dibatasi (JPG, PNG, GIF, WEBP). Jika validasi gagal, pesan kesalahan ditampilkan tanpa menghilangkan isian. Pada form ubah, gambar lama dipertahankan jika tidak ada file baru yang dipilih. Class `Form` versi akhir dan kode `Database` ditampilkan lengkap di bawah; method kategori dan artikel pada `Database` ditambahkan pada latihan pengayaan.

**CODING (`class/Database.php`):**

```php
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- Contoh dari modul (tabel users, Latihan 3) ---------- */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- CRUD data_barang (dari Praktikum 8) ---------- */

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertBarang($kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiii", $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok);
        return $stmt->execute();
    }

    // Jika $gambar null, kolom gambar tidak diubah (gambar lama dipertahankan)
    public function updateBarang($id, $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        if ($gambar !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
                 WHERE id_barang=?"
            );
            $stmt->bind_param("ssiiisi", $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?
                 WHERE id_barang=?"
            );
            $stmt->bind_param("ssiiii", $nama, $kategori, $harga_jual, $harga_beli, $stok, $id);
        }
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- Kategori (Pengayaan D) ---------- */

    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id_kategori");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategori($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- Artikel (Pengayaan C) ---------- */

    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT a.*, k.nama_kategori
             FROM artikel a
             LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
             ORDER BY a.id_artikel DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertArtikel($judul, $id_kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, id_kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sisss", $judul, $id_kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $id_kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, id_kategori = ?, status = ?, tag = ?, isi = ?
             WHERE id_artikel = ?"
        );
        $stmt->bind_param("sisssi", $judul, $id_kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
```

**CODING (`module/barang/helper.php`):**

```php
<?php
// Fungsi bantu untuk modul barang (dipakai tambah.php dan ubah.php)

function kategoriBarang()
{
    return [
        "Komputer"   => "Komputer",
        "Elektronik" => "Elektronik",
        "Hand Phone" => "Hand Phone"
    ];
}

function validasiBarang($data)
{
    $errors = [];
    if ($data["nama"] === "") {
        $errors[] = "Nama barang wajib diisi.";
    } elseif (strlen($data["nama"]) > 50) {
        $errors[] = "Nama barang maksimal 50 karakter.";
    }
    if (!array_key_exists($data["kategori"], kategoriBarang())) {
        $errors[] = "Kategori tidak valid.";
    }
    foreach (["harga_jual" => "Harga jual", "harga_beli" => "Harga beli", "stok" => "Stok"] as $k => $label) {
        if (!ctype_digit($data[$k])) {
            $errors[] = $label . " harus berupa angka (0 atau lebih).";
        }
    }
    return $errors;
}

// Mengembalikan nama file yang tersimpan, atau null jika tidak ada file baru
function uploadGambar($file, &$errors)
{
    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) return null;
    if ($file["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload gambar gagal.";
        return null;
    }
    $filename = str_replace(' ', '_', basename($file["name"]));
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"], true)) {
        $errors[] = "Format gambar harus jpg, jpeg, png, gif, atau webp.";
        return null;
    }
    $destination = __DIR__ . '/../../gambar/' . $filename;
    if (!move_uploaded_file($file["tmp_name"], $destination)) {
        $errors[] = "Gambar tidak dapat disimpan.";
        return null;
    }
    return $filename;
}

function tampilkanError($errors)
{
    if (!$errors) return;
    echo '<ul class="error">';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err, ENT_QUOTES, "UTF-8") . '</li>';
    }
    echo '</ul>';
}
?>
```

**CODING (`module/barang/index.php`):**

```php
<?php
$db = new Database();
$daftar = $db->getAllBarang();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Data Barang</h2>
<p><a href="/lab10_php_oop/barang/tambah">Tambah Barang</a></p>
<table class="barang">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td>
                <?php if (!empty($row['gambar'])): ?>
                <img src="/lab10_php_oop/gambar/<?= $e($row['gambar']) ?>" alt="<?= $e($row['nama']) ?>">
                <?php endif; ?>
            </td>
            <td><?= $e($row['nama']) ?></td>
            <td><?= $e($row['kategori']) ?></td>
            <td><?= $e($row['harga_beli']) ?></td>
            <td><?= $e($row['harga_jual']) ?></td>
            <td><?= $e($row['stok']) ?></td>
            <td>
                <a href="/lab10_php_oop/barang/ubah?id=<?= (int)$row['id_barang'] ?>">Ubah</a>
                <a href="/lab10_php_oop/barang/hapus?id=<?= (int)$row['id_barang'] ?>"
                   onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
</table>
```

**CODING (`module/barang/tambah.php`):**

```php
<?php
require_once __DIR__ . '/helper.php';

$errors = [];
$old = ["nama" => "", "kategori" => "Komputer", "harga_jual" => "", "harga_beli" => "", "stok" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiBarang($old);
    $gambar = null;
    if (!$errors) {
        $gambar = uploadGambar($_FILES["file_gambar"] ?? null, $errors);
    }
    if (!$errors) {
        $db = new Database();
        if ($db->insertBarang($old["kategori"], $old["nama"], $gambar,
                (int)$old["harga_beli"], (int)$old["harga_jual"], (int)$old["stok"])) {
            header("Location: /lab10_php_oop/barang/index");
            exit;
        }
        $errors[] = "Data gagal disimpan.";
    }
}

$form = new Form("/lab10_php_oop/barang/tambah", "Simpan", true);
$form->addField("nama", "Nama Barang", "text", [], $old["nama"]);
$form->addField("kategori", "Kategori", "select", kategoriBarang(), $old["kategori"]);
$form->addField("harga_jual", "Harga Jual", "text", [], $old["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "text", [], $old["harga_beli"]);
$form->addField("stok", "Stok", "text", [], $old["stok"]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Tambah Barang</h2>
<?php tampilkanError($errors); ?>
<?php $form->displayForm(); ?>
```

**CODING (`module/barang/ubah.php`):**

```php
<?php
require_once __DIR__ . '/helper.php';

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$barang = $db->getBarang($id);

if (!$barang) {
    http_response_code(404);
    echo "<h2>Data tidak tersedia</h2>";
    echo '<p><a href="/lab10_php_oop/barang/index">Kembali</a></p>';
    return;
}

$errors = [];
$old = [
    "nama" => $barang["nama"], "kategori" => $barang["kategori"],
    "harga_jual" => $barang["harga_jual"], "harga_beli" => $barang["harga_beli"],
    "stok" => $barang["stok"]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiBarang($old);
    $gambar = null;
    if (!$errors) {
        $gambar = uploadGambar($_FILES["file_gambar"] ?? null, $errors);
    }
    if (!$errors) {
        if ($db->updateBarang($id, $old["kategori"], $old["nama"], $gambar,
                (int)$old["harga_beli"], (int)$old["harga_jual"], (int)$old["stok"])) {
            header("Location: /lab10_php_oop/barang/index");
            exit;
        }
        $errors[] = "Data gagal diubah.";
    }
}

$form = new Form("/lab10_php_oop/barang/ubah?id=" . $id, "Simpan", true);
$form->addField("nama", "Nama Barang", "text", [], $old["nama"]);
$form->addField("kategori", "Kategori", "select", kategoriBarang(), $old["kategori"]);
$form->addField("harga_jual", "Harga Jual", "text", [], $old["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "text", [], $old["harga_beli"]);
$form->addField("stok", "Stok", "text", [], $old["stok"]);
$form->addField("file_gambar", "File Gambar", "file");
?>
<h2>Ubah Barang</h2>
<?php tampilkanError($errors); ?>
<?php if (!empty($barang["gambar"])): ?>
<p>Gambar saat ini:<br>
<img src="/lab10_php_oop/gambar/<?= htmlspecialchars($barang["gambar"], ENT_QUOTES, "UTF-8") ?>" alt="gambar barang"></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
```

**CODING (`module/barang/hapus.php`):**

```php
<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$db->deleteBarang($id);
header("Location: /lab10_php_oop/barang/index");
exit;
```

**CODING (`style.css`):**

```css
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f5f6f8;
    color: #222;
    margin: 0;
}
header, .layout, footer {
    width: 1000px;
    max-width: 95%;
    margin: 0 auto;
}
header h1 {
    margin: 0;
    padding: 20px 0 12px;
    border-bottom: 2px solid #2b5fd9;
}
.layout {
    display: flex;
    gap: 24px;
    align-items: flex-start;
    margin-top: 20px;
    margin-bottom: 20px;
}
nav {
    width: 170px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 8px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
nav a {
    display: block;
    padding: 8px 10px;
    border-radius: 4px;
    color: #2b5fd9;
    text-decoration: none;
}
nav a:hover {
    background: #e8efff;
}
main {
    flex: 1;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 4px 20px 20px;
    min-width: 0;
}
main h2 {
    margin: 16px 0;
}
main > p > a, main > a {
    display: inline-block;
    background: #2b5fd9;
    color: #fff;
    text-decoration: none;
    padding: 7px 14px;
    border-radius: 4px;
}
footer {
    border-top: 1px solid #ddd;
    text-align: center;
    color: #666;
    padding: 10px 0 20px;
}
table {
    border-collapse: collapse;
    width: 100%;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px 10px;
    text-align: left;
    vertical-align: middle;
}
th {
    background: #eef1f6;
    text-align: center;
}
table.barang td:nth-child(4), table.barang td:nth-child(5), table.barang td:nth-child(6) {
    text-align: right;
}
table.barang td:first-child {
    text-align: center;
}
td:last-child a {
    margin-right: 8px;
}
img {
    width: 60px;
    height: 80px;
    object-fit: contain;
}
form td:first-child {
    width: 130px;
    text-align: left;
    border: none;
}
form td {
    border: none;
}
form input[type="text"], form select, form textarea {
    padding: 6px;
    width: 240px;
}
form textarea {
    width: 320px;
}
form button {
    background: #2b5fd9;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 8px 16px;
    cursor: pointer;
}
.error {
    color: #b00020;
}
td form {
    display: inline;
    margin: 0;
}
td form button {
    background: #c62828;
    padding: 3px 10px;
    font-size: 13px;
}
```

**Hasil Browser:**

Daftar barang (Read):

![Daftar barang](images/tu_list.png)

Form tambah dan validasi:

![Form tambah](images/tu_form_tambah.png)

![Validasi form](images/tu_validasi.png)

Tambah data (Create):

![Tambah data terisi](images/tu_tambah_terisi.png)

![Hasil tambah](images/tu_tambah_hasil.png)

Form ubah (data lama) dan form ubah setelah isian diganti:

![Form ubah data lama](images/tu_ubah_lama.png)

![Form ubah data baru](images/tu_ubah_baru.png)

Hasil ubah (Update), termasuk gambar lama yang tetap dipertahankan:

![Hasil ubah](images/tu_ubah_hasil.png)

Hapus (Delete):

![Konfirmasi hapus](images/tu_hapus_konfirmasi.png)

![Hasil hapus](images/tu_hapus_hasil.png)

Navigasi lewat menu sidebar:

![Navigasi](images/tu_navigasi.jpeg)

Halaman tidak ditemukan:

![404 modul](images/tu_404.png)

![Data tidak tersedia](images/tu_data_tidak_ada.png)

**Keterangan:**

| No | Pengujian | Hasil |
|---|---|---|
| 1 | Daftar data | Tabel barang tampil dengan gambar, menu, dan footer |
| 2 | Form tambah | Form dibuat dari class `Form` |
| 3 | Validasi | Pesan kesalahan muncul dan isian lain tidak hilang |
| 4 | Tambah data | Data "HP iPhone 17" muncul pada daftar |
| 5 | Form ubah | Form terisi data lama dan gambar lama tampil |
| 6 | Ubah data | Nama menjadi "HP iPhone 17 Pro", harga jual dan stok berubah |
| 7 | Ubah tanpa ganti gambar | Gambar lama tetap tampil |
| 8 | Hapus | Dialog konfirmasi muncul, data hilang dari daftar |
| 9 | Navigasi | Menu sidebar berpindah halaman tanpa error |
| 10 | Rute tidak terdaftar (`/admin/rahasia`) | Tampil "404 - Modul atau halaman tidak ditemukan" |
| 11 | Data tidak ada (`barang/ubah?id=9999`) | Tampil "Data tidak tersedia" dengan status 404 |

Seluruh operasi CRUD berjalan melalui class `Form` dan `Database` dengan struktur modular.

---

### 9. Latihan Pengayaan A — Class Produk

**Tujuan:** Membuat class `Produk` dengan visibility yang tepat sehingga perubahan data hanya dilakukan melalui method.

**Pembahasan:** Class `Produk` memiliki property `kode`, `nama`, `harga`, dan `stok` (semuanya `private`), constructor, `ubahHarga()`, `tambahStok()`, dan `tampilkanInfo()`. Method `ubahHarga()` menolak nilai negatif atau non-angka, dan `tambahStok()` menolak jumlah nol atau negatif; keduanya mengembalikan `true` jika berhasil dan `false` jika ditolak. Percobaan mengubah `$produk1->harga` langsung dari luar class dibungkus `try/catch` untuk membuktikan bahwa property `private` tidak dapat diakses.

**CODING (`pengayaan_a_produk.php`):**

```php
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
```

**Hasil Browser:**

![Pengayaan A](images/pa_produk.png)

**Keterangan:**

Data awal dua produk tampil. Setelah `ubahHarga(475000)` dan `tambahStok(5)`, harga Produk 1 menjadi Rp 475.000 dan stoknya 15. `ubahHarga(-1000)` dan `tambahStok(0)` ditolak. Akses langsung ke property menghasilkan pesan "Cannot access private property Produk::$harga" dan data Produk 1 tidak berubah.

---

### 10. Latihan Pengayaan D — Modul Kategori

**Tujuan:** Menambahkan modul kategori dengan halaman index, tambah, dan ubah, menu kategori pada sidebar, dan memastikan route tidak valid menghasilkan 404.

**Pembahasan:** Latihan D dikerjakan lebih dahulu dari B dan C karena artikel membutuhkan data kategori. Tabel `kategori` dan `artikel` dibuat dengan `pengayaan.sql` pada database `latihan1`; kolom `id_kategori` pada artikel berupa *foreign key* dengan `ON DELETE SET NULL` sehingga artikel tidak ikut terhapus saat kategorinya dihapus. Modul `module/kategori/` berisi `index.php`, `tambah.php`, `ubah.php`, dan `hapus.php`, ditambah empat route baru pada *whitelist* dan dua menu baru pada `sidebar.php`. Nama kategori bersifat unik: kesalahan duplikat (kode 1062) ditangkap dan diganti pesan "Nama kategori sudah ada." Penghapusan memakai form dengan metode POST dan dialog konfirmasi. Daftar kategori diurutkan berdasarkan `id_kategori`.

**CODING (`pengayaan.sql`):**

```sql
USE latihan1;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE artikel (
    id_artikel INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    id_kategori INT NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    tag VARCHAR(150) NULL,
    isi TEXT NOT NULL,
    dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori) VALUES ('Teknologi'), ('Pendidikan'), ('Berita');
```

**CODING (`module/kategori/index.php`):**

```php
<?php
$db = new Database();
$daftar = $db->getAllKategori();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Data Kategori</h2>
<p><a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a></p>
<table>
    <tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= (int)$row['id_kategori'] ?></td>
            <td><?= $e($row['nama_kategori']) ?></td>
            <td>
                <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row['id_kategori'] ?>">Ubah</a>
                <form method="post" action="/lab10_php_oop/kategori/hapus"
                      onsubmit="return confirm('Hapus kategori ini? Artikel di kategori ini akan menjadi tanpa kategori.')">
                    <input type="hidden" name="id" value="<?= (int)$row['id_kategori'] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">Belum ada kategori</td></tr>
    <?php endif; ?>
</table>
```

**CODING (`module/kategori/tambah.php`):**

```php
<?php
$errors = [];
$nama = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    if ($nama === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } elseif (strlen($nama) > 50) {
        $errors[] = "Nama kategori maksimal 50 karakter.";
    }

    if (!$errors) {
        $db = new Database();
        try {
            if ($db->insertKategori($nama)) {
                header("Location: /lab10_php_oop/kategori/index");
                exit;
            }
            $errors[] = "Data gagal disimpan.";
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors[] = "Nama kategori sudah ada.";
            } else {
                error_log($ex->getMessage());
                $errors[] = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}

$form = new Form("/lab10_php_oop/kategori/tambah", "Simpan");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $nama, true);
?>
<h2>Tambah Kategori</h2>
<?php if ($errors): ?>
<ul class="error">
    <?php foreach ($errors as $err): ?>
    <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
<?php $form->displayForm(); ?>
```

**CODING (`module/kategori/ubah.php`):**

```php
<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$kategori = $db->getKategori($id);

if (!$kategori) {
    http_response_code(404);
    echo "<h2>Data tidak tersedia</h2>";
    echo '<p><a href="/lab10_php_oop/kategori/index">Kembali</a></p>';
    return;
}

$errors = [];
$nama = $kategori["nama_kategori"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    if ($nama === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } elseif (strlen($nama) > 50) {
        $errors[] = "Nama kategori maksimal 50 karakter.";
    }

    if (!$errors) {
        try {
            if ($db->updateKategori($id, $nama)) {
                header("Location: /lab10_php_oop/kategori/index");
                exit;
            }
            $errors[] = "Data gagal diubah.";
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors[] = "Nama kategori sudah ada.";
            } else {
                error_log($ex->getMessage());
                $errors[] = "Terjadi kesalahan saat mengubah data.";
            }
        }
    }
}

$form = new Form("/lab10_php_oop/kategori/ubah?id=" . $id, "Simpan");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $nama, true);
?>
<h2>Ubah Kategori</h2>
<?php if ($errors): ?>
<ul class="error">
    <?php foreach ($errors as $err): ?>
    <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
<?php $form->displayForm(); ?>
```

**CODING (`module/kategori/hapus.php`):**

```php
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $db = new Database();
    $db->deleteKategori($id);
}
header("Location: /lab10_php_oop/kategori/index");
exit;
```

**Hasil Browser:**

Tabel `kategori` dan `artikel` pada database `latihan1`:

![Tabel kategori dan artikel](images/pd_tabel.png)

Daftar kategori dan menu sidebar yang baru:

![Daftar kategori](images/pd_list.png)

Tambah kategori "Olahraga" dan hasilnya:

![Tambah kategori](images/pd_tambah.png)

![Hasil tambah kategori](images/pd_tambah_hasil.png)

Tambah nama yang sama:

![Kategori duplikat](images/pd_duplikat.png)

Ubah kategori (Olahraga diganti menjadi Hiburan) dan hasilnya:

![Ubah kategori](images/pd_ubah.png)

![Hasil ubah kategori](images/pd_ubah_hasil.png)

Hapus kategori:

![Konfirmasi hapus kategori](images/pd_hapus_konfirmasi.png)

![Hasil hapus kategori](images/pd_hapus_hasil.png)

Route tidak valid:

![404 kategori](images/pd_404.png)

**Keterangan:**

Daftar kategori menampilkan Teknologi, Pendidikan, dan Berita. Kategori "Olahraga" berhasil ditambahkan, diubah menjadi "Hiburan", lalu dihapus setelah dialog konfirmasi. Menambahkan nama yang sudah ada menghasilkan "Nama kategori sudah ada." Alamat `/kategori/rahasia` yang tidak terdaftar pada *whitelist* menghasilkan halaman 404.

---

### 11. Latihan Pengayaan B — Form Artikel dengan Validasi Server-Side

**Tujuan:** Membuat form artikel (judul, kategori, status, tag, dan isi) dengan validasi server-side untuk field wajib dan pesan kesalahan tanpa menghilangkan data input.

**Pembahasan:** Form dibuat dengan class `Form` melalui fungsi `bentukFormArtikel()` pada `module/artikel/helper.php`. Pilihan kategori diambil dari tabel `kategori` lewat `opsiKategori()`, dengan pilihan awal "-- Pilih Kategori --". Fungsi `validasiArtikel()` memeriksa judul (wajib, maksimal 150 karakter), kategori (wajib dan harus terdaftar), status (hanya `draft` atau `publish`), tag (maksimal 150 karakter), dan isi (wajib). Seluruh nilai di-`trim()` terlebih dahulu. Jika ada kesalahan, daftar pesan ditampilkan di atas form dan setiap field diisi kembali dengan nilai yang sudah diketik melalui parameter `$value`. Parameter ke-6 `true` pada `addField()` menandai field wajib; pada `Form.php` versi project saat ini kewajiban field divalidasi di sisi server, sehingga pesan kesalahan yang tampil berasal dari `validasiArtikel()`. Bila tidak ada kategori, form menampilkan peringatan dan tautan untuk menambah kategori.

**CODING (`module/artikel/helper.php`):**

```php
<?php
// Fungsi bantu modul artikel (Pengayaan B dan C)

function statusArtikel()
{
    return ["draft" => "Draft", "publish" => "Publish"];
}

// Opsi select kategori: ["" => "-- Pilih Kategori --", id => nama, ...]
function opsiKategori($db)
{
    $opsi = ["" => "-- Pilih Kategori --"];
    foreach ($db->getAllKategori() as $k) {
        $opsi[$k["id_kategori"]] = $k["nama_kategori"];
    }
    return $opsi;
}

function validasiArtikel($d, $opsiKategori)
{
    $errors = [];
    if ($d["judul"] === "") {
        $errors[] = "Judul wajib diisi.";
    } elseif (strlen($d["judul"]) > 150) {
        $errors[] = "Judul maksimal 150 karakter.";
    }
    if ($d["id_kategori"] === "" || !isset($opsiKategori[$d["id_kategori"]])) {
        $errors[] = "Kategori wajib dipilih.";
    }
    if (!array_key_exists($d["status"], statusArtikel())) {
        $errors[] = "Status tidak valid.";
    }
    if (strlen($d["tag"]) > 150) {
        $errors[] = "Tag maksimal 150 karakter.";
    }
    if ($d["isi"] === "") {
        $errors[] = "Isi artikel wajib diisi.";
    }
    return $errors;
}

function tampilkanErrorArtikel($errors)
{
    if (!$errors) return;
    echo '<ul class="error">';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err, ENT_QUOTES, "UTF-8") . '</li>';
    }
    echo '</ul>';
}

function bentukFormArtikel($action, $opsiKategori, $old)
{
    $form = new Form($action, "Simpan");
    $form->addField("judul", "Judul", "text", [], $old["judul"], true);
    $form->addField("id_kategori", "Kategori", "select", $opsiKategori, $old["id_kategori"], true);
    $form->addField("status", "Status", "select", statusArtikel(), $old["status"], true);
    $form->addField("tag", "Tag (pisahkan dengan koma)", "text", [], $old["tag"]);
    $form->addField("isi", "Isi", "textarea", [], $old["isi"], true);
    return $form;
}
?>
```

**CODING (`module/artikel/tambah.php`):**

```php
<?php
require_once __DIR__ . '/helper.php';

$db = new Database();
$opsiKategori = opsiKategori($db);
$errors = [];
$old = ["judul" => "", "id_kategori" => "", "status" => "draft", "tag" => "", "isi" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiArtikel($old, $opsiKategori);

    if (!$errors) {
        if ($db->insertArtikel($old["judul"], (int)$old["id_kategori"], $old["status"],
                $old["tag"], $old["isi"])) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }
        $errors[] = "Data gagal disimpan.";
    }
}

$form = bentukFormArtikel("/lab10_php_oop/artikel/tambah", $opsiKategori, $old);
?>
<h2>Tambah Artikel</h2>
<?php if (count($opsiKategori) === 1): ?>
<p class="error">Belum ada kategori. <a href="/lab10_php_oop/kategori/tambah">Tambah kategori</a> terlebih dahulu.</p>
<?php endif; ?>
<?php tampilkanErrorArtikel($errors); ?>
<?php $form->displayForm(); ?>
```

**Hasil Browser:**

Form kosong:

![Form artikel kosong](images/pb_form.png)

Judul terisi tetapi kategori dan isi kosong:

![Validasi sebagian](images/pb_error_sebagian.png)

Seluruh field kosong:

![Validasi semua kosong](images/pb_error_semua.png)

**Keterangan:**

Form menampilkan field judul, kategori (berisi data dari tabel kategori), status, tag, dan isi. Ketika hanya judul "LATIHAN 1 PHP" yang diisi, muncul pesan "Kategori wajib dipilih." dan "Isi artikel wajib diisi." dan judul tetap ada pada form. Ketika semua field kosong, muncul tiga pesan kesalahan untuk judul, kategori, dan isi.

---

### 12. Latihan Pengayaan C — Database Artikel

**Tujuan:** Menambahkan operasi baca, insert, update, dan delete artikel pada class `Database` memakai *prepared statement*, lalu mengujinya dengan input yang mengandung tanda kutip dan karakter khusus.

**Pembahasan:** Method baru pada `Database` adalah `getAllArtikel()` (memakai `LEFT JOIN` ke tabel kategori agar nama kategori tampil), `getArtikel()`, `insertArtikel()`, `updateArtikel()`, dan `deleteArtikel()`. Method yang menerima input memakai `prepare()` dan `bind_param()`, sehingga tanda kutip dan karakter khusus tersimpan apa adanya dan tidak merusak query. Saat ditampilkan, seluruh nilai di-*escape* dengan `htmlspecialchars()` sehingga tag HTML tampil sebagai teks. Halaman `module/artikel/` terdiri dari `index.php` (daftar), `tambah.php` (sudah dibahas pada langkah 11), `ubah.php`, dan `hapus.php` (hanya menerima POST). Method kategori dan artikel pada `Database` dapat dilihat pada listing `class/Database.php` di langkah 8.

**CODING (`module/artikel/index.php`):**

```php
<?php
$db = new Database();
$daftar = $db->getAllArtikel();
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<h2>Data Artikel</h2>
<p><a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a></p>
<table>
    <tr>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Tag</th>
        <th>Dibuat</th>
        <th>Aksi</th>
    </tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= $e($row['judul']) ?></td>
            <td><?= $row['nama_kategori'] !== null ? $e($row['nama_kategori']) : '-' ?></td>
            <td><?= $e($row['status']) ?></td>
            <td><?= $e($row['tag']) ?></td>
            <td><?= $e($row['dibuat']) ?></td>
            <td>
                <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row['id_artikel'] ?>">Ubah</a>
                <form method="post" action="/lab10_php_oop/artikel/hapus"
                      onsubmit="return confirm('Hapus artikel ini?')">
                    <input type="hidden" name="id" value="<?= (int)$row['id_artikel'] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6">Belum ada artikel</td></tr>
    <?php endif; ?>
</table>
```

**CODING (`module/artikel/ubah.php`):**

```php
<?php
require_once __DIR__ . '/helper.php';

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$artikel = $db->getArtikel($id);

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Data tidak tersedia</h2>";
    echo '<p><a href="/lab10_php_oop/artikel/index">Kembali</a></p>';
    return;
}

$opsiKategori = opsiKategori($db);
$errors = [];
$old = [
    "judul" => $artikel["judul"],
    "id_kategori" => (string)$artikel["id_kategori"],
    "status" => $artikel["status"],
    "tag" => (string)$artikel["tag"],
    "isi" => $artikel["isi"]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? "");
    }
    $errors = validasiArtikel($old, $opsiKategori);

    if (!$errors) {
        if ($db->updateArtikel($id, $old["judul"], (int)$old["id_kategori"], $old["status"],
                $old["tag"], $old["isi"])) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }
        $errors[] = "Data gagal diubah.";
    }
}

$form = bentukFormArtikel("/lab10_php_oop/artikel/ubah?id=" . $id, $opsiKategori, $old);
?>
<h2>Ubah Artikel</h2>
<?php tampilkanErrorArtikel($errors); ?>
<?php $form->displayForm(); ?>
```

**CODING (`module/artikel/hapus.php`):**

```php
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    $db = new Database();
    $db->deleteArtikel($id);
}
header("Location: /lab10_php_oop/artikel/index");
exit;
```

**Hasil Browser:**

Tambah artikel dengan karakter khusus:

![Tambah artikel terisi](images/pc_tambah_terisi.png)

Daftar artikel (Read):

![Daftar artikel](images/pc_list.png)

Form ubah (status dan tag diganti) dan hasilnya (Update):

![Form ubah artikel](images/pc_ubah_form.png)

![Hasil ubah artikel](images/pc_ubah_hasil.png)

Hapus (Delete):

![Konfirmasi hapus artikel](images/pc_hapus_konfirmasi.png)

![Hasil hapus artikel](images/pc_hapus_hasil.png)

**Keterangan:**

Artikel dengan judul `Belajar "PHP" & 'OOP' <b>` tersimpan dan tampil apa adanya sebagai teks, tidak ada bagian yang tercetak tebal. Kolom kategori menampilkan nama kategori dari tabel `kategori`. Pada pengujian ubah, status berubah menjadi draft dan tag menjadi `oop, php`. Setelah dialog konfirmasi, artikel terhapus dan daftar menampilkan "Belum ada artikel". Hal ini membuktikan prepared statement menangani tanda kutip, karakter `&`, dan tag HTML dengan aman.

---

## Daftar Route

Seluruh route dikelola oleh `index.php` melalui `PATH_INFO` dan *whitelist* `$routes`. Route default (tanpa path) adalah `barang/index`. Alamat yang tidak terdaftar menghasilkan halaman 404 dengan status HTTP 404.

| Route | Alamat | File | Keterangan |
|---|---|---|---|
| `barang/index` | `/lab10_php_oop/barang/index` | `module/barang/index.php` | Daftar barang (default) |
| `barang/tambah` | `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | Form dan proses tambah barang |
| `barang/ubah` | `/lab10_php_oop/barang/ubah?id=...` | `module/barang/ubah.php` | Form dan proses ubah barang |
| `barang/hapus` | `/lab10_php_oop/barang/hapus?id=...` | `module/barang/hapus.php` | Proses hapus barang (tautan dengan konfirmasi) |
| `artikel/index` | `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Daftar artikel |
| `artikel/tambah` | `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Form dan proses tambah artikel |
| `artikel/ubah` | `/lab10_php_oop/artikel/ubah?id=...` | `module/artikel/ubah.php` | Form dan proses ubah artikel |
| `artikel/hapus` | `/lab10_php_oop/artikel/hapus` | `module/artikel/hapus.php` | Proses hapus artikel (hanya POST) |
| `kategori/index` | `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | Daftar kategori |
| `kategori/tambah` | `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | Form dan proses tambah kategori |
| `kategori/ubah` | `/lab10_php_oop/kategori/ubah?id=...` | `module/kategori/ubah.php` | Form dan proses ubah kategori |
| `kategori/hapus` | `/lab10_php_oop/kategori/hapus` | `module/kategori/hapus.php` | Proses hapus kategori (hanya POST) |
| selain di atas | | | Halaman 404 |

---

## Langkah Pengujian

1. Jalankan Apache dan MySQL, lalu pastikan database dan tabel sudah dibuat (lihat bagian **Cara Menjalankan Server Lokal**).
2. Buka `http://localhost/lab10_php_oop/barang/index` dan pastikan daftar barang tampil dengan template, sidebar, dan footer.
3. Uji CRUD barang: tambah data (dengan dan tanpa gambar), ubah data (dengan dan tanpa mengganti gambar), dan hapus data. Uji juga form tambah dengan nama kosong atau harga berisi huruf untuk memastikan pesan kesalahan muncul dan isian tidak hilang.
4. Uji navigasi dengan mengklik menu pada sidebar.
5. Uji halaman tidak ditemukan: buka `/lab10_php_oop/admin/rahasia`, `/lab10_php_oop/kategori/rahasia`, dan `/lab10_php_oop/barang/ubah?id=9999`.
6. Uji modul kategori: tambah, tambah dengan nama yang sama, ubah, dan hapus.
7. Uji modul artikel: kirim form dengan isian tidak lengkap, lalu tambah artikel dengan judul `Belajar "PHP" & 'OOP' <b>`, ubah, dan hapus.
8. Uji latihan: `mobil.php`, `latihan1_mahasiswa.php`, `form_input.php`, `latihan2/latihan2_form.php`, `latihan3/latihan3_users.php`, dan `pengayaan_a_produk.php`.
9. Jika URL ringkas tidak terbaca, periksa `RewriteBase`, `mod_rewrite`, `AllowOverride`, dan nilai `PATH_INFO`.

---

## Alur Kerja Aplikasi

Browser mengirim *request*, lalu Apache menerapkan aturan `.htaccess`. `index.php` membaca path, memilih route dari *whitelist*, dan memuat class library. Template `header.php` menyiapkan layout, modul menjalankan fiturnya, class `Form` menyediakan form, class `Database` menyediakan akses data, kemudian `footer.php` menutup halaman dan *response* HTML dikirim ke browser.

```text
Browser
   | Request: /lab10_php_oop/barang/tambah
   v
Apache + .htaccess
   v
index.php (Front Controller / Router)
   +----> memuat class library (Database.php, Form.php)
   +----> memilih route barang/tambah dari whitelist
   +----> template/header.php (+ sidebar.php)
   +----> module/barang/tambah.php
   |         +----> Form.php
   |         +----> Database.php
   +----> template/footer.php
   v
Response HTML ke Browser
```

---

## Jawaban Pertanyaan Pemahaman

**1. Jelaskan perbedaan class dan object dengan contoh.**

*Class* adalah cetak biru yang mendefinisikan property dan method, sedangkan *object* adalah instance nyata yang dibuat dari class tersebut. Contoh pada praktikum: `Mobil` adalah class, sedangkan `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object berbeda dari class yang sama. Perubahan warna pada `$mobilA` tidak mengubah `$mobilB`.

**2. Apa fungsi constructor dan kapan `__construct()` dijalankan?**

Constructor berfungsi memberi nilai awal pada property object. `__construct()` dijalankan otomatis tepat ketika object dibuat dengan operator `new`. Pada class `Mobil`, constructor mengisi `$warna`, `$merk`, dan `$harga`, dan nilai default dipakai jika argumen tidak diberikan.

**3. Jelaskan perbedaan `public`, `private`, dan `protected`.**

`public` dapat diakses dari luar maupun dari dalam class. `private` hanya dapat diakses dari class yang mendeklarasikannya. `protected` dapat diakses dari class itu sendiri dan class turunannya. Pada praktikum, property `Mobil` dan `Produk` dibuat `private` sehingga perubahan dilakukan lewat method. Percobaan mengubah `$produk1->harga` langsung menghasilkan error "Cannot access private property". Pada class `Database`, property `$conn` dibuat `protected` agar dapat diwariskan.

**4. Apa fungsi `$this` di dalam method class?**

`$this` adalah referensi ke object yang sedang menjalankan method. Dengan `$this->warna`, method mengakses property milik object tersebut, sehingga method yang sama dapat dipakai oleh banyak object dengan data masing-masing.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**

File class hanya berisi deklarasi (cetak biru) dan tidak memiliki perintah yang mencetak keluaran. Halaman baru muncul ketika file dimuat dengan `require_once`, object dibuat dengan `new`, lalu method seperti `displayForm()` dipanggil. Dengan begitu satu file class dapat dipakai ulang oleh banyak halaman tanpa menampilkan apa pun saat dimuat.

**6. Jelaskan alur penggunaan class `Form` dari membuat object hingga menampilkan form.**

(1) File class dimuat dengan `require_once __DIR__ . '/class/Form.php'`. (2) Object dibuat dengan `new Form($action, $submit)` yang menyimpan tujuan form dan teks tombol. (3) Field didefinisikan dengan `addField()` untuk setiap input beserta tipe, opsi, dan nilai awalnya. (4) `displayForm()` dipanggil pada tempat form ingin ditampilkan, lalu method ini mencetak tag form, setiap field sesuai tipenya, dan tombol kirim.

**7. Apa tanggung jawab class `Database`?**

Class `Database` bertanggung jawab atas koneksi ke database dan operasi data. Pada praktikum, class ini membuka koneksi `mysqli` memakai konfigurasi, menyediakan method baca, tambah, ubah, dan hapus dengan *prepared statement*, serta menutup koneksi. Halaman modul cukup memanggil method seperti `insertBarang()` tanpa menulis query sendiri.

**8. Mengapa konfigurasi koneksi dipisahkan dari class `Database`?**

Agar class dapat dipakai pada lingkungan berbeda tanpa diubah, karena host, user, password, dan nama database cukup diganti pada `config.php`. Pemisahan juga membuat kredensial berada pada satu file yang mudah diamankan dan tidak ikut dibagikan, serta membuat class tidak terikat pada satu database tertentu. Hal ini terlihat pada Latihan 3, saat `latihan3/config.php` mengarah ke `latihan_oop` sedangkan `config.php` utama mengarah ke `latihan1`, dengan class yang sama.

**9. Apa perbedaan module dan template?**

*Module* adalah halaman atau fitur yang dikelompokkan per kegiatan (misalnya `module/barang/`, `module/artikel/`, dan `module/kategori/`), dan isinya berbeda pada tiap halaman. *Template* adalah komponen layout yang dipakai bersama oleh semua halaman (`header.php`, `sidebar.php`, dan `footer.php`). Router memuat template pembuka, lalu modul, lalu template penutup.

**10. Apa fungsi `index.php` sebagai front controller?**

`index.php` menjadi satu-satunya pintu masuk aplikasi. Semua permintaan melewatinya, kemudian file ini membaca path, memeriksanya terhadap *whitelist* route, memuat class library dan template, menjalankan modul yang sesuai, serta menampilkan halaman 404 jika route tidak terdaftar. Dengan pola ini, pengaturan bersama seperti sesi, pemuatan class, dan penanganan kesalahan cukup ditulis satu kali.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**

Aturan `RewriteCond %{REQUEST_FILENAME} !-f` dan `!-d` membatasi aturan hanya untuk permintaan yang bukan file dan bukan direktori yang benar-benar ada, sehingga CSS dan gambar tetap dilayani langsung. Selanjutnya `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan path yang diminta ke `index.php` sebagai `PATH_INFO`. Misalnya `/lab10_php_oop/barang/tambah` diproses sebagai `index.php/barang/tambah`. Flag `QSA` mempertahankan *query string* seperti `?id=15` dan `L` menandai aturan terakhir. `RewriteBase /lab10_php_oop/` harus sesuai nama folder project.

**12. Mengapa router perlu whitelist route?**

Whitelist memastikan hanya halaman yang didaftarkan aplikasi yang dapat dimuat. Segmen URL hanya dipakai sebagai kunci pencarian pada array `$routes`, sedangkan path file selalu berasal dari daftar yang ditulis sendiri. Tanpa whitelist, jika path file dibentuk langsung dari input URL, pengguna dapat memanggil file yang tidak direncanakan. Dengan whitelist, alamat seperti `/admin/rahasia` menghasilkan 404.

**13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**

SQL injection terjadi ketika input pengguna digabungkan langsung ke string SQL sehingga penyerang dapat menyisipkan perintah SQL. Akibatnya data dapat bocor, diubah, atau dihapus. Prepared statement memisahkan perintah dari data: query dikirim terlebih dahulu dengan tanda `?`, nilai diikat terpisah memakai `bind_param()`, sehingga database memperlakukan input hanya sebagai data. Pada pengujian, judul artikel `Belajar "PHP" & 'OOP' <b>` yang mengandung tanda kutip tersimpan dengan aman. Perlu dicatat bahwa nama tabel dan kolom tidak dapat dijadikan parameter, sehingga harus dibatasi pada nilai yang sudah diketahui.

**14. Jelaskan alur request browser hingga konten modul ditampilkan.**

(1) Browser mengirim *request*, misalnya `/lab10_php_oop/artikel/tambah`. (2) Apache menjalankan aturan `.htaccess`; karena bukan file atau direktori nyata, permintaan diteruskan ke `index.php/artikel/tambah`. (3) `index.php` membaca `PATH_INFO`, memecahnya menjadi modul `artikel` dan halaman `tambah`, lalu mencocokkannya dengan *whitelist* `$routes`. (4) Router memuat class library `Database` dan `Form`. (5) `template/header.php` (beserta `sidebar.php`) dimuat. (6) File modul `module/artikel/tambah.php` dijalankan dan memakai class `Form` serta `Database`. (7) `template/footer.php` dimuat, lalu *response* HTML dikirim ke browser.

---

## Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Cara mengatasi |
|---|---|---|---|
| 1 | Halaman 404 ("Modul atau halaman tidak ditemukan") muncul saat membuka `latihan2_form.php`. | File Latihan 2 dipindahkan ke folder `latihan2`, sedangkan alamat yang dibuka masih tanpa nama folder. Karena file tidak ada di alamat itu, `.htaccess` meneruskannya ke router yang menampilkan 404. | Membuka alamat yang benar, yaitu `localhost/lab10_php_oop/latihan2/latihan2_form.php`. |
| 2 | Halaman 404 muncul saat membuka `pengayaan_a_produk.php`, dan sidebar masih berisi dua menu lama. | File hasil ekstrak belum tersalin ke folder `lab10_php_oop` di `htdocs`. | Menyalin seluruh isi hasil ekstrak ke `lab10_php_oop` dan memilih **ganti file** untuk file yang sudah ada, lalu memuat ulang halaman. |
| 3 | Pada struktur folder terdapat folder bernama aneh `{class,module\artikel,template}`. | Folder terbentuk salah saat pembuatan struktur direktori awal. | Folder kosong tersebut dihapus, lalu struktur diperiksa kembali. |
| 4 | File gambar yang tidak dipakai (`keyna.webp`) ikut tersalin ke folder `gambar`. | Ikut tersalin saat folder gambar Praktikum 8 disalin. | File dihapus karena tidak dipakai oleh aplikasi. |
| 5 | Tombol Hapus pada daftar kategori masih berwarna biru dan tersusun menumpuk, padahal CSS sudah diperbarui. | Browser memakai `style.css` lama dari cache. | Memuat ulang halaman dengan **Ctrl+F5**. |
| 6 | Urutan ID pada daftar kategori terlihat acak (3, 4, 2, 1). | Query awal mengurutkan kategori berdasarkan nama, bukan ID. | Mengubah `ORDER BY nama_kategori` menjadi `ORDER BY id_kategori` pada method `getAllKategori()`. |

## Kesimpulan

Berdasarkan Praktikum 10, dapat disimpulkan bahwa OOP membuat kode lebih terorganisasi karena data (*property*) dan perilaku (*method*) dikelompokkan dalam class, dan beberapa object dari class yang sama menyimpan datanya masing-masing secara independen. *Visibility* membantu mengendalikan akses sehingga perubahan data dilakukan melalui method yang disediakan class. Class library `Form` dan `Database` dapat dipakai ulang pada banyak halaman: `Form` membangun berbagai jenis field dari satu definisi, sedangkan `Database` memusatkan koneksi dan operasi data dengan *prepared statement* yang melindungi dari SQL injection, termasuk saat input mengandung tanda kutip dan karakter khusus.

Struktur modular dengan direktori `class`, `module`, `template`, dan `config.php`, ditambah *front controller* `index.php` dengan routing *whitelist* dan `.htaccess`, membuat aplikasi lebih rapi, mudah dikembangkan, dan aman dari pemanggilan file yang tidak direncanakan. Penerapan pada CRUD Praktikum 8 menunjukkan seluruh fitur tetap berjalan, kemudian dapat diperluas dengan modul artikel dan kategori dengan memakai class dan template yang sama. Beberapa hal yang masih dapat dikembangkan: penghapusan data barang masih memakai tautan (GET) sehingga dapat diubah menjadi form POST seperti pada modul artikel dan kategori, atribut `required` dari class `Form` versi Latihan 2 dapat digabungkan ke `Form.php` utama, dan aplikasi belum memiliki sistem login serta perlindungan CSRF.

## Dokumentasi

Screenshot hasil browser diletakkan setelah penjelasan masing-masing langkah di folder `images/`. Pastikan nama file gambar sama dengan yang tertulis di README ini, semua gambar sudah ada di repository, folder `gambar/` ikut ter-upload, data yang tampil pada screenshot berupa data contoh, dan repository berstatus **Public** sebelum link dikumpulkan.
