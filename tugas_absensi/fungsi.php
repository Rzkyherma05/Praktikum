<?php
// Fungsi bantu yang dipakai bersama oleh banyak halaman.

const STATUS_VALID   = ['Hadir', 'Sakit', 'Izin'];
const MIME_DIIZINKAN = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
const BATAS_UKURAN   = 5242880;              // 5 MB
const FOLDER_GAMBAR  = __DIR__ . '/gambar/';

// Mengamankan teks sebelum dicetak ke HTML (mencegah XSS).
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Tampilkan alert, pindah halaman, lalu hentikan script.
function pesan_dan_kembali($pesan, $tujuan) {
    echo '<script>alert(' . json_encode($pesan, JSON_HEX_TAG) . ');window.location='
       . json_encode($tujuan, JSON_HEX_TAG) . ';</script>';
    exit();
}

// Halaman proses hanya boleh dibuka lewat POST (bukan diketik di address bar).
function pastikan_post($kembali) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $kembali);
        exit();
    }
    // Jika file melebihi post_max_size, PHP mengosongkan $_POST dan $_FILES.
    if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        pesan_dan_kembali('Ukuran foto melebihi batas server (post_max_size di php.ini). Pilih foto yang lebih kecil.', $kembali);
    }
}

// Ambil dan validasi input teks. Mengembalikan array bersih atau berhenti dengan pesan.
function ambil_input_mahasiswa($kembali) {
    $d = [
        'nama'   => trim($_POST['nama_mahasiswa'] ?? ''),
        'npm'    => trim($_POST['npm'] ?? ''),
        'kelas'  => trim($_POST['kelas'] ?? ''),
        'status' => $_POST['status_kehadiran'] ?? '',
    ];
    if ($d['nama'] === '' || mb_strlen($d['nama']) > 100) {
        pesan_dan_kembali('Nama wajib diisi, maksimal 100 karakter.', $kembali);
    }
    if (!preg_match('/^[A-Za-z0-9]{1,20}$/', $d['npm'])) {
        pesan_dan_kembali('NPM hanya boleh huruf dan angka, maksimal 20 karakter.', $kembali);
    }
    if (!preg_match('/^[A-Za-z0-9]{1,10}$/', $d['kelas'])) {
        pesan_dan_kembali('Kelas hanya boleh huruf dan angka, maksimal 10 karakter, contoh 4A.', $kembali);
    }
    if (!in_array($d['status'], STATUS_VALID, true)) {
        pesan_dan_kembali('Pilih status kehadiran: Hadir, Sakit, atau Izin.', $kembali);
    }
    return $d;
}

// Validasi dan simpan foto. Mengembalikan nama file baru,
// atau null jika pengguna tidak memilih file.
function proses_upload_foto($kolom, $kembali) {
    if (!isset($_FILES[$kolom]) || $_FILES[$kolom]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$kolom];
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        pesan_dan_kembali('Ukuran foto melebihi batas server (upload_max_filesize di php.ini).', $kembali);
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        pesan_dan_kembali('Upload gagal (kode error ' . $f['error'] . ').', $kembali);
    }
    if ($f['size'] > BATAS_UKURAN) {
        pesan_dan_kembali('Ukuran foto maksimal 5 MB.', $kembali);
    }
    // Cek isi file, bukan hanya namanya: getimagesize hanya berhasil untuk gambar asli.
    $info = @getimagesize($f['tmp_name']);
    $mime = $info['mime'] ?? '';
    if (!isset(MIME_DIIZINKAN[$mime])) {
        pesan_dan_kembali('Format foto harus JPG atau PNG.', $kembali);
    }
    // Nama acak + ekstensi ditentukan server, bukan dari nama file pengguna.
    if (!is_dir(FOLDER_GAMBAR)) {
        mkdir(FOLDER_GAMBAR, 0755, true);   // jaga-jaga jika folder belum ikut ter-upload
    }
    $nama_baru = bin2hex(random_bytes(8)) . '.' . MIME_DIIZINKAN[$mime];
    if (!move_uploaded_file($f['tmp_name'], FOLDER_GAMBAR . $nama_baru)) {
        pesan_dan_kembali('Foto gagal disimpan. Pastikan folder gambar ada dan bisa ditulis.', $kembali);
    }
    return $nama_baru;
}

// Hapus file fisik dari folder gambar (aman jika file tidak ada).
function hapus_foto($nama_file) {
    if (!$nama_file) {
        return;
    }
    $path = FOLDER_GAMBAR . basename($nama_file);
    if (is_file($path)) {
        unlink($path);
    }
}
