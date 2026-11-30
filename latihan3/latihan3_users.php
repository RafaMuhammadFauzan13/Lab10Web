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
