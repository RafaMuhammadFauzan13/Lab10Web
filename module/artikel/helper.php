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
