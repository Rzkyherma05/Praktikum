<?php
include 'koneksi.php';
include 'fungsi.php';

// Pencarian memakai GET karena hanya membaca data (tidak mengubah database).
$cari = (isset($_GET['cari']) && is_string($_GET['cari'])) ? trim($_GET['cari']) : '';

if ($cari !== '') {
    // Karakter % dan _ di input dianggap huruf biasa, bukan wildcard.
    $kata = '%' . addcslashes($cari, '%_\\') . '%';
    $stmt = $koneksi->prepare("SELECT * FROM absensi_ukri
                               WHERE nama_mahasiswa LIKE ? OR npm LIKE ? ORDER BY id ASC");
    $stmt->bind_param("ss", $kata, $kata);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM absensi_ukri ORDER BY id ASC");
}
$stmt->execute();
$baris = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Rekap dihitung dari data yang sedang tampil, jadi ikut berubah saat mencari.
$rekap = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0];
foreach ($baris as $b) {
    $rekap[$b['status_kehadiran']]++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Absensi Praktikum SI UKRI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="halaman">
    <h1>Absensi Praktikum</h1>
    <p class="sub">Program Studi Sistem Informasi, Universitas Kebangsaan Republik Indonesia</p>

    <div class="bar">
        <form method="GET" action="index.php" class="cari">
            <label for="cari" class="sr">Cari nama mahasiswa atau NPM</label>
            <input type="search" id="cari" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama atau NPM">
            <button type="submit" class="tombol">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="index.php">Tampilkan semua</a>
            <?php endif; ?>
        </form>
        <a href="tambah.php" class="tombol tombol-utama">Tambah absensi</a>
    </div>

    <ul class="rekap">
        <li class="s-hadir"><strong><?= $rekap['Hadir'] ?></strong> Hadir</li>
        <li class="s-sakit"><strong><?= $rekap['Sakit'] ?></strong> Sakit</li>
        <li class="s-izin"><strong><?= $rekap['Izin'] ?></strong> Izin</li>
    </ul>

    <div class="tabel-bungkus">
        <table>
            <thead>
                <tr>
                    <th>No</th><th>NPM</th><th>Nama</th><th>Kelas</th>
                    <th>Status</th><th>Bukti Foto</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$baris): ?>
                <tr><td colspan="7" class="kosong">
                    <?php if ($cari !== ''): ?>
                        Tidak ada hasil untuk “<?= e($cari) ?>”. Coba nama atau NPM lain.
                    <?php else: ?>
                        Belum ada data absensi. Mulai dengan menekan Tambah absensi.
                    <?php endif; ?>
                </td></tr>
            <?php endif; ?>

            <?php foreach ($baris as $i => $row): ?>
                <tr class="<?= e(strtolower($row['status_kehadiran'])) ?>">
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row['npm']) ?></td>
                    <td><?= e($row['nama_mahasiswa']) ?></td>
                    <td><?= e($row['kelas']) ?></td>
                    <td><span class="lencana s-<?= e(strtolower($row['status_kehadiran'])) ?>"><?= e($row['status_kehadiran']) ?></span></td>
                    <td>
                        <?php if ($row['bukti_foto']): ?>
                            <a href="gambar/<?= e($row['bukti_foto']) ?>" target="_blank" rel="noopener">
                                <img class="mini" src="gambar/<?= e($row['bukti_foto']) ?>" alt="Bukti foto <?= e($row['nama_mahasiswa']) ?>">
                            </a>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td class="aksi">
                        <a href="detail.php?id=<?= (int)$row['id'] ?>">Detail</a>
                        <a href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                        <form method="POST" action="hapus.php" onsubmit="return confirm('Yakin hapus data absensi ini?')">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
