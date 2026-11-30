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
