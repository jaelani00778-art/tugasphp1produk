<?php
// Proses upload: validasi type jpg/png dan ukuran <= 1MB, simpan ke uploads/
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Akses langsung tidak diperbolehkan. Gunakan form upload.';
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
if ($username === '') {
    echo 'Nama pengguna tidak boleh kosong. <a href="web2.php">Kembali</a>';
    exit;
}

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
    echo 'File tidak ditemukan. <a href="web2.php">Kembali</a>';
    exit;
}

$file = $_FILES['photo'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo 'Terjadi kesalahan saat mengunggah. Kode error: ' . (int)$file['error'] . ' <a href="web2.php">Kembali</a>';
    exit;
}

// Periksa ukuran (<= 1MB)
if ($file['size'] > 1 * 1024 * 1024) {
    echo 'Ukuran file melebihi 1MB. <a href="web2.php">Kembali</a>';
    exit;
}

// Periksa MIME type dengan finfo
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
if (!array_key_exists($mime, $allowed)) {
    echo 'Tipe file tidak diizinkan. Hanya JPG atau PNG. <a href="web2.php">Kembali</a>';
    exit;
}

// tambahan keamanan: cek getimagesize
$imgInfo = @getimagesize($file['tmp_name']);
if ($imgInfo === false) {
    echo 'File bukan gambar yang valid. <a href="web2.php">Kembali</a>';
    exit;
}

$ext = $allowed[$mime];
$savedName = uniqid('profile_') . '.' . $ext;
$destDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
if (!is_dir($destDir) || !is_writable($destDir)) {
    echo 'Folder uploads tidak tersedia atau tidak dapat ditulis.';
    exit;
}

$dest = $destDir . $savedName;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    echo 'Gagal menyimpan file. <a href="web2.php">Kembali</a>';
    exit;
}

// Berhasil
$safeUser = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
$safeFile = rawurlencode($savedName);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Upload Berhasil</title>
    <style> body { font-family: Arial, sans-serif; background:#f7f7f7; } .card{ max-width:600px;margin:40px auto;padding:18px;background:#fff;border-radius:6px;box-shadow:0 1px 6px rgba(0,0,0,0.08);} img{max-width:200px;border-radius:6px;} </style>
</head>
<body>
    <div class="card">
        <h2>Upload Berhasil</h2>
        <p>Nama pengguna: <strong><?php echo $safeUser; ?></strong></p>
        <p>File tersimpan sebagai: <strong><?php echo htmlspecialchars($savedName, ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <p>Preview:</p>
        <img src="uploads/<?php echo $safeFile; ?>" alt="Preview foto">
        <p><a href="web2.php">Kembali ke form</a></p>
    </div>
</body>
</html>
