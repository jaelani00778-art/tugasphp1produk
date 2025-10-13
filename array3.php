<?php
$siswa = [
	['nama' => 'Alya', 'kelas' => '10A', 'nilai' => 88],
	['nama' => 'Bima', 'kelas' => '10B', 'nilai' => 92],
	['nama' => 'Citra', 'kelas' => '10A', 'nilai' => 79],
];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Daftar Siswa</title>
	<style>
		table { border-collapse: collapse; width: 60%; margin:20px auto; }
		th, td { border:1px solid #ccc; padding:8px; text-align:left; }
		th { background:#f0f0f0; }
	</style>
</head>
<body>
	<h2 style="text-align:center">Daftar Siswa</h2>
	<table>
		<tr><th>No</th><th>Nama</th><th>Kelas</th><th>Nilai</th></tr>
		<?php $no = 1; foreach ($siswa as $row) : ?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo htmlspecialchars($row['nama']); ?></td>
				<td><?php echo htmlspecialchars($row['kelas']); ?></td>
				<td><?php echo htmlspecialchars($row['nilai']); ?></td>
			</tr>
		<?php endforeach; ?>
	</table>
</body>
</html>

