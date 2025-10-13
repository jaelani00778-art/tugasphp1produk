<?php
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$req = ['nama','alamat','jk','tgl','bln','thn','kota','daerah'];
$errors = [];
foreach ($req as $r) {
	if (!isset($_GET[$r]) || trim($_GET[$r]) === '') {
		$errors[] = $r;
	}
}

if (!empty($errors)) {
	echo "Field yang dibutuhkan tidak lengkap: " . implode(', ', $errors);
	echo "<br><a href='formget.php'>Kembali</a>";
	exit;
}

$nama = e($_GET['nama']);
$alamat = e($_GET['alamat']);
$jk = e($_GET['jk']);
$tgl = (int)$_GET['tgl'];
$bln = (int)$_GET['bln'];
$thn = (int)$_GET['thn'];
$kota = e($_GET['kota']);
$daerah = e($_GET['daerah']);
$hobi = isset($_GET['hobi']) ? e($_GET['hobi']) : '';

echo "<h2>Data yang dikirim (GET)</h2>";
echo "<strong>Nama:</strong> $nama<br>";
echo "<strong>Alamat:</strong> $alamat<br>";
echo "<strong>Jenis Kelamin:</strong> $jk<br>";
echo "<strong>Tanggal Lahir:</strong> " . e(sprintf('%02d-%02d-%04d', $tgl, $bln, $thn)) . "<br>";
echo "<strong>Kota Asal:</strong> $kota<br>";
echo "<strong>Daerah Tinggal:</strong> $daerah<br>";
echo "<strong>Hobi:</strong> $hobi<br>";

echo "<p><a href='formget.php'>Kembali ke form</a></p>";

?>

