<?php
include 'koneksi.php';
include 'fungsi.php';

pastikan_post('index.php');
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    pesan_dan_kembali('ID data tidak valid.', 'index.php');
}
$balik = 'edit.php?id=' . $id;
$d     = ambil_input_mahasiswa($balik);

// Ambil nama foto lama, supaya bisa dihapus setelah update berhasil.
$stmt = $koneksi->prepare("SELECT bukti_foto FROM absensi_ukri WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$lama) {
    pesan_dan_kembali('Data tidak ditemukan.', 'index.php');
}

$foto_baru = proses_upload_foto('bukti_foto', $balik);

if ($foto_baru !== null) {
    // KONDISI 1: foto diganti
    $stmt = $koneksi->prepare("UPDATE absensi_ukri
        SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?, bukti_foto = ?
        WHERE id = ?");
    // "sssssi" = Nama, NPM, Kelas, Status, Foto (String) + id (Integer)
    $stmt->bind_param("sssssi", $d['nama'], $d['npm'], $d['kelas'], $d['status'], $foto_baru, $id);
} else {
    // KONDISI 2: foto tidak diganti, kolom bukti_foto tidak disentuh
    $stmt = $koneksi->prepare("UPDATE absensi_ukri
        SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?
        WHERE id = ?");
    // "ssssi" = Nama, NPM, Kelas, Status (String) + id (Integer)
    $stmt->bind_param("ssssi", $d['nama'], $d['npm'], $d['kelas'], $d['status'], $id);
}

if ($stmt->execute()) {
    $stmt->close();
    if ($foto_baru !== null) {
        hapus_foto($lama['bukti_foto']);   // foto lama tidak dipakai lagi
    }
    pesan_dan_kembali('Data absensi berhasil diubah.', 'index.php');
}

if ($foto_baru !== null) {
    hapus_foto($foto_baru);                // update gagal, buang foto baru
}
pesan_dan_kembali('Data gagal diubah. Coba lagi.', $balik);
