<?php
include 'koneksi.php';
include 'fungsi.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    pesan_dan_kembali('Pilih data yang akan diedit dari daftar.', 'index.php');
}

$stmt = $koneksi->prepare("SELECT * FROM absensi_ukri WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$data) {
    // pesan_dan_kembali() menghentikan script, jadi form tidak pernah tampil dengan data kosong.
    pesan_dan_kembali('Data tidak ditemukan.', 'index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="halaman sempit">
    <h1>Edit Absensi</h1>
    <p class="sub">Ubah data, lalu simpan perubahan.</p>
    <form class="kartu formulir" method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <!-- id dikirim tersembunyi agar proses_edit.php tahu baris mana yang diubah -->
        <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">

        <label for="nama_mahasiswa">Nama mahasiswa</label>
        <input type="text" id="nama_mahasiswa" name="nama_mahasiswa" maxlength="100" value="<?= e($data['nama_mahasiswa']) ?>" required>

        <label for="npm">NPM</label>
        <input type="text" id="npm" name="npm" maxlength="20" inputmode="numeric" value="<?= e($data['npm']) ?>" required>

        <label for="kelas">Kelas</label>
        <input type="text" id="kelas" name="kelas" maxlength="10" value="<?= e($data['kelas']) ?>" required>

        <fieldset>
            <legend>Status kehadiran</legend>
            <div class="pilihan">
                <?php foreach (STATUS_VALID as $s): ?>
                    <label class="opsi s-<?= strtolower($s) ?>">
                        <input type="radio" name="status_kehadiran" value="<?= $s ?>"
                            <?= $data['status_kehadiran'] === $s ? 'checked' : '' ?> required> <?= $s ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <?php if ($data['bukti_foto']): ?>
            <label>Bukti foto saat ini</label>
            <img class="pratinjau" src="gambar/<?= e($data['bukti_foto']) ?>" alt="Bukti foto saat ini">
        <?php endif; ?>

        <label for="bukti_foto">Ganti Bukti Foto (Selfie/Surat)</label>
        <input type="file" id="bukti_foto" name="bukti_foto" accept="image/jpeg,image/png">
        <p class="petunjuk">Kosongkan jika tidak ingin mengganti foto. Format JPG atau PNG, maksimal 5 MB.</p>
        <img id="pratinjau" class="pratinjau" alt="Pratinjau foto pengganti" hidden>

        <div class="baris-tombol">
            <button type="submit" class="tombol tombol-utama">Simpan perubahan</button>
            <a href="index.php" class="tombol tombol-netral">Batal</a>
        </div>
    </form>
</main>
<script>
document.getElementById('bukti_foto').addEventListener('change', function () {
    var f = this.files[0], img = document.getElementById('pratinjau');
    if (f) { img.src = URL.createObjectURL(f); img.hidden = false; } else { img.hidden = true; }
});
</script>
</body>
</html>
