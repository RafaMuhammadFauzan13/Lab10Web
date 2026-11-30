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
