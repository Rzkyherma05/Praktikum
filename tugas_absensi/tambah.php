<?php include 'fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="halaman sempit">
    <h1>Tambah Absensi</h1>
    <p class="sub">Isi data kehadiran mahasiswa dan unggah buktinya.</p>
    <!-- enctype wajib ada agar file foto ikut terkirim ke server -->
    <form class="kartu formulir" method="POST" action="proses_tambah.php" enctype="multipart/form-data">
        <label for="nama_mahasiswa">Nama mahasiswa</label>
        <input type="text" id="nama_mahasiswa" name="nama_mahasiswa" maxlength="100" required>

        <label for="npm">NPM</label>
        <input type="text" id="npm" name="npm" maxlength="20" inputmode="numeric" required>

        <label for="kelas">Kelas</label>
        <input type="text" id="kelas" name="kelas" maxlength="10" placeholder="Contoh: 4A" required>

        <fieldset>
            <legend>Status kehadiran</legend>
            <div class="pilihan">
                <?php foreach (STATUS_VALID as $s): ?>
                    <label class="opsi s-<?= strtolower($s) ?>">
                        <input type="radio" name="status_kehadiran" value="<?= $s ?>" required> <?= $s ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <label for="bukti_foto">Bukti Foto (Selfie/Surat)</label>
        <input type="file" id="bukti_foto" name="bukti_foto" accept="image/jpeg,image/png" required>
        <p class="petunjuk">Hadir: selfie di ruang praktikum. Sakit atau Izin: foto surat. Format JPG atau PNG, maksimal 5 MB.</p>
        <img id="pratinjau" class="pratinjau" alt="Pratinjau bukti foto" hidden>

        <div class="baris-tombol">
            <button type="submit" class="tombol tombol-utama">Simpan absensi</button>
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
