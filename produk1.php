<?php
  $nama_produk = "buku php untuk pemula";
  $harga = 120000;
  $diskon = 0.1;
  $harga_setelah_diskon = $harga - ($harga * $diskon); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Info Produk</title>
</head>
<body>
    <h2><?php echo $nama_produk; ?></h2>
    <p>Harga: Rp<?php echo number_format($harga_produk, 0, ',', '.'); ?></p>
    <p>Harga setelah diskon: Rp<?php echo number_format($harga_setelah_diskon, 0, ',', '.'); ?></p>
</body>
</html>