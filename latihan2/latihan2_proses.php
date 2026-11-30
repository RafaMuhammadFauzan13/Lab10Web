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
