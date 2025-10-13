<?php
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$req = ['nama','alamat','jk','tgl','bln','thn','kota','daerah'];
$errors = [];
foreach ($req as $r) {
	if (!isset($_POST[$r]) || trim($_POST[$r]) === '') {
		$errors[] = $r;
	}
}

if (!empty($errors)) {
	echo "Field yang dibutuhkan tidak lengkap: " . implode(', ', $errors);
	echo "<br><a href='formpost.php'>Kembali</a>";
	exit;
}

$nama = e($_POST['nama']);
$alamat = e($_POST['alamat']);
$jk = e($_POST['jk']);
$tgl = (int)$_POST['tgl'];
$bln = (int)$_POST['bln'];
$thn = (int)$_POST['thn'];
$kota = e($_POST['kota']);
$daerah = e($_POST['daerah']);
$hobi = isset($_POST['hobi']) ? e($_POST['hobi']) : '';

echo "<h2>Data yang dikirim (POST)</h2>";
echo "<strong>Nama:</strong> $nama<br>";
echo "<strong>Alamat:</strong> $alamat<br>";
echo "<strong>Jenis Kelamin:</strong> $jk<br>";
echo "<strong>Tanggal Lahir:</strong> " . e(sprintf('%02d-%02d-%04d', $tgl, $bln, $thn)) . "<br>";
echo "<strong>Kota Asal:</strong> $kota<br>";
echo "<strong>Daerah Tinggal:</strong> $daerah<br>";
echo "<strong>Hobi:</strong> $hobi<br>";

echo "<p><a href='formpost.php'>Kembali ke form</a></p>";

?>

