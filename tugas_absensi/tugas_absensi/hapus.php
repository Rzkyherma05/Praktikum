<?php
include 'koneksi.php';
include 'fungsi.php';

// Menghapus data termasuk operasi manipulasi, jadi wajib lewat POST.
pastikan_post('index.php');
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    pesan_dan_kembali('ID data tidak valid.', 'index.php');
}

// LANGKAH 1: ambil nama file foto
$stmt = $koneksi->prepare("SELECT bukti_foto FROM absensi_ukri WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$data) {
    pesan_dan_kembali('Data tidak ditemukan.', 'index.php');
}

// LANGKAH 2: hapus baris di database
$stmt = $koneksi->prepare("DELETE FROM absensi_ukri WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $stmt->close();
    hapus_foto($data['bukti_foto']);       // file fisik dihapus setelah database berhasil
    pesan_dan_kembali('Data absensi berhasil dihapus.', 'index.php');
}
pesan_dan_kembali('Data gagal dihapus. Coba lagi.', 'index.php');
