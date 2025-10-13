<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Upload Profil</title>
	<style>
		body { font-family: Arial, sans-serif; background:#f7f7f7; }
		.card { width:420px; margin:40px auto; padding:16px; background:#fff; box-shadow:0 1px 6px rgba(0,0,0,0.08); }
		.note { color:#333; }
	</style>
</head>
<body>
	<div class="card">
		<h2>Form Upload Profil</h2>
		<p class="note">Isi nama pengguna dan pilih file gambar. File akan divalidasi dan diproses oleh <code>web3.php</code>.</p>

		<form action="web3.php" method="post" enctype="multipart/form-data">
			<label>Nama Pengguna:<br>
				<input type="text" name="username" required>
			</label>
			<br><br>
			<label>Foto Profil (JPG/PNG, maks 1MB):<br>
				<input type="file" name="photo" accept="image/jpeg,image/png" required>
			</label>
			<br><br>
			<button type="submit">Upload</button>
		</form>
	</div>
</body>
</html>

