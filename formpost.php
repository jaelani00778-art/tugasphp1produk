<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Form POST - Pendaftaran</title>
</head>
<body>
	<h2>Form (POST) - Pendaftaran</h2>
	<form action="prosespost.php" method="post">
		<label>Nama:<br>
			<input type="text" name="nama" required>
		</label>
		<br><br>

		<label>Alamat:<br>
			<textarea name="alamat" rows="4" cols="40" required></textarea>
		</label>
		<br><br>

		Jenis Kelamin:<br>
		<label><input type="radio" name="jk" value="Laki-laki" required> Laki-laki</label>
		<label><input type="radio" name="jk" value="Perempuan"> Perempuan</label>
		<br><br>

		Tanggal Lahir:<br>
		<select name="tgl" required>
			<option value="">- hari -</option>
			<?php for ($d=1; $d<=31; $d++) { echo "<option value='$d'>$d</option>"; } ?>
		</select>
		<select name="bln" required>
			<option value="">- bulan -</option>
			<?php
			$bulan = [1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
			foreach ($bulan as $num => $nama) { echo "<option value='$num'>$nama</option>"; }
			?>
		</select>
		<select name="thn" required>
			<option value="">- tahun -</option>
			<?php for ($y=2025; $y>=1900; $y--) { echo "<option value='$y'>$y</option>"; } ?>
		</select>
		<br><br>

		<label>Kota Asal:<br>
			<select name="kota" required>
				<option value="">- Pilih Kota -</option>
				<option value="Jakarta">Jakarta</option>
				<option value="Bandung">Bandung</option>
				<option value="Surabaya">Surabaya</option>
				<option value="Yogyakarta">Yogyakarta</option>
				<option value="Medan">Medan</option>
			</select>
		</label>
		<br><br>

		<label>Daerah Tinggal:<br>
			<input type="text" name="daerah" required>
		</label>
		<br><br>

		<label>Hobi:<br>
			<textarea name="hobi" rows="3" cols="40"></textarea>
		</label>
		<br><br>

		<button type="submit">Kirim (POST)</button>
	</form>
</body>
</html>

