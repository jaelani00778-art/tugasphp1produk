<?php
$kota = ["Jakarta", "Bandung", "Surabaya", "Yogyakarta", "Medan"];

echo "Daftar kota: <br>";
foreach ($kota as $i => $nama) {
	echo ($i+1) . ". " . htmlspecialchars($nama) . "<br>";
}

echo "<br>Kota pertama: " . htmlspecialchars($kota[0]) . "<br>";
echo "Kota terakhir: " . htmlspecialchars($kota[count($kota)-1]) . "<br>";
?>

