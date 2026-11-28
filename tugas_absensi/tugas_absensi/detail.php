<?php
include 'koneksi.php';
include 'fungsi.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    pesan_dan_kembali('Silakan pilih data absensi dari daftar terlebih dahulu.', 'index.php');
}

$stmt = $koneksi->prepare("SELECT * FROM absensi_ukri WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$data) {
    pesan_dan_kembali('Data absensi tidak ditemukan.', 'index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Absensi - <?= e($data['nama_mahasiswa']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="halaman">
    <h1>Detail Absensi</h1>
    <p class="sub"><?= e($data['nama_mahasiswa']) ?></p>
    <div class="kartu detail">
        <div>
            <?php if ($data['bukti_foto']): ?>
                <img src="gambar/<?= e($data['bukti_foto']) ?>" alt="Bukti foto <?= e($data['nama_mahasiswa']) ?>">
            <?php else: ?>
                <div class="tanpa-foto">Belum ada bukti foto</div>
            <?php endif; ?>
        </div>
        <div>
            <dl>
                <dt>Nama mahasiswa</dt><dd><?= e($data['nama_mahasiswa']) ?></dd>
                <dt>NPM</dt><dd><?= e($data['npm']) ?></dd>
                <dt>Kelas</dt><dd><?= e($data['kelas']) ?></dd>
                <dt>Status kehadiran</dt>
                <dd><span class="lencana s-<?= e(strtolower($data['status_kehadiran'])) ?>"><?= e($data['status_kehadiran']) ?></span></dd>
                <dt>ID absensi</dt><dd><?= (int)$data['id'] ?></dd>
            </dl>
            <div class="baris-tombol">
                <a href="index.php" class="tombol tombol-netral">&laquo; Kembali ke daftar</a>
                <a href="edit.php?id=<?= (int)$data['id'] ?>" class="tombol">Edit data</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
