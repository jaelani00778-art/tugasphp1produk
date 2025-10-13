<?php
$buku = [
	'judul' => 'Laskar Pelangi',
	'penulis' => 'Andrea Hirata',
	'tahun_terbit' => 2005
];

echo sprintf("Buku %s ditulis oleh %s pada tahun %d.",
	htmlspecialchars($buku['judul'], ENT_QUOTES, 'UTF-8'),
	htmlspecialchars($buku['penulis'], ENT_QUOTES, 'UTF-8'),
	(int)$buku['tahun_terbit']
);
?>

