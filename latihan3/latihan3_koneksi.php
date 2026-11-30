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
