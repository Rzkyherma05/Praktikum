<?php
include 'koneksi.php';
include 'fungsi.php';

pastikan_post('tambah.php');
$d    = ambil_input_mahasiswa('tambah.php');
$foto = proses_upload_foto('bukti_foto', 'tambah.php');

if ($foto === null) {
    pesan_dan_kembali('Bukti foto wajib diunggah.', 'tambah.php');
}

$query = "INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto)
          VALUES (?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($query);
// "sssss" = Nama, NPM, Kelas, Status, Foto (semuanya String)
$stmt->bind_param("sssss", $d['nama'], $d['npm'], $d['kelas'], $d['status'], $foto);

if ($stmt->execute()) {
    $stmt->close();
    pesan_dan_kembali('Data absensi berhasil ditambah.', 'index.php');
}

// Query gagal: buang foto yang sudah terlanjur diupload agar tidak jadi sampah.
hapus_foto($foto);
pesan_dan_kembali('Data gagal disimpan. Coba lagi.', 'tambah.php');
